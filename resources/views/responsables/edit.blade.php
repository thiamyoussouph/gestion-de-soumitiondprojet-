@extends('layouts.app')
@section('title', 'Modifier un Responsable')
@section('content')
<div class="container-fluid py-5 bg-light">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-primary text-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="h4 mb-0"><i class="bi bi-person-gear me-2"></i>Modifier le responsable</h2>
                        <a href="{{ route('responsables.index') }}" class="btn btn-sm btn-light text-primary">
                            <i class="bi bi-arrow-left me-1"></i> Retour
                        </a>
                    </div>
                </div>

                <div class="card-body p-5">
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('responsables.update', $responsable) }}" method="POST" class="needs-validation" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="nom" class="form-label fw-bold">Nom</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-primary text-white">
                                        <i class="bi bi-person-vcard"></i>
                                    </span>
                                    <input type="text" name="nom" id="nom" class="form-control form-control-lg" 
                                           value="{{ old('nom', $responsable->nom) }}" required>
                                </div>
                                <div class="invalid-feedback">
                                    Veuillez entrer le nom du responsable.
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="prenom" class="form-label fw-bold">Prénom</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-primary text-white">
                                        <i class="bi bi-person"></i>
                                    </span>
                                    <input type="text" name="prenom" id="prenom" class="form-control form-control-lg" 
                                           value="{{ old('prenom', $responsable->prenom) }}" required>
                                </div>
                                <div class="invalid-feedback">
                                    Veuillez entrer le prénom du responsable.
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="email" class="form-label fw-bold">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-primary text-white">
                                        <i class="bi bi-envelope"></i>
                                    </span>
                                    <input type="email" name="email" id="email" class="form-control form-control-lg" 
                                           value="{{ old('email', $responsable->email) }}" required>
                                </div>
                                <div class="invalid-feedback">
                                    Veuillez entrer un email valide.
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="telephone" class="form-label fw-bold">Téléphone</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-primary text-white">
                                        <i class="bi bi-telephone"></i>
                                    </span>
                                    <input type="tel" name="telephone" id="telephone" class="form-control form-control-lg" 
                                           value="{{ old('telephone', $responsable->telephone) }}" required>
                                </div>
                                <div class="invalid-feedback">
                                    Veuillez entrer un numéro de téléphone.
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="quartier_id" class="form-label fw-bold">Quartier</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-primary text-white">
                                        <i class="bi bi-pin-map"></i>
                                    </span>
                                    <select name="quartier_id" id="quartier_id" class="form-select form-control-lg" required>
                                        <option value="">-- Sélectionner un quartier --</option>
                                        @foreach($quartiers as $quartier)
                                            <option value="{{ $quartier->id }}" {{ old('quartier_id', $responsable->quartier_id) == $quartier->id ? 'selected' : '' }}>
                                                {{ $quartier->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="invalid-feedback">
                                    Veuillez sélectionner un quartier.
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="type_id" class="form-label fw-bold">Type de Responsable</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-primary text-white">
                                        <i class="bi bi-tag"></i>
                                    </span>
                                    <select name="type_id" id="type_id" class="form-select form-control-lg" required>
                                        <option value="">-- Sélectionner un type --</option>
                                        @foreach($types as $type)
                                            <option value="{{ $type->id }}" {{ old('type_id', $responsable->type_id) == $type->id ? 'selected' : '' }}>
                                                {{ $type->libelle }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="invalid-feedback">
                                    Veuillez sélectionner un type de responsable.
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-between mt-4">
                            <button type="button" class="btn btn-danger btn-lg" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                <i class="bi bi-trash me-1"></i> Supprimer
                            </button>
                            <div>
                                <button type="reset" class="btn btn-outline-secondary btn-lg me-md-2">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i> Réinitialiser
                                </button>
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-check-circle me-1"></i> Enregistrer
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de suppression -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteModalLabel">Confirmer la suppression</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir supprimer définitivement ce responsable ? Cette action est irréversible.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <form action="{{ route('responsables.destroy', $responsable) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Confirmer la suppression</button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .form-control-lg, .btn-lg, .form-select {
        border-radius: 0.5rem;
    }
    .input-group-text {
        border-radius: 0.5rem 0 0 0.5rem !important;
    }
    .card {
        border-radius: 1rem;
        overflow: hidden;
    }
    .form-select {
        padding: 0.5rem 1rem;
    }
</style>

<script>
    // Validation côté client
    (function () {
        'use strict'
        const forms = document.querySelectorAll('.needs-validation')
        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }
                form.classList.add('was-validated')
            }, false)
        })
    })()
</script>
@endsection