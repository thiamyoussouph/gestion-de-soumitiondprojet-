@extends('layouts.app')
@section('title', 'Détails du Projet')
@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-lg border-0">
                <!-- En-tête avec boutons d'action -->
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                   <div>
    <h2 class="h4 mb-0"><i class="bi bi-folder me-2"></i>{{ $projet->nom_projet }}</h2>
    <span class="badge bg-{{ $projet->statut->libelle == 'Validé' ? 'success' : ($projet->statut->libelle == 'Rejeté' ? 'danger' : 'warning') }} mt-2">
        {{ ucfirst($projet->statut->libelle) }}
    </span>
</div>
                    <div class="btn-group">
                        <a href="{{ route('projets.edit', $projet) }}" class="btn btn-sm btn-light text-primary">
                            <i class="bi bi-pencil me-1"></i> Modifier
                        </a>
                        <a href="{{ route('projets.index') }}" class="btn btn-sm btn-light text-primary ms-2">
                            <i class="bi bi-arrow-left me-1"></i> Retour
                        </a>
                    </div>
                </div>

                <!-- Corps de la carte -->
                <div class="card-body">
                    <!-- Section Informations de base -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="info-card">
                                <h5 class="info-card-title">
                                    <i class="bi bi-info-circle text-primary me-2"></i>Informations de base
                                </h5>
                                <div class="info-card-body">
                                    <div class="info-item">
                                        <span class="info-label">Objet :</span>
                                        <span class="info-value">{{ $projet->objet_projet }}</span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Durée :</span>
                                        <span class="info-value">{{ $projet->duree_execution }}</span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Période :</span>
                                        <span class="info-value">
                                            {{ $projet->debut_execution->format('d/m/Y') }} - {{ $projet->fin_execution->format('d/m/Y') }}
                                        </span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Zone :</span>
                                        <span class="info-value">{{ $projet->zone_execution }}</span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Contact :</span>
                                        <span class="info-value">{{ $projet->contact }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-card">
                                <h5 class="info-card-title">
                                    <i class="bi bi-cash-stack text-success me-2"></i>Informations financières
                                </h5>
                                <div class="info-card-body">
                                    <div class="info-item">
                                        <span class="info-label">Subvention :</span>
                                        <span class="info-value">{{ number_format($projet->subvention_sollicitee, 0, ',', ' ') }} FCFA</span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Apport personnel :</span>
                                        <span class="info-value">{{ number_format($projet->apport_personnel, 0, ',', ' ') }} FCFA</span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Budget total :</span>
                                        <span class="info-value">{{ number_format($projet->total_budget, 0, ',', ' ') }} FCFA</span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Innovation :</span>
                                        <span class="info-value">{{ $projet->innovation }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section Description -->
                    <div class="info-card mb-4">
                        <h5 class="info-card-title">
                            <i class="bi bi-file-text text-info me-2"></i>Description du projet
                        </h5>
                        <div class="info-card-body">
                            <div class="mb-4">
                                <h6 class="section-subtitle">Résumé</h6>
                                <p class="text-justify">{{ $projet->resume }}</p>
                            </div>
                            <div class="mb-4">
                                <h6 class="section-subtitle">Description générale</h6>
                                <p class="text-justify">{{ $projet->description_generale }}</p>
                            </div>
                            <div class="mb-4">
                                <h6 class="section-subtitle">Objectifs</h6>
                                <p class="text-justify">{{ $projet->description_objectif }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Section Planification -->
                    <div class="info-card mb-4">
                        <h5 class="info-card-title">
                            <i class="bi bi-list-task text-warning me-2"></i>Planification
                        </h5>
                        <div class="info-card-body">
                            <div class="mb-4">
                                <h6 class="section-subtitle">Activités prévues</h6>
                                <p class="text-justify">{{ $projet->description_activite }}</p>
                            </div>
                            <div class="mb-4">
                                <h6 class="section-subtitle">Ressources humaines</h6>
                                <p class="text-justify">{{ $projet->ressource_humaine }}</p>
                            </div>
                            <div class="mb-4">
                                <h6 class="section-subtitle">Résultats attendus</h6>
                                <p class="text-justify">{{ $projet->description_resultat }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Section Références -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-card">
                                <h5 class="info-card-title">
                                    <i class="bi bi-diagram-3 text-secondary me-2"></i>Références
                                </h5>
                                <div class="info-card-body">
                                    <div class="info-item">
                                        <span class="info-label">Offre liée :</span>
                                        <span class="info-value">{{ $projet->offre->titre ?? 'Non spécifiée' }}</span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Responsable :</span>
                                        <span class="info-value">
                                            {{ $projet->responsable->nom ?? '' }} {{ $projet->responsable->prenom ?? 'Non attribué' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-card">
                                <h5 class="info-card-title">
                                    <i class="bi bi-clock-history text-primary me-2"></i>Historique
                                </h5>
                                <div class="info-card-body">
                                    <div class="info-item">
                                        <span class="info-label">Créé le :</span>
                                        <span class="info-value">{{ $projet->created_at->format('d/m/Y à H:i') }}</span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Modifié le :</span>
                                        <span class="info-value">{{ $projet->updated_at->format('d/m/Y à H:i') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pied de carte -->
                <div class="card-footer bg-light d-flex justify-content-between align-items-center">
                    <small class="text-muted">
                        ID #{{ $projet->id }}
                    </small>
                    <form action="{{ route('projets.destroy', $projet) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" 
                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce projet ?')">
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
    .info-card {
        background-color: #f8fafc;
        border-radius: 0.75rem;
        padding: 1.5rem;
        height: 100%;
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }
    .info-card:hover {
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
    }
    .info-card-title {
        font-weight: 600;
        color: #1e293b;
        font-size: 1.1rem;
        margin-bottom: 1.25rem;
        display: flex;
        align-items: center;
    }
    .info-card-body {
        padding: 0.5rem;
    }
    .info-item {
        display: flex;
        margin-bottom: 0.75rem;
    }
    .info-label {
        font-weight: 500;
        color: #64748b;
        min-width: 140px;
    }
    .info-value {
        color: #1e293b;
        font-weight: 400;
    }
    .section-subtitle {
        font-size: 0.9rem;
        font-weight: 600;
        color: #475569;
        margin-bottom: 0.5rem;
    }
    .text-justify {
        text-align: justify;
    }
    .badge {
        font-size: 0.8em;
        padding: 0.35em 0.65em;
    }
</style>
@endsection