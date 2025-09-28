<?php

namespace App\Http\Controllers;

namespace App\Http\Controllers;

use App\Models\Commune;
use App\Models\Departement;
use Illuminate\Http\Request;

class CommuneController extends Controller
{
    public function index()
    {
        $communes = Commune::with('departement')->latest()->get();
        $departements = Departement::all();
        return view('communes.index', compact('communes', 'departements'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'departement_id' => 'required|exists:departements,id'
        ]);

        Commune::create($request->all());
        return redirect()->route('communes.index')->with('success', 'Commune ajoutée avec succès');
    }

    public function update(Request $request, Commune $commune)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'departement_id' => 'required|exists:departements,id'
        ]);

        $commune->update($request->all());
        return redirect()->route('communes.index')->with('success', 'Commune mise à jour.');
    }

    public function destroy(Commune $commune)
    {
        $commune->delete();
        return redirect()->route('communes.index')->with('success', 'Commune supprimée.');
    }
}

