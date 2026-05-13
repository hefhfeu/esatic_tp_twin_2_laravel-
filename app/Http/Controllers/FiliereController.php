<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use Illuminate\Http\Request;

class FiliereController extends Controller
{
    public function index()
    {
        $filieres = Filiere::all();
        return view('filieres.index', compact('filieres'));
    }

    public function create()
    {
        return view('filieres.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom_filiere' => 'required|max:100',
            'description_filiere' => 'nullable|max:255',
        ]);

        Filiere::create($request->all());
        return redirect()->route('filieres.index')->with('success', 'Filière ajoutée avec succès !');
    }

    public function edit(Filiere $filiere)
    {
        return view('filieres.edit', compact('filiere'));
    }

    public function update(Request $request, Filiere $filiere)
    {
        $request->validate([
            'nom_filiere' => 'required|max:100',
            'description_filiere' => 'nullable|max:255',
        ]);

        $filiere->update($request->all());
        return redirect()->route('filieres.index')->with('success', 'Filière modifiée avec succès !');
    }

    public function destroy(Filiere $filiere)
    {
        $filiere->delete();
        return redirect()->route('filieres.index')->with('success', 'Filière supprimée avec succès !');
    }
}
