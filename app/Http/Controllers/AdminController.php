<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Projet;
use App\Models\Offre;
use App\Models\User;
use App\Models\StatutProjet;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function index()
    {
        // Statistiques classiques
        $totalProjets = Projet::count();
        $projetsValides = Projet::whereHas('statut', fn($q) => $q->where('libelle', 'Validé'))->count();
        $projetsRejetes = Projet::whereHas('statut', fn($q) => $q->where('libelle', 'Rejeté'))->count();
          $totalCandidats = User::where('role', User::ROLE_CANDIDAT)->count();
        $totalOffres = Offre::count();
        $totalSubventions = Projet::sum('subvention_sollicitee');
        $totalBudgets = Projet::sum('total_budget');

        // Calcul des évolutions
        $evolutionProjets = $this->calculateEvolution(Projet::class);
        $evolutionValides = $this->calculateEvolution(Projet::class, 'statut', 'Validé');
        $evolutionRejetes = $this->calculateEvolution(Projet::class, 'statut', 'Rejeté');
       $evolutionCandidats = $this->calculateEvolution(User::class, 'role', User::ROLE_CANDIDAT);

        // Offres actives/expirées
        $offresActives = Offre::where('date_limite', '>=', now())->count();
        $offresExpirees = Offre::where('date_limite', '<', now())->count();
        $pourcentageActives = $totalOffres > 0 ? round(($offresActives / $totalOffres) * 100) : 0;

        // Diagramme 1 : projets par statut
        $statuts = StatutProjet::withCount('projets')->get();

        // Diagramme 2 : répartition par offres
        $offres = Offre::withCount('projets')->get();

        // Diagramme 3 : projets par mois
        $projetsParMois = Projet::select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as mois"),
                DB::raw("COUNT(*) as total")
            )
            ->where('created_at', '>=', now()->subMonths(11)->startOfMonth())
            ->groupBy('mois')
            ->orderBy('mois')
            ->get();

        return view('admin.dashboard', compact(
            'totalProjets', 'projetsValides', 'projetsRejetes',
            'totalCandidats', 'totalOffres', 'totalSubventions', 'totalBudgets',
            'statuts', 'offres', 'projetsParMois',
            'evolutionProjets', 'evolutionValides', 'evolutionRejetes', 'evolutionCandidats',
            'offresActives', 'offresExpirees', 'pourcentageActives'
        ));
    }

   private function calculateEvolution($model, $relation = null, $condition = null)
{
    $currentMonth = $model::when($relation, function($query) use ($relation, $condition) {
            // Si c'est le rôle, on utilise where() directement
            if ($relation === 'role') {
                $query->where($relation, $condition);
            } 
            // Sinon on utilise whereHas() pour les relations
            else {
                $query->whereHas($relation, fn($q) => $q->where('libelle', $condition));
            }
        })
        ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
        ->count();

    $previousMonth = $model::when($relation, function($query) use ($relation, $condition) {
            if ($relation === 'role') {
                $query->where($relation, $condition);
            } else {
                $query->whereHas($relation, fn($q) => $q->where('libelle', $condition));
            }
        })
        ->whereBetween('created_at', [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()])
        ->count();

    if ($previousMonth == 0) {
        return $currentMonth > 0 ? 100 : 0;
    }

    return round((($currentMonth - $previousMonth) / $previousMonth) * 100, 1);
}
}