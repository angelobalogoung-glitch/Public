<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Contribution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Carbon\Carbon;

class AdminController extends Controller
{
    // Affichage principal du dashboard avec filtrage par date optionnel
    public function index(Request $request)
    {
        // Si une date est passée dans l'URL, on l'utilise, sinon on prend la date du jour
        $date = $request->input('date', date('Y-m-d'));

        // Liste de tous les membres (pour les formulaires d'ajout/versement et le tableau général)
        $members = User::where('role', 'member')
            ->withSum('contributions', 'amount')
            ->get();

        // Statistiques globales
        $totalGlobalCollecte = Contribution::sum('amount');
        $totalObjectifs = User::where('role', 'member')->sum('objectif_annuel');

        // Versements spécifiques pour la date sélectionnée
        $contributionsDuJour = Contribution::where('collection_date', $date)
            ->with('user')
            ->get();

        $totalJour = $contributionsDuJour->sum('amount');

        return view('admin.dashboard', compact(
            'members', 
            'totalGlobalCollecte', 
            'totalObjectifs', 
            'date', 
            'contributionsDuJour', 
            'totalJour'
        ));
    }

    public function storeMember(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'montant_hebdo_ref' => 'required|numeric|min:0',
            'password' => 'required|string|min:6',
        ]);

        $objectifAnnuel = $request->montant_hebdo_ref * 52;

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'role' => 'member',
            'montant_hebdo_ref' => $request->montant_hebdo_ref,
            'objectif_annuel' => $objectifAnnuel,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Membre ajouté avec succès !');
    }

    public function editMember($id)
    {
        $member = User::where('role', 'member')->findOrFail($id);
        return view('admin.edit-member', compact('member'));
    }

    public function updateMember(Request $request, $id)
    {
        $member = User::where('role', 'member')->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:users,username,' . $member->id,
            'email' => 'required|email|unique:users,email,' . $member->id,
            'montant_hebdo_ref' => 'required|numeric|min:0',
        ]);

        $member->name = $request->name;
        $member->username = $request->username;
        $member->email = $request->email;
        $member->montant_hebdo_ref = $request->montant_hebdo_ref;
        $member->objectif_annuel = $request->montant_hebdo_ref * 52;

        if ($request->filled('password')) {
            $member->password = Hash::make($request->password);
        }

        $member->save();

        return redirect()->route('admin.dashboard')->with('success', 'Informations du membre mises à jour avec succès !');
    }

    public function destroyMember($id)
    {
        $member = User::where('role', 'member')->findOrFail($id);
        $member->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Membre supprimé avec succès !');
    }

    public function storeContribution(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => [
                'required', 
                'numeric', 
                'min:50',
                function ($attribute, $value, $fail) use ($request) {
                    // 1. Vérifier si le montant est un multiple de 50
                    if ($value % 50 != 0) {
                        $fail("Le montant doit obligatoirement être un multiple de 50 (ex: 50, 100, 200, 300...).");
                    }

                    // 2. Vérifier que le total versé ne dépasse pas l'objectif annuel du membre
                    if ($request->filled('user_id')) {
                        $user = User::find($request->user_id);
                        if ($user) {
                            $totalDejaVerse = $user->contributions()->sum('amount');
                            $nouveauTotal = $totalDejaVerse + $value;

                            if ($nouveauTotal > $user->objectif_annuel) {
                                $resteADonner = $user->objectif_annuel - $totalDejaVerse;
                                $fail("Ce versement fait dépasser l'objectif annuel. Il reste au maximum " . number_format(max(0, $resteADonner), 0, ',', ' ') . " FCFA pour atteindre l'objectif de " . number_format($user->objectif_annuel, 0, ',', ' ') . " FCFA.");
                            }
                        }
                    }
                },
            ],
            'collection_date' => [
                'required', 
                'date', 
                function ($attribute, $value, $fail) {
                    // Vérifie strictement si la date correspond à un dimanche (0 = Dimanche en Carbon)
                    if (Carbon::parse($value)->dayOfWeek !== Carbon::SUNDAY) {
                        $fail("La date de cotisation doit obligatoirement être un dimanche.");
                    }
                },
            ],
            'notes' => 'nullable|string',
        ]);

        Contribution::create([
            'user_id' => $request->user_id,
            'amount' => $request->amount,
            'collection_date' => $request->collection_date,
            'notes' => $request->notes,
        ]);

        // Redirige vers le dashboard en conservant la date du versement pour voir le résultat immédiatement
        return redirect()->route('admin.dashboard', ['date' => $request->collection_date])
            ->with('success', 'Versement enregistré avec succès !');
    }

    public function exportPdf(Request $request)
    {
        // Récupère la date transmise dans l'URL ou prend la date actuelle par défaut
        $date = $request->input('date', date('Y-m-d'));

        // Récupère uniquement les contributions du dimanche sélectionné avec les utilisateurs associés
        $contributions = Contribution::where('collection_date', $date)
            ->with('user')
            ->get();
            
        $totalJour = $contributions->sum('amount');

        return view('admin.report-pdf', compact('contributions', 'date', 'totalJour'));
    }

    public function backupDatabase()
    {
        $filename = 'backup-gt-tankpe-' . date('Y-m-d-H-i-s') . '.sql';
        
        $getDatabaseName = config('database.connections.mysql.database');
        $getUser = config('database.connections.mysql.username');
        $getPassword = config('database.connections.mysql.password');
        $getHost = config('database.connections.mysql.host');

        $command = "mysqldump --user={$getUser} --password={$getPassword} --host={$getHost} {$getDatabaseName}";

        return new StreamedResponse(function () use ($command) {
            passthru($command);
        }, 200, [
            'Content-Type' => 'application/octet-stream',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}