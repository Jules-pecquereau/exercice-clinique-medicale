@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">Patients</h1>
    <a class="btn btn-primary shadow-sm" href="{{ route('patients.create') }}">
        <i class="bi bi-person-plus-fill me-2"></i> Nouveau patient
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="py-3 ps-4">Nom & Prénom</th>
                        <th class="py-3">Téléphone</th>
                        <th class="py-3 pe-4 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($patients as $p)
                    <tr>
                        <td class="ps-4 fw-bold">{{ $p->nom }} {{ $p->prenom }}</td>
                        <td>
                            @if($p->telephone)
                                <span class="text-muted"><i class="bi bi-telephone me-1"></i> {{ $p->telephone }}</span>
                            @else
                                <span class="text-muted fst-italic">Non renseigné</span>
                            @endif
                        </td>
                        <td class="pe-4 text-end">
                            <div class="btn-group">
                                <a href="{{ route('patients.show', $p) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-folder2-open me-1"></i> Dossier
                                </a>
                                <a href="{{ route('patients.edit', $p) }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center py-5 text-muted">
                            <i class="bi bi-people fs-1 d-block mb-3"></i>
                            Aucun patient enregistré.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-4 d-flex justify-content-center">
    {{ $patients->links() }}
</div>

@endsection
