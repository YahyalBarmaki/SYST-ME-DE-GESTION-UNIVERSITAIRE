<?php

namespace App\Http\Controllers;

use App\Models\Enseignant;
use App\Models\Etudiant;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'etudiants_actifs' => Etudiant::active()->count(),
            'etudiants_inactifs' => Etudiant::where('statut', 'inactif')->count(),
            'enseignants_actifs' => Enseignant::active()->count(),
            'enseignants_inactifs' => Enseignant::where('statut', 'inactif')->count(),
        ];

        return view('dashboard', compact('stats'));
    }
}