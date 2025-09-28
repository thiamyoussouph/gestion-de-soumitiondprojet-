<?php

namespace App\Http\Controllers;

use App\Models\TypeResponsable;
use Illuminate\Http\Request;

class TypeResponsableController extends Controller
{
    public function index()
    {
        $types = TypeResponsable::latest()->get();
        return view('type_responsables.index', compact('types'));
    }

    public function store(Request $request)
    {
        $request->validate(['libelle' => 'required|string|max:255']);
        TypeResponsable::create(['libelle' => $request->libelle]);
        return redirect()->route('type-responsables.index')->with('success', 'Type ajouté avec succès');
    }

    public function update(Request $request, TypeResponsable $type_responsable)
    {
        $request->validate(['libelle' => 'required|string|max:255']);
        $type_responsable->update(['libelle' => $request->libelle]);
        return redirect()->route('type-responsables.index')->with('success', 'Type mis à jour');
    }

    public function destroy(TypeResponsable $type_responsable)
    {
        $type_responsable->delete();
        return redirect()->route('type-responsables.index')->with('success', 'Type supprimé');
    }
}