<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapport du Dimanche - GT-tankpè</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body { print-color-adjust: exact; -webkit-print-color-adjust: exact; }
            .no-print { display: none; }
        }
    </style>
</head>
<body class="bg-white p-8 font-sans">
    
    <!-- Boutons d'action (masqués à l'impression) -->
    <div class="no-print mb-6 flex justify-between items-center bg-gray-100 p-4 rounded-lg">
        <a href="{{ route('admin.dashboard', ['date' => $date]) }}" class="bg-gray-600 text-white px-4 py-2 rounded text-sm font-semibold">← Retour au tableau de bord</a>
        <button onclick="window.print()" class="bg-blue-600 text-white px-4 py-2 rounded text-sm font-semibold flex items-center space-x-2">
            <i class="fa-solid fa-print"></i> <span>Imprimer / Enregistrer en PDF</span>
        </button>
    </div>

    <!-- En-tête du rapport -->
    <div class="text-center mb-8">
        <h1 class="text-2xl font-bold text-blue-900">RAPPORT DES COTISATIONS DU DIMANCHE</h1>
        <p class="text-lg font-semibold text-gray-700 mt-1">Date du culte : {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}</p>
        <p class="text-xs text-gray-500 mt-1">Édité le : {{ date('d/m/Y à H:i') }}</p>
    </div>

    <!-- Carte récapitulative du jour -->
    <div class="mb-6 max-w-sm mx-auto">
        <div class="border border-blue-200 p-4 rounded-lg bg-blue-50 text-center shadow-sm">
            <p class="text-xs text-blue-600 uppercase font-semibold">Total Collecté ce Dimanche</p>
            <p class="text-2xl font-extrabold text-blue-900 mt-1">{{ number_format($totalJour ?? 0, 0, ',', ' ') }} FCFA</p>
        </div>
    </div>

    <!-- Tableau des versements du dimanche -->
    <table class="w-full border-collapse border border-gray-300 text-left text-sm shadow-sm">
        <thead>
            <tr class="bg-gray-100 text-gray-700">
                <th class="border border-gray-300 px-4 py-3">Membre</th>
                <th class="border border-gray-300 px-4 py-3">Pseudo</th>
                <th class="border border-gray-300 px-4 py-3">Montant Versé</th>
                <th class="border border-gray-300 px-4 py-3">Notes / Remarque</th>
            </tr>
        </thead>
        <tbody>
            @forelse($contributions as $item)
                <tr class="hover:bg-gray-50">
                    <td class="border border-gray-300 px-4 py-3 font-bold text-gray-800">{{ $item->user->name ?? 'Inconnu' }}</td>
                    <td class="border border-gray-300 px-4 py-3 text-gray-600">{{ $item->user->username ?? '-' }}</td>
                    <td class="border border-gray-300 px-4 py-3 text-green-600 font-bold">{{ number_format($item->amount, 0, ',', ' ') }} FCFA</td>
                    <td class="border border-gray-300 px-4 py-3 text-gray-500">{{ $item->notes ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="border border-gray-300 px-4 py-6 text-center text-gray-500 italic">
                        Aucun versement enregistré pour ce dimanche.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Pied de page du rapport imprimé -->
    <div class="mt-12 text-right text-xs text-gray-400">
        <p>GT-tankpè - Système de Gestion des Cotisations</p>
    </div>

</body>
</html>