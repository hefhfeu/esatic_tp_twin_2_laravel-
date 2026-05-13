<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Etudiant;
use App\Models\Filiere;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EtudiantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $etudiants = Etudiant::with('filiere')->latest()->get();
        return view('etudiants.index', compact('etudiants'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $filieres = Filiere::all();
        return view('etudiants.create', compact('filieres'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:45',
            'prenoms' => 'required|string|max:45',
            'sexe' => 'nullable|in:M,F',
            'email' => 'required|email|max:45|unique:etudiants,email',
            'contact' => 'nullable|string|max:20',
            'quartier' => 'nullable|string|max:45',
            'presentation' => 'nullable|string',
            'filiere_id' => 'nullable|exists:filieres,id',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
                . '-' . Str::random(12)
                . '.' . $file->getClientOriginalExtension();

            $photoPath = $file->storeAs('etudiants', $filename, 'public');
        }

        $data = $validated;
        $data['photo'] = $photoPath;

        $etudiant = Etudiant::create($data);

        // Récupérer la relation pour l’affichage côté index si besoin
        $etudiant->load('filiere');

        return redirect()
            ->route('etudiants.index')
            ->with('success', 'Étudiant ajouté avec succès !');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $etudiant = Etudiant::with('filiere')->findOrFail($id);

        // Pas de vue show dédiée pour l’instant
        return redirect()->route('etudiants.edit', $etudiant->id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $etudiant = Etudiant::findOrFail($id);
        $filieres = Filiere::all();
        return view('etudiants.edit', compact('etudiant', 'filieres'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $etudiant = Etudiant::findOrFail($id);

        $validated = $request->validate([
            'nom' => 'required|string|max:45',
            'prenoms' => 'required|string|max:45',
            'sexe' => 'nullable|in:M,F',
            'email' => 'required|email|max:45|unique:etudiants,email,' . $etudiant->id,
            'contact' => 'nullable|string|max:20',
            'quartier' => 'nullable|string|max:45',
            'presentation' => 'nullable|string',
            'filiere_id' => 'nullable|exists:filieres,id',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $photoPath = $etudiant->photo;
        if ($request->hasFile('photo')) {
            // Supprimer l’ancienne photo si elle existe
            if (!empty($etudiant->photo)) {
                $oldPath = $etudiant->photo;
                \Illuminate\Support\Facades\Storage::disk('public')->delete($oldPath);
            }

            $file = $request->file('photo');
            $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
                . '-' . Str::random(12)
                . '.' . $file->getClientOriginalExtension();

            $photoPath = $file->storeAs('etudiants', $filename, 'public');
        }

        $data = $validated;
        $data['photo'] = $photoPath;

        $etudiant->update($data);

        return redirect()
            ->route('etudiants.index')
            ->with('success', 'Étudiant modifié avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $etudiant = Etudiant::findOrFail($id);

        if (!empty($etudiant->photo)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($etudiant->photo);
        }

        $etudiant->delete();

        return redirect()
            ->route('etudiants.index')
            ->with('success', 'Étudiant supprimé avec succès !');
    }
}
