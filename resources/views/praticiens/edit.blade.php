@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Modifier Praticien</h1>
        <a href="{{ route('praticiens.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Retour
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form method="post" action="{{ route('praticiens.update', $praticien) }}">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nom</label>
                        <input name="nom" class="form-control" value="{{ old('nom', $praticien->nom) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Prénom</label>
                        <input name="prenom" class="form-control" value="{{ old('prenom', $praticien->prenom) }}" required>
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-end gap-2">
                    <a href="{{ route('praticiens.index') }}" class="btn btn-light">Annuler</a>
                    <button class="btn btn-primary px-4">
                        <i class="bi bi-save me-1"></i> Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
