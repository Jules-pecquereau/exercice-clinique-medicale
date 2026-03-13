@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card mb-5 border-0 shadow-lg overflow-hidden">
            <div class="card-header bg-primary text-white p-4 text-center">
                <h2 class="mb-0 fw-bold">Bienvenue sur votre Espace Médical</h2>
                <p class="mb-0 mt-2 opacity-75">Gérez vos consultations et patients en toute simplicité</p>
            </div>
            <div class="card-body p-5 text-center bg-white">
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <p class="lead text-muted mb-4">
                            Accédez rapidement à vos outils de gestion quotidienne. Créez des dossiers patients, rédigez des ordonnances et consultez l'historique médical.
                        </p>
                        <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
                            <a href="{{ route('patients.index') }}" class="btn btn-primary btn-lg px-5 py-3 shadow-sm">
                                <i class="bi bi-people-fill me-2"></i> Liste des Patients
                            </a>
                            <a href="{{ route('patients.create') }}" class="btn btn-outline-primary btn-lg px-5 py-3 shadow-sm">
                                <i class="bi bi-person-plus-fill me-2"></i> Nouveau Patient
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm hover-card">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-circle text-primary me-3">
                                <i class="bi bi-people fs-3"></i>
                            </div>
                            <h4 class="card-title mb-0">Gestion des Patients</h4>
                        </div>
                        <p class="card-text text-muted">
                            Accédez à la liste complète de vos patients, consultez leur historique médical, mettez à jour leurs informations et démarrez de nouvelles consultations.
                        </p>
                        <a href="{{ route('patients.index') }}" class="btn btn-link text-decoration-none p-0 fw-bold">
                            Gérer les patients <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm hover-card">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-success bg-opacity-10 p-3 rounded-circle text-success me-3">
                                <i class="bi bi-file-medical fs-3"></i>
                            </div>
                            <h4 class="card-title mb-0">Consultations & Ordonnances</h4>
                        </div>
                        <p class="card-text text-muted">
                            Effectuez des consultations complètes, recherchez des médicaments dans la base de données et générez des ordonnances professionnelles au format PDF.
                        </p>
                        <small class="text-muted d-block mt-3">
                            <i class="bi bi-info-circle me-1"></i> Accessible via la fiche d'un patient
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
