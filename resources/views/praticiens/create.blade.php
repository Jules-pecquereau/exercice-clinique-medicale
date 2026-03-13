@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Nouveau Praticien</h1>
        <a href="{{ route('praticiens.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Retour
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <div class="alert alert-info">
                <i class="bi bi-info-circle-fill me-2"></i>
                La création d'un praticien entraînera automatiquement la création d'un <strong>schéma PostgreSQL dédié</strong> pour isoler ses données.
            </div>

            <form method="post" action="{{ route('praticiens.store') }}">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nom</label>
                        <input name="nom" class="form-control" required placeholder="Ex: Dupont">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Prénom</label>
                        <input name="prenom" class="form-control" required placeholder="Ex: Jean">
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-end gap-2">
                    <a href="{{ route('praticiens.index') }}" class="btn btn-light">Annuler</a>
                    <button class="btn btn-primary px-4">
                        <i class="bi bi-save me-1"></i> Créer le praticien
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
