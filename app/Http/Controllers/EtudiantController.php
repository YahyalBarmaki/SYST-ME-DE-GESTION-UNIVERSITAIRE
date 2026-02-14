<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEtudiantRequest;
use App\Http\Requests\UpdateEtudiantRequest;
use App\Models\Etudiant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EtudiantController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $statut = $request->input('statut', 'actif');

        $query = Etudiant::query()->search($search);

        if ($statut !== 'tous') {
            $query->where('statut', $statut);
        }

        $etudiants = $query->orderBy('nom')->paginate(10)->withQueryString();

        return view('etudiants.index', compact('etudiants', 'search', 'statut'));
    }

    public function create(): View
    {
        return view('etudiants.create');
    }

    public function store(StoreEtudiantRequest $request): RedirectResponse
    {
        Etudiant::create($request->validated());

        return redirect()->route('etudiants.index')
            ->with('success', 'Étudiant ajouté avec succès.');
    }

    public function edit(Etudiant $etudiant): View
    {
        return view('etudiants.edit', compact('etudiant'));
    }

    public function update(UpdateEtudiantRequest $request, Etudiant $etudiant): RedirectResponse
    {
        $etudiant->update($request->validated());

        return redirect()->route('etudiants.index')
            ->with('success', 'Étudiant modifié avec succès.');
    }

    public function destroy(Etudiant $etudiant): RedirectResponse
    {
        $etudiant->update(['statut' => 'inactif']);

        return redirect()->route('etudiants.index')
            ->with('success', 'Étudiant désactivé avec succès.');
    }
}