@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Ordonnances du Dr. {{ $praticien->nom }} {{ $praticien->prenom }}</h1>
        <p class="text-muted mb-0">Schéma : Consultation_{{ $praticien->id }}</p>
    </div>
    <a href="{{ route('praticiens.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Retour aux praticiens
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="py-3 ps-4">Date</th>
                        <th class="py-3">Patient</th>
                        <th class="py-3 text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($ordonnances as $ordonnance)
                    <tr>
                        <td class="ps-4">
                            {{ \Carbon\Carbon::parse($ordonnance->date)->format('d/m/Y H:i') }}
                        </td>
                        <td>
                            @if($ordonnance->patient)
                                <a href="{{ route('patients.show', $ordonnance->patient) }}" class="text-decoration-none fw-bold">
                                    {{ $ordonnance->patient->nom }} {{ $ordonnance->patient->prenom }}
                                </a>
                            @else
                                <span class="text-muted">Patient inconnu</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('ordonnances.show', ['praticien' => $praticien->id, 'ordonnance' => $ordonnance->id]) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye me-1"></i> Voir
                            </a>
                            <a href="{{ route('ordonnances.pdf', ['praticien' => $praticien->id, 'ordonnance' => $ordonnance->id]) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-file-pdf me-1"></i> PDF
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center py-5 text-muted">
                            Aucune ordonnance trouvée pour ce praticien.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($ordonnances->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $ordonnances->links() }}
        </div>
    @endif
</div>
@endsection
