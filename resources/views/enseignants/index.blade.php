@extends('layouts.app')

@section('title', 'Liste des Enseignants')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-person-workspace"></i> Enseignants</h2>
        <a href="{{ route('enseignants.create') }}" class="btn btn-success">
            <i class="bi bi-plus-lg"></i> Nouvel enseignant
        </a>
    </div>

    {{-- Recherche et filtres --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('enseignants.index') }}" class="row g-3">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Rechercher par matricule, nom, prénom ou département..." value="{{ $search }}">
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
                    <button type="submit" class="btn btn-outline-success w-100">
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
                        <th>Grade</th>
                        <th>Département</th>
                        <th>Statut</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($enseignants as $enseignant)
                        <tr>
                            <td><strong>{{ $enseignant->matricule }}</strong></td>
                            <td>{{ $enseignant->nom }}</td>
                            <td>{{ $enseignant->prenom }}</td>
                            <td>{{ $enseignant->email }}</td>
                            <td>{{ $enseignant->telephone ?? '—' }}</td>
                            <td>{{ $enseignant->grade }}</td>
                            <td>{{ $enseignant->departement }}</td>
                            <td>
                                <span class="badge {{ $enseignant->statut === 'actif' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ ucfirst($enseignant->statut) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('enseignants.edit', $enseignant) }}" class="btn btn-sm btn-outline-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if($enseignant->statut === 'actif')
                                    <form action="{{ route('enseignants.destroy', $enseignant) }}" method="POST" class="d-inline" onsubmit="return confirm('Voulez-vous désactiver cet enseignant ?')">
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
                            <td colspan="9" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3"></i>
                                <p class="mt-2">Aucun enseignant trouvé.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $enseignants->links() }}
    </div>
@endsection