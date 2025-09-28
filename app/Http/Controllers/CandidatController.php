<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Projet;
use App\Models\StatutProjet;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CandidatController extends Controller
{
   public function index()
{
    $userId = Auth::id();

    // Statistiques de base
    $totalProjets = Projet::where('user_id', $userId)->count();
    
    $projetsValides = Projet::where('user_id', $userId)
        ->whereHas('statut', fn($q) => $q->where('libelle', 'Validé')) // Changé ici
        ->count();
        
    $projetsRejetes = Projet::where('user_id', $userId)
        ->whereHas('statut', fn($q) => $q->where('libelle', 'Rejeté')) // Changé ici
        ->count();
        
    $totalSubventions = Projet::where('user_id', $userId)->sum('subvention_sollicitee');
    $totalBudgets = Projet::where('user_id', $userId)->sum('total_budget');

    // Statuts pour le graphique
    $statuts = StatutProjet::withCount([
        'projets' => fn($q) => $q->where('user_id', $userId)
    ])->get();

    // Derniers projets comme activités récentes
    $recentActivities = Projet::where('user_id', $userId)
        ->with('statut') // Changé ici
        ->orderBy('created_at', 'desc')
        ->limit(5)
        ->get()
        ->map(function($projet) {
            return [
                'title' => 'Projet: ' . $projet->nom_projet,
                'date' => $projet->created_at->format('d/m/Y H:i'),
                'icon' => $this->getProjetIcon($projet),
                'color' => $this->getProjetColor($projet),
                'statut' => $projet->statut->libelle // Changé ici
            ];
        });

    return view('candidat.dashboard', compact(
        'totalProjets', 'projetsValides', 'projetsRejetes',
        'totalSubventions', 'totalBudgets', 'statuts',
        'recentActivities'
    ));
}

private function getProjetIcon($projet)
{
    $statut = strtolower($projet->statut->libelle); // Changé ici
    
    return match($statut) {
        'validé' => 'check-circle',
        'rejeté' => 'times-circle',
        'en attente' => 'clock',
        'en cours' => 'spinner',
        default => 'file-alt'
    };
}

private function getProjetColor($projet)
{
    $statut = strtolower($projet->statut->libelle); // Changé ici
    
    return match($statut) {
        'validé' => 'success',
        'rejeté' => 'danger',
        'en attente' => 'warning',
        'en cours' => 'info',
        default => 'primary'
    };
}
}