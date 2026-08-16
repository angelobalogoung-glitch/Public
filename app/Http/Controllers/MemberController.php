<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MemberController extends Controller
{
    public function dashboard()
    {
        $member = Auth::user();
        
        // Récupérer les contributions du membre connecté triées par date
        $contributions = $member->contributions()->orderBy('collection_date', 'desc')->get();
        
        // Calculer le total versé
        $totalVersé = $contributions->sum('amount');
        
        // Calculer le pourcentage de progression
        $pourcentage = $member->objectif_annuel > 0 
            ? min(100, round(($totalVersé / $member->objectif_annuel) * 100)) 
            : 0;

        return view('member.dashboard', compact('member', 'contributions', 'totalVersé', 'pourcentage'));
    }
}