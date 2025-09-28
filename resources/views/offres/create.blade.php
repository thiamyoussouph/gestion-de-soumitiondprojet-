@extends('layouts.app')
@section('title', 'Créer une Offre')
@section('content')
<div class="container-fluid py-5 bg-light">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-gradient-primary text-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="h4 mb-0"><i class="bi bi-plus-circle me-2"></i>Créer une nouvelle offre</h2>
                        <a href="{{ route('offres.index') }}" class="btn btn-sm btn-light text-primary">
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

                    <form action="{{ route('offres.store') }}" method="POST" class="needs-validation" novalidate>
                        @csrf

                        <div class="mb-4">
                            <label for="titre" class="form-label fw-bold">Titre de l'offre</label>
                            <div class="input-group">
                                <span class="input-group-text bg-primary text-white">
                                    <i class="bi bi-card-heading"></i>
                                </span>
                                <input type="text" name="titre" id="titre" class="form-control form-control-lg" 
                                       value="{{ old('titre') }}" placeholder="Ex: Développeur Web Senior" required>
                            </div>
                            <div class="invalid-feedback">
                                Veuillez entrer un titre pour l'offre.
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="description" class="form-label fw-bold">Description détaillée</label>
                            <div class="input-group">
                                <span class="input-group-text bg-primary text-white align-items-start pt-2">
                                    <i class="bi bi-text-paragraph"></i>
                                </span>
                                <textarea name="description" id="description" class="form-control form-control-lg" 
                                          rows="6" placeholder="Décrivez en détail l'offre..." required>{{ old('description') }}</textarea>
                            </div>
                            <div class="form-text">Utilisez un langage clair et précis pour décrire l'offre.</div>
                            <div class="invalid-feedback">
                                La description est requise.
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="date_limite" class="form-label fw-bold">Date limite</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-primary text-white">
                                        <i class="bi bi-calendar-date"></i>
                                    </span>
                                    <input type="date" name="date_limite" id="date_limite" 
                                           class="form-control form-control-lg" value="{{ old('date_limite') }}" required>
                                </div>
                                <div class="invalid-feedback">
                                    Veuillez sélectionner une date limite.
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold">Statut</label>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="active" id="active" checked>
                                    <label class="form-check-label" for="active">Offre active</label>
                                </div>
                                <div class="form-text">Désactivez pour masquer l'offre.</div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <button type="reset" class="btn btn-outline-secondary btn-lg me-md-2">
                                <i class="bi bi-eraser me-1"></i> Réinitialiser
                            </button>
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-save me-1"></i> Publier l'offre
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, #3a7bd5 0%, #00d2ff 100%);
    }
    .form-control-lg, .btn-lg {
        border-radius: 0.5rem;
    }
    .input-group-text {
        border-radius: 0.5rem 0 0 0.5rem !important;
    }
    .card {
        border-radius: 1rem;
        overflow: hidden;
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