@extends('layouts.app')
@section('title', 'Liste des Offres')
@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h2 class="h5 mb-0">Liste des Offres</h2>
                    <div>
                        <a href="{{ route('offres.create') }}" class="btn btn-light btn-sm text-primary">
                            <i class="bi bi-plus-circle me-1"></i> Nouvelle Offre
                        </a>
                        <a href="{{ route('projets.create') }}" class="btn btn-outline-light btn-sm ms-2">
                            <i class="bi bi-file-earmark-plus me-1"></i> Soumettre un Projet
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Titre</th>
                                    <th>Description</th>
                                    <th>Date limite</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($offres as $offre)
                                <tr>
                                    <td class="fw-bold">{{ $offre->titre }}</td>
                                    <td>{{ Str::limit($offre->description, 80) }}</td>
                                    <td>
                                        <span class="badge bg-{{ $offre->date_limite > now() ? 'info' : 'danger' }}">
                                            {{ $offre->date_limite->format('d/m/Y') }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $offre->active ? 'success' : 'secondary' }}">
                                            {{ $offre->active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('offres.show', $offre) }}" class="btn btn-outline-info" title="Voir">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('offres.edit', $offre) }}" class="btn btn-outline-primary" title="Modifier">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('offres.destroy', $offre) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger" title="Supprimer" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette offre ?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if($offres->isEmpty())
                        <div class="text-center py-5">
                            <i class="bi bi-inbox" style="font-size: 3rem; color: #6c757d;"></i>
                            <h5 class="mt-3">Aucune offre disponible</h5>
                            <p class="text-muted">Commencez par créer une nouvelle offre</p>
                            <a href="{{ route('offres.create') }}" class="btn btn-primary mt-2">
                                <i class="bi bi-plus-circle me-1"></i> Créer une offre
                            </a>
                        </div>
                    @endif
                </div>

                @if($offres->hasPages())
                <div class="card-footer">
                    {{ $offres->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    .table-hover tbody tr:hover {
        background-color: rgba(13, 110, 253, 0.05);
    }
    .card {
        border-radius: 10px;
        overflow: hidden;
    }
    .badge {
        font-size: 0.8em;
        padding: 5px 8px;
    }
</style>
@endsection