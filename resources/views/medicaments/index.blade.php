@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Liste des Médicaments</h1>
    </div>

    <div class="card shadow-sm mb-4 border-0">
        <div class="card-body p-4">
            <form action="{{ route('medicaments.index') }}" method="GET">
                <div class="input-group input-group-lg">
                    <span class="input-group-text bg-white border-end-0 text-muted">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Rechercher un médicament (nom, code...)" value="{{ request('search') }}">
                    <button type="submit" class="btn btn-primary px-4">Rechercher</button>
                    @if(request('search'))
                        <a href="{{ route('medicaments.index') }}" class="btn btn-outline-secondary px-4">Effacer</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="py-3 ps-4">Code</th>
                            <th class="py-3">Désignation</th>
                            <th class="py-3">Laboratoire</th>
                            <th class="py-3 pe-4 text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($medicaments as $medicament)
                            <tr>
                                <td class="ps-4 fw-bold text-muted">{{ $medicament->code_medicament }}</td>
                                <td>{{ $medicament->designation }}</td>
                                <td><span class="badge bg-info bg-opacity-10 text-info">{{ $medicament->laboratoire }}</span></td>
                                <td class="pe-4 text-end">
                                    <a href="{{ route('medicaments.show', $medicament->code_medicament) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye me-1"></i> Détails
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                                    Aucun médicament trouvé.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $medicaments->links() }}
    </div>
</div>
@endsection
