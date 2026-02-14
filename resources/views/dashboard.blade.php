@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
    <h2 class="mb-4"><i class="bi bi-speedometer2"></i> Tableau de bord</h2>

    <div class="row g-4">
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="fs-1 text-primary"><i class="bi bi-people-fill"></i></div>
                    <h3 class="fw-bold">{{ $stats['etudiants_actifs'] }}</h3>
                    <p class="text-muted mb-0">Étudiants actifs</p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="fs-1 text-secondary"><i class="bi bi-people"></i></div>
                    <h3 class="fw-bold">{{ $stats['etudiants_inactifs'] }}</h3>
                    <p class="text-muted mb-0">Étudiants inactifs</p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="fs-1 text-success"><i class="bi bi-person-workspace"></i></div>
                    <h3 class="fw-bold">{{ $stats['enseignants_actifs'] }}</h3>
                    <p class="text-muted mb-0">Enseignants actifs</p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="fs-1 text-secondary"><i class="bi bi-person"></i></div>
                    <h3 class="fw-bold">{{ $stats['enseignants_inactifs'] }}</h3>
                    <p class="text-muted mb-0">Enseignants inactifs</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-5 g-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-people"></i> Gestion des Étudiants</h5>
                    <p class="text-muted">Gérer les inscriptions, consultations et mises à jour des étudiants.</p>
                    <a href="{{ route('etudiants.index') }}" class="btn btn-primary">
                        <i class="bi bi-arrow-right"></i> Accéder
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-person-workspace"></i> Gestion des Enseignants</h5>
                    <p class="text-muted">Gérer le corps enseignant, grades et départements.</p>
                    <a href="{{ route('enseignants.index') }}" class="btn btn-success">
                        <i class="bi bi-arrow-right"></i> Accéder
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection