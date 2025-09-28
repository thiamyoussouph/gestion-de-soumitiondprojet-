<!-- Section 1: Informations de base -->
<div class="form-section">
    <h3 class="section-title">
        <i class="bi bi-info-circle"></i>
        <span>Informations de base</span>
    </h3>
    
    <div class="row g-3">
        <div class="col-md-6">
            <label for="nom_projet" class="form-label">Nom du projet</label>
            <input type="text" name="nom_projet" id="nom_projet" 
                   value="{{ old('nom_projet', $projet->nom_projet ?? '') }}" 
                   class="form-control" placeholder="Nom du projet" required>
            <div class="invalid-feedback">Veuillez saisir le nom du projet.</div>
        </div>
        
        <div class="col-md-6">
            <label for="objet_projet" class="form-label">Objet du projet</label>
            <input type="text" name="objet_projet" id="objet_projet" 
                   value="{{ old('objet_projet', $projet->objet_projet ?? '') }}" 
                   class="form-control" placeholder="Objet du projet" required>
        </div>
        
        <div class="col-md-4">
            <label for="duree_execution" class="form-label">Durée d'exécution</label>
            <input type="text" name="duree_execution" id="duree_execution" 
                   value="{{ old('duree_execution', $projet->duree_execution ?? '') }}" 
                   class="form-control" placeholder="6 mois" required>
        </div>
        
        <div class="col-md-4">
            <label for="debut_execution" class="form-label">Date de début</label>
            <input type="date" name="debut_execution" id="debut_execution" 
                   value="{{ old('debut_execution', $projet->debut_execution ?? '') }}" 
                   class="form-control" required>
        </div>
        
        <div class="col-md-4">
            <label for="fin_execution" class="form-label">Date de fin</label>
            <input type="date" name="fin_execution" id="fin_execution" 
                   value="{{ old('fin_execution', $projet->fin_execution ?? '') }}" 
                   class="form-control" required>
        </div>
        
        <div class="col-md-6">
            <label for="zone_execution" class="form-label">Zone d'exécution</label>
            <input type="text" name="zone_execution" id="zone_execution" 
                   value="{{ old('zone_execution', $projet->zone_execution ?? '') }}" 
                   class="form-control" placeholder="Région, ville..." required>
        </div>
        
        <div class="col-md-6">
            <label for="contact" class="form-label">Contact</label>
            <input type="text" name="contact" id="contact" 
                   value="{{ old('contact', $projet->contact ?? '') }}" 
                   class="form-control" placeholder="Email/Téléphone" required>
        </div>
        
        <div class="col-12">
            <label for="innovation" class="form-label">Innovation du projet</label>
            <input type="text" name="innovation" id="innovation" 
                   value="{{ old('innovation', $projet->innovation ?? '') }}" 
                   class="form-control" placeholder="En quoi ce projet est innovant ?" required>
        </div>
    </div>
</div>

<!-- Section 2: Description -->
<div class="form-section">
    <h3 class="section-title">
        <i class="bi bi-file-text"></i>
        <span>Description du projet</span>
    </h3>
    
    <div class="row g-3">
        <div class="col-12">
            <label for="resume" class="form-label">Résumé du projet</label>
            <textarea name="resume" id="resume" class="form-control" 
                      rows="3" placeholder="Résumé en 200 mots maximum" required>{{ old('resume', $projet->resume ?? '') }}</textarea>
        </div>
        
        <div class="col-12">
            <label for="description_generale" class="form-label">Description générale</label>
            <textarea name="description_generale" id="description_generale" class="form-control" 
                      rows="4" placeholder="Contexte, justification..." required>{{ old('description_generale', $projet->description_generale ?? '') }}</textarea>
        </div>
        
        <div class="col-12">
            <label for="description_objectif" class="form-label">Objectifs du projet</label>
            <textarea name="description_objectif" id="description_objectif" class="form-control" 
                      rows="3" placeholder="Objectifs principaux et secondaires" required>{{ old('description_objectif', $projet->description_objectif ?? '') }}</textarea>
        </div>
    </div>
</div>

<!-- Section 3: Financement -->
<div class="form-section">
    <h3 class="section-title">
        <i class="bi bi-cash-stack"></i>
        <span>Aspects financiers</span>
    </h3>
    
    <div class="row g-3">
        <div class="col-md-4">
            <label for="subvention_sollicitee" class="form-label">Subvention sollicitée</label>
            <div class="input-group">
                <input type="number" name="subvention_sollicitee" id="subvention_sollicitee" 
                       value="{{ old('subvention_sollicitee', $projet->subvention_sollicitee ?? '') }}" 
                       class="form-control" required>
                <span class="input-group-text">FCFA</span>
            </div>
        </div>
        
        <div class="col-md-4">
            <label for="apport_personnel" class="form-label">Apport personnel</label>
            <div class="input-group">
                <input type="number" name="apport_personnel" id="apport_personnel" 
                       value="{{ old('apport_personnel', $projet->apport_personnel ?? '') }}" 
                       class="form-control" required>
                <span class="input-group-text">FCFA</span>
            </div>
        </div>
        
        <div class="col-md-4">
            <label for="total_budget" class="form-label">Budget total</label>
            <div class="input-group">
                <input type="number" name="total_budget" id="total_budget" 
                       value="{{ old('total_budget', $projet->total_budget ?? '') }}" 
                       class="form-control" required>
                <span class="input-group-text">FCFA</span>
            </div>
        </div>
    </div>
</div>

<!-- Section 4: Planification -->
<div class="form-section">
    <h3 class="section-title">
        <i class="bi bi-calendar-check"></i>
        <span>Planification</span>
    </h3>
    
    <div class="row g-3">
        <div class="col-12">
            <label for="description_activite" class="form-label">Activités prévues</label>
            <textarea name="description_activite" id="description_activite" class="form-control" 
                      rows="4" placeholder="Détail des activités à mener" required>{{ old('description_activite', $projet->description_activite ?? '') }}</textarea>
        </div>
        
        <div class="col-12">
            <label for="ressource_humaine" class="form-label">Ressources humaines</label>
            <textarea name="ressource_humaine" id="ressource_humaine" class="form-control" 
                      rows="3" placeholder="Équipe projet et compétences" required>{{ old('ressource_humaine', $projet->ressource_humaine ?? '') }}</textarea>
        </div>
        
        <div class="col-12">
            <label for="description_resultat" class="form-label">Résultats attendus</label>
            <textarea name="description_resultat" id="description_resultat" class="form-control" 
                      rows="3" placeholder="Impacts et résultats escomptés" required>{{ old('description_resultat', $projet->description_resultat ?? '') }}</textarea>
        </div>
    </div>
</div>

<!-- Section 5: Références -->
<div class="form-section">
    <h3 class="section-title">
        <i class="bi bi-link-45deg"></i>
        <span>Références</span>
    </h3>
    
    <div class="row g-3">
        <div class="col-md-6">
            <label for="offre_id" class="form-label">Offre liée</label>
            <select name="offre_id" id="offre_id" class="form-select" required>
                <option value="">-- Sélectionnez une offre --</option>
                @foreach($offres as $offre)
                    <option value="{{ $offre->id }}" {{ old('offre_id', $projet->offre_id ?? '') == $offre->id ? 'selected' : '' }}>
                        {{ $offre->titre }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <div class="col-md-6">
            <label for="responsable_id" class="form-label">Responsable</label>
            <select name="responsable_id" id="responsable_id" class="form-select" required>
                <option value="">-- Sélectionnez un responsable --</option>
                @foreach($responsables as $r)
                    <option value="{{ $r->id }}" {{ old('responsable_id', $projet->responsable_id ?? '') == $r->id ? 'selected' : '' }}>
                        {{ $r->nom }} {{ $r->prenom }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
</div>