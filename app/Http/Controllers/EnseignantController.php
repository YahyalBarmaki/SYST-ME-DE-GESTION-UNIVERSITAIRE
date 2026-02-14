<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEnseignantRequest;
use App\Http\Requests\UpdateEnseignantRequest;
use App\Models\Enseignant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EnseignantController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $statut = $request->input('statut', 'actif');

        $query = Enseignant::query()->search($search);

        if ($statut !== 'tous') {
            $query->where('statut', $statut);
        }

        $enseignants = $query->orderBy('nom')->paginate(10)->withQueryString();

        return view('enseignants.index', compact('enseignants', 'search', 'statut'));
    }

    public function create(): View
    {
        return view('enseignants.create');
    }

    public function store(StoreEnseignantRequest $request): RedirectResponse
    {
        Enseignant::create($request->validated());

        return redirect()->route('enseignants.index')
            ->with('success', 'Enseignant ajouté avec succès.');
    }

    public function edit(Enseignant $enseignant): View
    {
        return view('enseignants.edit', compact('enseignant'));
    }

    public function update(UpdateEnseignantRequest $request, Enseignant $enseignant): RedirectResponse
    {
        $enseignant->update($request->validated());

        return redirect()->route('enseignants.index')
            ->with('success', 'Enseignant modifié avec succès.');
    }

    public function destroy(Enseignant $enseignant): RedirectResponse
    {
        $enseignant->update(['statut' => 'inactif']);

        return redirect()->route('enseignants.index')
            ->with('success', 'Enseignant désactivé avec succès.');
    }
}