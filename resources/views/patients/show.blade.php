@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800">{{ $patient->nom }} {{ $patient->prenom }}</h1>
        <div class="text-muted mb-0 small">
            @if($patient->email)
                <div class="mb-1"><i class="bi bi-envelope me-2"></i> {{ $patient->email }}</div>
            @endif
            @if($patient->telephone)
                <div class="mb-1"><i class="bi bi-telephone me-2"></i> {{ $patient->telephone }}</div>
            @endif
            @if($patient->adresse)
                <div class="mb-1">
                    <i class="bi bi-geo-alt me-2"></i>
                    {{ $patient->adresse }}
                    @if($patient->ville)
                        , {{ $patient->ville->nom }}
                    @endif
                    @if($patient->pays)
                        , {{ $patient->pays }}
                    @endif
                </div>
            @endif
            @if($patient->numero_secu)
                <div><i class="bi bi-card-heading me-2"></i> Sécu: {{ $patient->numero_secu }}</div>
            @endif
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('patients.edit', $patient) }}" class="btn btn-outline-secondary">
            <i class="bi bi-pencil me-1"></i> Modifier
        </a>
        <a class="btn btn-primary shadow-sm" href="{{ route('consultations.create', $patient) }}">
            <i class="bi bi-plus-lg me-1"></i> Nouvelle consultation
        </a>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white py-3">
        <h5 class="m-0 font-weight-bold text-primary">Historique des Ordonnances</h5>
    </div>
    <div class="card-body p-0">
        <div class="list-group list-group-flush">
            @forelse($patient->ordonnances as $o)
                <div class="list-group-item p-3">
                    <div class="d-flex w-100 justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1 fw-bold text-dark">
                                <i class="bi bi-calendar-event me-2 text-muted"></i>
                                {{ \Carbon\Carbon::parse($o->date)->format('d/m/Y H:i') }}
                            </h6>
                            <small class="text-muted">Dr. {{ $o->praticien->nom }} {{ $o->praticien->prenom }}</small>
                        </div>
                        <a href="{{ route('ordonnances.show', ['praticien' => $o->praticien->id, 'ordonnance' => $o->id]) }}" class="btn btn-sm btn-outline-info">
                            <i class="bi bi-file-earmark-medical me-1"></i> Voir
                        </a>
                    </div>
                </div>
            @empty
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-journal-medical fs-1 d-block mb-2"></i>
                    Aucune ordonnance enregistrée pour ce patient.
                </div>
            @endforelse
        </div>
    </div>
</div>

@endsection
