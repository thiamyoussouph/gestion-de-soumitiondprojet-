@extends('layouts.app')

@section('title', 'Tous les projets')

@section('content')
<style>
     <style>
        .table-hover tbody tr:hover {
            background-color: rgba(0, 123, 255, 0.05);
        }
        .badge {
            min-width: 70px;
        }
        .card-header {
            padding: 1rem 1.5rem;
        }
    </style>
</style>
    <div class="container-fluid">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">Projets soumis</h3>
                    <div class="d-flex">
                        <input type="text" id="searchInput" class="form-control form-control-sm me-2" placeholder="Rechercher...">
                        <a href="#" class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#filterModal">
                            <i class="fas fa-filter"></i> Filtres
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-nowrap">Nom du projet</th>
                                <th class="text-nowrap">Candidat</th>
                                <th class="text-nowrap">Offre</th>
                                <th class="text-nowrap text-end">Montant demandé</th>
                                <th class="text-nowrap">Date de début</th>
                                <th class="text-nowrap">Zone</th>
                                <th class="text-nowrap">Statut</th>
                                <th class="text-nowrap text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($projets as $projet)
                                <tr class="align-middle">
                                    <td class="fw-semibold">{{ Str::limit($projet->nom_projet, 30) }}</td>
                                    <td>{{ $projet->user->name }}</td>
                                    <td>{{ Str::limit($projet->offre->titre ?? '-', 20) }}</td>
                                    <td class="text-end">{{ number_format($projet->subvention_sollicitee, 0, ',', ' ') }} FCFA</td>
                                    <td>{{ \Carbon\Carbon::parse($projet->debut_execution)->isoFormat('LL') }}</td>
                                    <td>{{ $projet->zone_execution }}</td>
                                    <td>
                                        @php
                                            $couleur = match($projet->statut->libelle ?? '') {
                                                'Soumis' => 'info',
                                                'Validé' => 'success',
                                                'Rejeté' => 'danger',
                                                'En revue' => 'warning',
                                                default => 'secondary',
                                            };
                                        @endphp
                                        <span class="badge rounded-pill bg-{{ $couleur }}">
                                            {{ $projet->statut->libelle ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('admin.projets.show', $projet) }}" 
                                               class="btn btn-outline-primary" 
                                               title="Voir les détails"
                                               data-bs-toggle="tooltip">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="#" 
                                               class="btn btn-outline-secondary" 
                                               title="Modifier"
                                               data-bs-toggle="tooltip">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-outline-danger" 
                                                    title="Supprimer"
                                                    data-bs-toggle="tooltip">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">
                                        <i class="fas fa-inbox fa-2x mb-2"></i>
                                        <p>Aucun projet soumis pour le moment</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($projets->hasPages())
                <div class="card-footer bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted">
                            Affichage de {{ $projets->firstItem() }} à {{ $projets->lastItem() }} sur {{ $projets->total() }} projets
                        </div>
                        {{ $projets->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Modal Filtres -->
    <div class="modal fade" id="filterModal" tabindex="-1" aria-labelledby="filterModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="filterModalLabel">Filtrer les projets</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="filterForm">
                        <div class="mb-3">
                            <label class="form-label">Statut</label>
                            <select class="form-select" name="statut">
                                <option value="">Tous les statuts</option>
                                <option value="Soumis">Soumis</option>
                                <option value="Validé">Validé</option>
                                <option value="Rejeté">Rejeté</option>
                                <option value="En revue">En revue</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Zone d'exécution</label>
                            <input type="text" class="form-control" name="zone" placeholder="Entrez une zone">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Période</label>
                            <div class="input-group">
                                <input type="date" class="form-control" name="date_debut" placeholder="Date de début">
                                <span class="input-group-text">à</span>
                                <input type="date" class="form-control" name="date_fin" placeholder="Date de fin">
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-primary">Appliquer les filtres</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Activation des tooltips Bootstrap
        document.addEventListener('DOMContentLoaded', function() {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            // Fonctionnalité de recherche
            document.getElementById('searchInput').addEventListener('keyup', function() {
                const input = this.value.toLowerCase();
                const rows = document.querySelectorAll('tbody tr');
                
                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(input) ? '' : 'none';
                });
            });
        });
    </script>
@endpush
