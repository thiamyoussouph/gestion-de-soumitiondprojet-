<?php

namespace App\Http\Controllers;

use App\Models\Quartier;
use App\Models\Commune;
use Illuminate\Http\Request;

class QuartierController extends Controller
{
    public function index()
    {
        $quartiers = Quartier::with('commune')->latest()->get();
        $communes = Commune::all();
        return view('quartiers.index', compact('quartiers', 'communes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'commune_id' => 'required|exists:communes,id'
        ]);

        Quartier::create($request->all());
        return redirect()->route('quartiers.index')->with('success', 'Quartier ajouté avec succès');
    }

    public function update(Request $request, Quartier $quartier)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'commune_id' => 'required|exists:communes,id'
        ]);

        $quartier->update($request->all());
        return redirect()->route('quartiers.index')->with('success', 'Quartier mis à jour.');
    }

    public function destroy(Quartier $quartier)
    {
        $quartier->delete();
        return redirect()->route('quartiers.index')->with('success', 'Quartier supprimé.');
    }
}
