<?php

// app/Http/Controllers/ResponsableController.php

namespace App\Http\Controllers;

use App\Models\Quartier;
use App\Models\Responsable;
use Illuminate\Http\Request;
use App\Models\TypeResponsable;

class ResponsableController extends Controller
{
    public function index() {
        $responsables = Responsable::latest()->paginate(10); // ✅ pagination activée
        return view('responsables.index', compact('responsables'));
    }

    public function create() {
        $quartiers = Quartier::all();
        $types = TypeResponsable::all();
        return view('responsables.create', compact('quartiers', 'types'));
    }

    public function store(Request $request) {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:responsables,email',
            'telephone' => 'required|string|max:20',
            'quartier_id' => 'required|exists:quartiers,id',
            'type_id' => 'required|exists:type_responsables,id',
        ]);

        Responsable::create($request->all());
        return redirect()->route('responsables.index')->with('success', 'Responsable ajouté avec succès.');
    }

    public function show(Responsable $responsable) {
        return view('responsables.show', compact('responsable'));
    }

    public function edit(Responsable $responsable) {
        $quartiers = Quartier::all();
        $types = TypeResponsable::all();

        return view('responsables.edit', compact('responsable', 'quartiers', 'types'));
    }

    public function update(Request $request, Responsable $responsable) {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:responsables,email,' . $responsable->id,
            'telephone' => 'required|string|max:20',
            'quartier_id' => 'required|exists:quartiers,id',
            'type_id' => 'required|exists:type_responsables,id',
        ]);

        $responsable->update($request->all());
        return redirect()->route('responsables.index')->with('success', 'Responsable mis à jour.');
    }

    public function destroy(Responsable $responsable) {
        $responsable->delete();
        return redirect()->route('responsables.index')->with('success', 'Responsable supprimé.');
    }
}
