<?php

namespace App\Http\Controllers;

use App\Models\Projet;
use App\Models\Offre;
use App\Models\Responsable;
use App\Models\StatutProjet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjetController extends Controller
{
    public function index()
    {
        $projets = Projet::where('user_id', Auth::id())
            ->with('offre', 'statut')
            ->latest()
            ->paginate(10);

        return view('projets.index', compact('projets'));
    }

    public function create()
    {
        $offres = Offre::all();
        $responsables = Responsable::all();
        return view('projets.create', compact('offres', 'responsables'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom_projet' => 'required|string|max:255',
            'objet_projet' => 'required|string|max:255',
            'duree_execution' => 'required|string|max:100',
            'debut_execution' => 'required|date',
            'fin_execution' => 'required|date|after_or_equal:debut_execution',
            'zone_execution' => 'required|string|max:255',
            'contact' => 'required|string|max:255',
            'innovation' => 'required|string|max:255',
            'resume' => 'required|string',
            'description_generale' => 'required|string',
            'description_objectif' => 'required|string',
            'subvention_sollicitee' => 'required|numeric|min:0',
            'apport_personnel' => 'required|numeric|min:0',
            'total_budget' => 'required|numeric|min:0|gte:subvention_sollicitee',
            'description_activite' => 'required|string',
            'ressource_humaine' => 'required|string',
            'description_resultat' => 'required|string',
            'offre_id' => 'required|exists:offres,id',
            'responsable_id' => 'required|exists:responsables,id',
        ]);

        $statut = StatutProjet::firstOrCreate(['libelle' => 'Soumis']);

        Projet::create(array_merge($validated, [
            'user_id' => Auth::id(),
            'statut_projet_id' => $statut->id,
        ]));

        return redirect()->route('projets.index')->with('success', 'Projet soumis avec succès.');
    }

    public function show(Projet $projet)
    {
        $this->authorizeView($projet);
        return view('projets.show', compact('projet'));
    }

    public function edit(Projet $projet)
    {
        $this->authorizeView($projet);
        $offres = Offre::all();
        $responsables = Responsable::all();
        return view('projets.edit', compact('projet', 'offres', 'responsables'));
    }

    public function update(Request $request, Projet $projet)
    {
        $this->authorizeView($projet);

        $validated = $request->validate([
            'nom_projet' => 'required|string|max:255',
            'objet_projet' => 'required|string|max:255',
            'duree_execution' => 'required|string|max:100',
            'debut_execution' => 'required|date',
            'fin_execution' => 'required|date|after_or_equal:debut_execution',
            'zone_execution' => 'required|string|max:255',
            'contact' => 'required|string|max:255',
            'innovation' => 'required|string|max:255',
            'resume' => 'required|string',
            'description_generale' => 'required|string',
            'description_objectif' => 'required|string',
            'subvention_sollicitee' => 'required|numeric|min:0',
            'apport_personnel' => 'required|numeric|min:0',
            'total_budget' => 'required|numeric|min:0|gte:subvention_sollicitee',
            'description_activite' => 'required|string',
            'ressource_humaine' => 'required|string',
            'description_resultat' => 'required|string',
            'offre_id' => 'required|exists:offres,id',
            'responsable_id' => 'required|exists:responsables,id',
        ]);

        $projet->update($validated);

        return redirect()->route('projets.index')->with('success', 'Projet mis à jour.');
    }

    protected function authorizeView(Projet $projet)
    {
        if ($projet->user_id !== Auth::id()) {
            abort(403, 'Accès non autorisé.');
        }
    }

    public function adminIndex()
    {
        $projets = Projet::latest()
            ->with('user', 'offre', 'statut')
            ->paginate(10);

        return view('admin.projets.index', compact('projets'));
    }

    public function adminShow(Projet $projet)
    {
        return view('admin.projets.show', compact('projet'));
    }

    public function valider(Projet $projet)
    {
        $statutValide = StatutProjet::firstOrCreate(['libelle' => 'Validé']);
        $projet->update(['statut_projet_id' => $statutValide->id]);
        return back()->with('success', 'Projet validé.');
    }

    public function rejeter(Projet $projet)
    {
        $statutRejete = StatutProjet::firstOrCreate(['libelle' => 'Rejeté']);
        $projet->update(['statut_projet_id' => $statutRejete->id]);
        return back()->with('error', 'Projet rejeté.');
    }
}
