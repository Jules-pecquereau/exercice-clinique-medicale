@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Modifier le patient</h1>
        <a href="{{ route('patients.show', $patient) }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Retour
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form method="post" action="{{ route('patients.update', $patient) }}">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nom</label>
                        <input name="nom" class="form-control" value="{{ old('nom', $patient->nom) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Prénom</label>
                        <input name="prenom" class="form-control" value="{{ old('prenom', $patient->prenom) }}">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-bold">Adresse</label>
                        <input name="adresse" class="form-control" value="{{ old('adresse', $patient->adresse) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Ville</label>
                        <select name="ville_id" class="form-select">
                            <option value="">Sélectionner...</option>
                            @foreach($villes as $ville)
                                <option value="{{ $ville->id }}" {{ old('ville_id', $patient->ville_id) == $ville->id ? 'selected' : '' }}>
                                    {{ $ville->nom }} ({{ $ville->code_postal }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Pays</label>
                        <input name="pays" class="form-control" value="{{ old('pays', $patient->pays) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Numéro Sécu</label>
                        <input name="numero_secu" class="form-control" value="{{ old('numero_secu', $patient->numero_secu) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Téléphone</label>
                        <input name="telephone" class="form-control" value="{{ old('telephone', $patient->telephone) }}">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-bold">Email</label>
                        <input name="email" type="email" class="form-control" value="{{ old('email', $patient->email) }}">
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-end gap-2">
                    <a href="{{ route('patients.show', $patient) }}" class="btn btn-light">Annuler</a>
                    <button class="btn btn-primary px-4">
                        <i class="bi bi-save me-1"></i> Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
