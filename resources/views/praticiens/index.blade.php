@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">Gestion des Praticiens</h1>
    <a href="{{ route('praticiens.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-person-plus-fill me-2"></i> Nouveau Praticien
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="py-3 ps-4">Nom & Prénom</th>
                        <th class="py-3">Identifiant Schéma (Slug)</th>
                        <th class="py-3 pe-4 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($praticiens as $p)
                    <tr>
                        <td class="ps-4 fw-bold">{{ $p->nom }} {{ $p->prenom }}</td>
                        <td><code class="text-primary">Consultation_{{ $p->id }}</code></td>
                        <td class="pe-4 text-end">
                            <a href="{{ route('ordonnances.index', $p) }}" class="btn btn-sm btn-outline-info me-1">
                                <i class="bi bi-list-ul"></i> Ordonnances
                            </a>
                            <a href="{{ route('praticiens.edit', $p) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil"></i> Modifier
                            </a>
                            <!-- Bouton de suppression désactivé visuellement pour montrer la contrainte -->
                            <button class="btn btn-sm btn-outline-danger" disabled title="Suppression interdite">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center py-5 text-muted">
                            Aucun praticien enregistré.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
