@extends('layouts.app')
@section('title', 'Détails de l\'Offre')
@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0">
                <!-- En-tête avec boutons d'action -->
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="h4 mb-0"><i class="bi bi-file-earmark-text me-2"></i>{{ $offre->titre }}</h2>
                        <span class="badge bg-{{ $offre->date_limite > now() ? 'success' : 'danger' }} mt-2">
                            {{ $offre->date_limite > now() ? 'Active' : 'Expirée' }}
                        </span>
                    </div>
                    <div class="btn-group">
                        <a href="{{ route('offres.edit', $offre) }}" class="btn btn-sm btn-light text-primary">
                            <i class="bi bi-pencil me-1"></i> Modifier
                        </a>
                        <a href="{{ route('offres.index') }}" class="btn btn-sm btn-light text-primary ms-2">
                            <i class="bi bi-arrow-left me-1"></i> Retour
                        </a>
                    </div>
                </div>

                <!-- Corps de la carte -->
                <div class="card-body">
                    <!-- Section Description -->
                    <div class="mb-4">
                        <h5 class="text-primary mb-3"><i class="bi bi-text-paragraph me-2"></i>Description</h5>
                        <div class="p-3 bg-light rounded">
                            {!! nl2br(e($offre->description)) !!}
                        </div>
                    </div>

                    <!-- Informations complémentaires -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="p-3 bg-light rounded h-100">
                                <h5 class="text-primary mb-3"><i class="bi bi-calendar-date me-2"></i>Dates clés</h5>
                                <ul class="list-unstyled">
                                    <li class="mb-2">
                                        <strong>Date limite :</strong> 
                                        {{ $offre->date_limite->format('d/m/Y') }}
                                    </li>
                                    <li>
                                        <strong>Publiée le :</strong> 
                                        {{ $offre->created_at->format('d/m/Y') }}
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="p-3 bg-light rounded h-100">
                                <h5 class="text-primary mb-3"><i class="bi bi-info-circle me-2"></i>Statut</h5>
                                <ul class="list-unstyled">
                                    <li class="mb-2">
                                        <strong>Jours restants :</strong> 
                                        {{ max(0, now()->diffInDays($offre->date_limite, false)) }} jours
                                    </li>
                                    <li>
                                        <strong>Visibilité :</strong> 
                                        <span class="badge bg-{{ $offre->active ? 'success' : 'success' }}">
                                            {{ $offre->active ? 'Visible' : 'Visible' }}
                                        </span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Section Candidatures -->
                    <div class="mb-4">
                        <h5 class="text-primary mb-3"><i class="bi bi-people me-2"></i>Candidatures</h5>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            {{ $offre->projets->count() }} candidature(s) reçue(s) pour cette offre
                        </div>
                    </div>
                </div>

                <!-- Pied de carte -->
                <div class="card-footer bg-light d-flex justify-content-between align-items-center">
                    <small class="text-muted">
                        Dernière modification : {{ $offre->updated_at->format('d/m/Y à H:i') }}
                    </small>
                    <form action="{{ route('offres.destroy', $offre) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" 
                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette offre ?')">
                            <i class="bi bi-trash me-1"></i> Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border-radius: 0.75rem;
    }
    .bg-light {
        background-color: #f8fafc !important;
    }
    .rounded {
        border-radius: 0.5rem !important;
    }
    .badge {
        font-size: 0.8em;
        padding: 0.35em 0.65em;
    }
</style>
@endsection