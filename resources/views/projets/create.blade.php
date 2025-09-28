@extends('layouts.app')

@section('title', 'Soumettre un projet')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-lg border-0 rounded-lg overflow-hidden">
                <!-- En-tête -->
                <div class="card-header bg-primary text-white py-3">
                    <div class="d-flex align-items-center">
                        <a href="{{ url()->previous() }}" class="btn btn-sm btn-light rounded-circle me-2">
                            <i class="bi bi-arrow-left"></i>
                        </a>
                        <h2 class="h5 mb-0"><i class="bi bi-file-earmark-plus me-2"></i> Nouvelle soumission de projet</h2>
                    </div>
                </div>

                <!-- Corps du formulaire -->
                <div class="card-body p-4 p-md-5">
                    @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show mb-4">
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        <h5 class="alert-heading"><i class="bi bi-exclamation-triangle me-2"></i> Corrections requises</h5>
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form method="POST" action="{{ route('projets.store') }}" class="needs-validation" novalidate>
                        @csrf

                        <!-- Section 1: Informations de base -->
                        <div class="form-section mb-5">
                            <h3 class="section-title mb-4">
                                <span class="icon-circle bg-primary-light text-primary">
                                    <i class="bi bi-info-circle"></i>
                                </span>
                                Informations de base
                            </h3>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="nom_projet" name="nom_projet" 
                                               value="{{ old('nom_projet', $projet->nom_projet ?? '') }}" 
                                               placeholder="Nom du projet" required>
                                        <label for="nom_projet">Nom du projet</label>
                                        <div class="invalid-feedback">Veuillez saisir le nom du projet.</div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="objet_projet" name="objet_projet" 
                                               value="{{ old('objet_projet', $projet->objet_projet ?? '') }}" 
                                               placeholder="Objet du projet" required>
                                        <label for="objet_projet">Objet du projet</label>
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="duree_execution" name="duree_execution" 
                                               value="{{ old('duree_execution', $projet->duree_execution ?? '') }}" 
                                               placeholder="6 mois" required>
                                        <label for="duree_execution">Durée d'exécution</label>
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <input type="date" class="form-control" id="debut_execution" name="debut_execution" 
                                               value="{{ old('debut_execution', $projet->debut_execution ?? '') }}" required>
                                        <label for="debut_execution">Date de début</label>
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <input type="date" class="form-control" id="fin_execution" name="fin_execution" 
                                               value="{{ old('fin_execution', $projet->fin_execution ?? '') }}" required>
                                        <label for="fin_execution">Date de fin</label>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="zone_execution" name="zone_execution" 
                                               value="{{ old('zone_execution', $projet->zone_execution ?? '') }}" 
                                               placeholder="Région, ville..." required>
                                        <label for="zone_execution">Zone d'exécution</label>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="contact" name="contact" 
                                               value="{{ old('contact', $projet->contact ?? '') }}" 
                                               placeholder="Email/Téléphone" required>
                                        <label for="contact">Contact</label>
                                    </div>
                                </div>
                                
                                <div class="col-12">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="innovation" name="innovation" 
                                               value="{{ old('innovation', $projet->innovation ?? '') }}" 
                                               placeholder="En quoi ce projet est innovant ?" required>
                                        <label for="innovation">Innovation du projet</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Section 2: Description -->
                        <div class="form-section mb-5">
                            <h3 class="section-title mb-4">
                                <span class="icon-circle bg-info-light text-info">
                                    <i class="bi bi-file-text"></i>
                                </span>
                                Description du projet
                            </h3>
                            
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control" id="resume" name="resume" 
                                                  style="height: 120px" required>{{ old('resume', $projet->resume ?? '') }}</textarea>
                                        <label for="resume">Résumé du projet (200 mots max)</label>
                                    </div>
                                </div>
                                
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control" id="description_generale" name="description_generale" 
                                                  style="height: 150px" required>{{ old('description_generale', $projet->description_generale ?? '') }}</textarea>
                                        <label for="description_generale">Description générale</label>
                                    </div>
                                </div>
                                
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control" id="description_objectif" name="description_objectif" 
                                                  style="height: 120px" required>{{ old('description_objectif', $projet->description_objectif ?? '') }}</textarea>
                                        <label for="description_objectif">Objectifs du projet</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Section 3: Financement -->
                        <div class="form-section mb-5">
                            <h3 class="section-title mb-4">
                                <span class="icon-circle bg-success-light text-success">
                                    <i class="bi bi-cash-stack"></i>
                                </span>
                                Aspects financiers
                            </h3>
                            
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <div class="input-group">
                                            <input type="number" class="form-control" id="subvention_sollicitee" name="subvention_sollicitee" 
                                                   value="{{ old('subvention_sollicitee', $projet->subvention_sollicitee ?? '') }}" required>
                                            <span class="input-group-text bg-transparent">FCFA</span>
                                        </div>
                                        <label for="subvention_sollicitee">Subvention sollicitée</label>
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <div class="input-group">
                                            <input type="number" class="form-control" id="apport_personnel" name="apport_personnel" 
                                                   value="{{ old('apport_personnel', $projet->apport_personnel ?? '') }}" required>
                                            <span class="input-group-text bg-transparent">FCFA</span>
                                        </div>
                                        <label for="apport_personnel">Apport personnel</label>
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <div class="input-group">
                                            <input type="number" class="form-control" id="total_budget" name="total_budget" 
                                                   value="{{ old('total_budget', $projet->total_budget ?? '') }}" required>
                                            <span class="input-group-text bg-transparent">FCFA</span>
                                        </div>
                                        <label for="total_budget">Budget total</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Section 4: Planification -->
                        <div class="form-section mb-5">
                            <h3 class="section-title mb-4">
                                <span class="icon-circle bg-warning-light text-warning">
                                    <i class="bi bi-list-task"></i>
                                </span>
                                Planification
                            </h3>
                            
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control" id="description_activite" name="description_activite" 
                                                  style="height: 150px" required>{{ old('description_activite', $projet->description_activite ?? '') }}</textarea>
                                        <label for="description_activite">Activités prévues</label>
                                    </div>
                                </div>
                                
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control" id="ressource_humaine" name="ressource_humaine" 
                                                  style="height: 120px" required>{{ old('ressource_humaine', $projet->ressource_humaine ?? '') }}</textarea>
                                        <label for="ressource_humaine">Ressources humaines</label>
                                    </div>
                                </div>
                                
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control" id="description_resultat" name="description_resultat" 
                                                  style="height: 120px" required>{{ old('description_resultat', $projet->description_resultat ?? '') }}</textarea>
                                        <label for="description_resultat">Résultats attendus</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Section 5: Références -->
                        <div class="form-section mb-4">
                            <h3 class="section-title mb-4">
                                <span class="icon-circle bg-secondary-light text-secondary">
                                    <i class="bi bi-diagram-3"></i>
                                </span>
                                Références
                            </h3>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <select class="form-select" id="offre_id" name="offre_id" required>
                                            <option value="">-- Sélectionnez une offre --</option>
                                            @foreach($offres as $offre)
                                                <option value="{{ $offre->id }}" {{ old('offre_id', $projet->offre_id ?? '') == $offre->id ? 'selected' : '' }}>
                                                    {{ $offre->titre }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <label for="offre_id">Offre liée</label>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <select class="form-select" id="responsable_id" name="responsable_id" required>
                                            <option value="">-- Sélectionnez un responsable --</option>
                                            @foreach($responsables as $r)
                                                <option value="{{ $r->id }}" {{ old('responsable_id', $projet->responsable_id ?? '') == $r->id ? 'selected' : '' }}>
                                                    {{ $r->nom }} {{ $r->prenom }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <label for="responsable_id">Responsable</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between pt-4 border-top">
                            <button type="reset" class="btn btn-outline-secondary px-4">
                                <i class="bi bi-arrow-counterclockwise me-2"></i> Réinitialiser
                            </button>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-send-check me-2"></i> Soumettre le projet
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .form-section {
        padding: 1.5rem;
        background-color: #f8fafc;
        border-radius: 0.75rem;
        margin-bottom: 2rem;
        transition: all 0.3s ease;
        border: 1px solid #e2e8f0;
    }
    
    .form-section:hover {
        border-color: #cbd5e1;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
    }
    
    .section-title {
        font-weight: 600;
        color: #1e293b;
        font-size: 1.1rem;
        display: flex;
        align-items: center;
        margin-bottom: 1.5rem;
    }
    
    .icon-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-right: 12px;
    }
    
    .bg-primary-light {
        background-color: rgba(78, 115, 223, 0.1);
    }
    
    .bg-info-light {
        background-color: rgba(59, 130, 246, 0.1);
    }
    
    .bg-success-light {
        background-color: rgba(16, 185, 129, 0.1);
    }
    
    .bg-warning-light {
        background-color: rgba(245, 158, 11, 0.1);
    }
    
    .bg-secondary-light {
        background-color: rgba(100, 116, 139, 0.1);
    }
    
    .form-floating {
        margin-bottom: 1rem;
    }
    
    .form-floating label {
        color: #64748b;
        font-weight: 500;
    }
    
    .form-control, .form-select {
        border-radius: 0.5rem;
        padding: 0.75rem 1rem;
        border: 1px solid #e2e8f0;
        transition: all 0.3s;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #4e73df;
        box-shadow: 0 0 0 0.25rem rgba(78, 115, 223, 0.15);
    }
    
    .input-group-text {
        background-color: #f1f5f9;
        border-color: #e2e8f0;
    }
    
    .invalid-feedback {
        font-size: 0.85rem;
    }
    
    .btn {
        border-radius: 0.5rem;
        padding: 0.5rem 1.5rem;
        font-weight: 500;
        transition: all 0.2s;
    }
    
    .btn-primary {
        background-color: #4e73df;
        border-color: #4e73df;
    }
    
    .btn-primary:hover {
        background-color: #3b5fc5;
        border-color: #3b5fc5;
    }
</style>

<script>
// Validation Bootstrap
(function () {
    'use strict'
    var forms = document.querySelectorAll('.needs-validation')
    Array.prototype.slice.call(forms)
        .forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                    
                    // Scroll vers le premier champ invalide
                    const firstInvalid = form.querySelector('.is-invalid')
                    if (firstInvalid) {
                        firstInvalid.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                    }
                }
                form.classList.add('was-validated')
            }, false)
        })
})()
</script>
@endsection