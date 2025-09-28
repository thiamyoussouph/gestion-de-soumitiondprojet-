@extends('layouts.app')
@section('title', 'Liste des Responsables')
@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h2 class="h5 mb-0"><i class="bi bi-people-fill me-2"></i>Liste des Responsables</h2>
                    <a href="{{ route('responsables.create') }}" class="btn btn-light btn-sm text-primary">
                        <i class="bi bi-plus-circle me-1"></i> Ajouter
                    </a>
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
                            <thead class="table-primary">
                                <tr>
                                    <th>Nom</th>
                                    <th>Prénom</th>
                                    <th>Email</th>
                                    <th>Téléphone</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($responsables as $responsable)
                                <tr>
                                    <td class="fw-bold">{{ $responsable->nom }}</td>
                                    <td>{{ $responsable->prenom }}</td>
                                    <td>
                                        <a href="mailto:{{ $responsable->email }}" class="text-primary">
                                            {{ $responsable->email }}
                                        </a>
                                    </td>
                                    <td>
                                        @if($responsable->telephone)
                                            <a href="tel:{{ $responsable->telephone }}" class="text-decoration-none">
                                                {{ $responsable->telephone }}
                                            </a>
                                        @else
                                            <span class="text-muted">Non renseigné</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('responsables.show', $responsable) }}" class="btn btn-outline-info" title="Voir">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('responsables.edit', $responsable) }}" class="btn btn-outline-primary" title="Modifier">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('responsables.destroy', $responsable) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger" title="Supprimer" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce responsable ?')">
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

                    @if($responsables->isEmpty())
                        <div class="text-center py-5">
                            <i class="bi bi-people" style="font-size: 3rem; color: #6c757d;"></i>
                            <h5 class="mt-3">Aucun responsable enregistré</h5>
                            <p class="text-muted">Commencez par ajouter un nouveau responsable</p>
                            <a href="{{ route('responsables.create') }}" class="btn btn-primary mt-2">
                                <i class="bi bi-plus-circle me-1"></i> Ajouter un responsable
                            </a>
                        </div>
                    @endif
                </div>

                @if($responsables->hasPages())
                <div class="card-footer">
                    {{ $responsables->links() }}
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
    .btn-group-sm .btn {
        padding: 0.25rem 0.5rem;
    }
    a[href^="mailto:"], a[href^="tel:"] {
        text-decoration: none;
    }
    a[href^="mailto:"]:hover, a[href^="tel:"]:hover {
        text-decoration: underline;
    }
    .table-primary {
        --bs-table-bg: #e9f5ff;
        --bs-table-striped-bg: #dfeffd;
        --bs-table-hover-bg: #d5e9fc;
    }
</style>
@endsection