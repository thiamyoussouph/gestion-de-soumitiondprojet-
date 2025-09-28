@extends('layouts.app')
@section('title', 'Détail du Responsable')
@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h2 class="h5 mb-0"><i class="bi bi-person-badge me-2"></i>Détails du responsable</h2>
                    <div class="btn-group">
                        <a href="{{ route('responsables.edit', $responsable) }}" class="btn btn-sm btn-light text-primary">
                            <i class="bi bi-pencil me-1"></i> Modifier
                        </a>
                        <a href="{{ route('responsables.index') }}" class="btn btn-sm btn-light text-primary ms-2">
                            <i class="bi bi-arrow-left me-1"></i> Retour
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="detail-item mb-4">
                                <h5 class="detail-label text-muted">Nom</h5>
                                <p class="detail-value">{{ $responsable->nom }}</p>
                            </div>
                            
                            <div class="detail-item mb-4">
                                <h5 class="detail-label text-muted">Prénom</h5>
                                <p class="detail-value">{{ $responsable->prenom }}</p>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="detail-item mb-4">
                                <h5 class="detail-label text-muted">Email</h5>
                                <p class="detail-value">
                                    <a href="mailto:{{ $responsable->email }}" class="text-decoration-none">
                                        {{ $responsable->email }}
                                    </a>
                                </p>
                            </div>
                            
                            <div class="detail-item mb-4">
                                <h5 class="detail-label text-muted">Téléphone</h5>
                                <p class="detail-value">
                                    @if($responsable->telephone)
                                        <a href="tel:{{ $responsable->telephone }}" class="text-decoration-none">
                                            {{ $responsable->telephone }}
                                        </a>
                                    @else
                                        <span class="text-muted">Non renseigné</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-6">
                            <div class="detail-item mb-4">
                                <h5 class="detail-label text-muted">Quartier</h5>
                                <p class="detail-value">
                                    {{ $responsable->quartier->nom ?? 'Non attribué' }}
                                </p>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="detail-item mb-4">
                                <h5 class="detail-label text-muted">Type de responsable</h5>
                                <p class="detail-value">
                                    {{ $responsable->type->libelle ?? 'Non spécifié' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-light d-flex justify-content-between">
                    <small class="text-muted">
                        Créé le {{ $responsable->created_at->format('d/m/Y') }}
                        @if($responsable->created_at != $responsable->updated_at)
                            <br>Modifié le {{ $responsable->updated_at->format('d/m/Y') }}
                        @endif
                    </small>
                    
                    <form action="{{ route('responsables.destroy', $responsable) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" 
                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce responsable ?')">
                            <i class="bi bi-trash me-1"></i> Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .detail-item {
        padding: 1rem;
        background-color: #f8f9fa;
        border-radius: 0.5rem;
        transition: all 0.3s ease;
    }
    .detail-item:hover {
        background-color: #e9ecef;
    }
    .detail-label {
        font-size: 0.8rem;
        margin-bottom: 0.3rem;
        text-transform: uppercase;
    }
    .detail-value {
        font-size: 1.1rem;
        margin-bottom: 0;
        font-weight: 500;
    }
    .card {
        border-radius: 1rem;
        overflow: hidden;
    }
</style>
@endsection