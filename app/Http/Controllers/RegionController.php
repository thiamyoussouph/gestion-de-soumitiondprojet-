<?php
namespace App\Http\Controllers;

use App\Models\Region;
use Illuminate\Http\Request;

class RegionController extends Controller
{
    public function index()
    {
        $regions = Region::latest()->get();
        return view('regions.index', compact('regions'));
    }

    public function store(Request $request)
    {
        $request->validate(['nom' => 'required|string|max:255']);
        Region::create(['nom' => $request->nom]);
        return redirect()->route('regions.index')->with('success', 'Région ajoutée avec succès');
    }

    public function update(Request $request, Region $region)
    {
        $request->validate(['nom' => 'required|string|max:255']);
        $region->update(['nom' => $request->nom]);
        return redirect()->route('regions.index')->with('success', 'Région mise à jour.');
    }

    public function destroy(Region $region)
    {
        $region->delete();
        return redirect()->route('regions.index')->with('success', 'Région supprimée.');
    }
}
