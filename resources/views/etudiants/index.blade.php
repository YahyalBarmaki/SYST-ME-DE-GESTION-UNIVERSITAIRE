@extends('layouts.app')

@section('title', 'Liste des Étudiants')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-people"></i> Étudiants</h2>
        <a href="{{ route('etudiants.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Nouvel étudiant
        </a>
    </div>

    {{-- Recherche et filtres --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('etudiants.index') }}" class="row g-3">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Rechercher par matricule, nom ou prénom..." value="{{ $search }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="statut" class="form-select">
                        <option value="actif" {{ $statut === 'actif' ? 'selected' : '' }}>Actifs</option>
                        <option value="inactif" {{ $statut === 'inactif' ? 'selected' : '' }}>Inactifs</option>
                        <option value="tous" {{ $statut === 'tous' ? 'selected' : '' }}>Tous</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-outline-primary w-100">
                        <i class="bi bi-funnel"></i> Filtrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Tableau --}}
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Matricule</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Date de naissance</th>
                        <th>Statut</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($etudiants as $etudiant)
                        <tr>
                            <td><strong>{{ $etudiant->matricule }}</strong></td>
                            <td>{{ $etudiant->nom }}</td>
                            <td>{{ $etudiant->prenom }}</td>
                            <td>{{ $etudiant->email }}</td>
                            <td>{{ $etudiant->telephone ?? '—' }}</td>
                            <td>{{ $etudiant->date_naissance->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge {{ $etudiant->statut === 'actif' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ ucfirst($etudiant->statut) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('etudiants.edit', $etudiant) }}" class="btn btn-sm btn-outline-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if($etudiant->statut === 'actif')
                                    <form action="{{ route('etudiants.destroy', $etudiant) }}" method="POST" class="d-inline" onsubmit="return confirm('Voulez-vous désactiver cet étudiant ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3"></i>
                                <p class="mt-2">Aucun étudiant trouvé.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $etudiants->links() }}
    </div>
@endsection