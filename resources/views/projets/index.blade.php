@extends('layouts.app')

@section('title', 'Mes projets')
@section('content')
dddddd
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-folder-open me-2 text-primary"></i>
            Mes projets soumis
        </h2>
        <a href="{{ route('projets.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Nouveau projet
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header bg-white border-bottom">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5 class="mb-0">Liste des projets</h5>
                </div>
                <div class="col-md-6">
                    <form method="GET" class="d-flex">
                        <input type="text" name="search" class="form-control me-2" placeholder="Rechercher..." value="{{ request('search') }}">
                        <button type="submit" class="btn btn-outline-secondary">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Nom du projet</th>
                            <th>Offre</th>
                            <th>Statut</th>
                            <th>Dates</th>
                            <th>Budget</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($projets as $projet)
                            <tr>
                                <td class="ps-4 align-middle">
                                    <div class="fw-bold">{{ $projet->nom_projet }}</div>
                                    <small class="text-muted">{{ Str::limit($projet->objet_projet, 50) }}</small>
                                </td>
                                <td class="align-middle">
                                    @if($projet->offre)
                                        <span class="badge bg-primary bg-opacity-10 text-primary">
                                            {{ $projet->offre->titre }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary">N/A</span>
                                    @endif
                                </td>
                                <td class="align-middle">
                                    @php
                                        $statusColors = [
                                            'Validé' => 'success',
                                            'Rejeté' => 'danger',
                                            'En attente' => 'warning',
                                            'En cours' => 'info'
                                        ];
                                        $color = $statusColors[$projet->statut->libelle] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $color }}-soft text-{{ $color }}">
                                        <i class="fas fa-{{ $projet->statut->libelle === 'Validé' ? 'check' : ($projet->statut->libelle === 'Rejeté' ? 'times' : 'clock') }} me-1"></i>
                                        {{ $projet->statut->libelle }}
                                    </span>
                                </td>
                                <td class="align-middle">
                                    <small>
                                        <div>{{ $projet->debut_execution->format('d/m/Y') }}</div>
                                        <div class="text-muted">au</div>
                                        <div>{{ $projet->fin_execution->format('d/m/Y') }}</div>
                                    </small>
                                </td>
                                <td class="align-middle">
                                    <div class="fw-bold">{{ number_format($projet->total_budget, 0, ',', ' ') }} FCFA</div>
                                    <small class="text-muted">Dont {{ number_format($projet->subvention_sollicitee, 0, ',', ' ') }} FCFA subvention</small>
                                </td>
                                <td class="text-end pe-4 align-middle">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('projets.show', $projet) }}" class="btn btn-sm btn-outline-info" title="Voir">
                                            <i class="far fa-eye"></i>
                                        </a>
                                        @if($projet->statut->libelle === 'En attente')
                                            <a href="{{ route('projets.edit', $projet) }}" class="btn btn-sm btn-outline-primary" title="Modifier">
                                                <i class="far fa-edit"></i>
                                            </a>
                                        @endif
                                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li>
                                                <a class="dropdown-item" href="{{ route('projets.show', $projet) }}">
                                                    <i class="far fa-eye me-2"></i> Détails
                                                </a>
                                            </li>
                                            @if($projet->statut->libelle === 'En attente')
                                            <li>
                                                <a class="dropdown-item" href="{{ route('projets.edit', $projet) }}">
                                                    <i class="far fa-edit me-2"></i> Modifier
                                                </a>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <form method="POST" action="{{ route('projets.destroy', $projet) }}" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce projet ?')">
                                                        <i class="far fa-trash-alt me-2"></i> Supprimer
                                                    </button>
                                                </form>
                                            </li>
                                            @endif
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <i class="fas fa-folder-open fa-2x text-muted mb-3"></i>
                                    <h5 class="text-muted">Aucun projet trouvé</h5>
                                    <a href="{{ route('projets.create') }}" class="btn btn-primary mt-2">
                                        <i class="fas fa-plus me-1"></i> Créer un projet
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($projets->hasPages())
        <div class="card-footer bg-white border-top">
            <div class="d-flex justify-content-center">
                {{ $projets->withQueryString()->links() }}
            </div>
        </div>
        @endif
    </div>
</div>
@endsection