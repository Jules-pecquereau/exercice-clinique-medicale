@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Nouveau patient</h1>
        <a href="{{ route('patients.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Retour
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form method="post" action="{{ route('patients.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nom</label>
                        <input name="nom" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Prénom</label>
                        <input name="prenom" class="form-control">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-bold">Adresse</label>
                        <input name="adresse" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Ville</label>
                        <select name="ville_id" class="form-select">
                            <option value="">Sélectionner...</option>
                            @foreach($villes as $ville)
                                <option value="{{ $ville->id }}">{{ $ville->nom }} ({{ $ville->code_postal }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Pays</label>
                        <input name="pays" class="form-control" value="France">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Numéro Sécu</label>
                        <input name="numero_secu" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Téléphone</label>
                        <input name="telephone" class="form-control">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-bold">Email</label>
                        <input name="email" type="email" class="form-control">
                    </div>
                </div>
                <div class="mt-4 d-flex justify-content-end gap-2">
                    <button class="btn btn-primary px-4">Créer</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
