@extends('layouts.app')

@section('title', 'Mon espace')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Bienvenue <span class="text-primary">{{ Auth::user()->name }}</span></h2>
        <div class="badge bg-primary bg-opacity-10 px-3 py-2 text-primary">
            <i class="fas fa-user me-2"></i>Espace Candidat
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row g-4 mb-5">
        <!-- Carte Projets soumis -->
        <div class="col-md-4">
            <div class="card border-start border-3 border-primary shadow-sm h-100 hover-scale">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Projets soumis</h6>
                            <h2 class="mb-0">{{ $totalProjets }}</h2>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded">
                            <i class="fas fa-folder-open text-primary fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Carte Projets validés -->
        <div class="col-md-4">
            <div class="card border-start border-3 border-success shadow-sm h-100 hover-scale">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Projets validés</h6>
                            <h2 class="mb-0 text-success">{{ $projetsValides }}</h2>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded">
                            <i class="fas fa-check-circle text-success fs-4"></i>
                        </div>
                    </div>
                    @if($totalProjets > 0)
                    <div class="mt-2">
                        <span class="badge bg-success bg-opacity-10 text-success">
                            {{ round(($projetsValides/$totalProjets)*100) }}% de réussite
                        </span>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Carte Projets rejetés -->
        <div class="col-md-4">
            <div class="card border-start border-3 border-danger shadow-sm h-100 hover-scale">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Projets rejetés</h6>
                            <h2 class="mb-0 text-danger">{{ $projetsRejetes }}</h2>
                        </div>
                        <div class="bg-danger bg-opacity-10 p-3 rounded">
                            <i class="fas fa-times-circle text-danger fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Carte Subventions -->
        <div class="col-md-6">
            <div class="card border-start border-3 border-warning shadow-sm h-100 hover-scale">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Subventions sollicitées</h6>
                            <h2 class="mb-0">{{ number_format($totalSubventions, 0, ',', ' ') }} <small class="fs-6 text-muted">FCFA</small></h2>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded">
                            <i class="fas fa-hand-holding-usd text-warning fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Carte Budgets -->
        <div class="col-md-6">
            <div class="card border-start border-3 border-info shadow-sm h-100 hover-scale">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Budgets globaux</h6>
                            <h2 class="mb-0">{{ number_format($totalBudgets, 0, ',', ' ') }} <small class="fs-6 text-muted">FCFA</small></h2>
                        </div>
                        <div class="bg-info bg-opacity-10 p-3 rounded">
                            <i class="fas fa-calculator text-info fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Graphiques et Activités -->
    <div class="row mt-4">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0"><i class="fas fa-chart-pie me-2 text-primary"></i>Statut des projets</h5>
                </div>
                <div class="card-body">
                    <canvas id="chartCandidatStatuts" height="250"></canvas>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0"><i class="fas fa-clock me-2 text-warning"></i>Derniers projets</h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($recentActivities as $activity)
                            <div class="list-group-item border-0 py-3">
                                <div class="d-flex align-items-center">
                                    <div class="bg-{{ $activity['color'] }}-soft rounded p-2 me-3">
                                        <i class="fas fa-{{ $activity['icon'] }} text-{{ $activity['color'] }}"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">{{ Str::limit($activity['title'], 30) }}</h6>
                                        <p class="small text-muted mb-0">{{ $activity['date'] }}</p>
                                        <span class="badge bg-{{ $activity['color'] }}-soft text-{{ $activity['color'] }} mt-1">
                                            {{ $activity['statut'] }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4">
                                <i class="fas fa-info-circle text-muted fs-4 mb-2"></i>
                                <p class="text-muted">Aucun projet soumis</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
    .hover-scale {
        transition: transform 0.2s ease;
    }
    .hover-scale:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Pie Chart
    const pieCtx = document.getElementById('chartCandidatStatuts').getContext('2d');
    new Chart(pieCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($statuts->pluck('libelle')) !!},
            datasets: [{
                data: {!! json_encode($statuts->pluck('projets_count')) !!},
                backgroundColor: [
                    '#4e73df', '#1cc88a', '#e74a3b', '#f6c23e', '#36b9cc'
                ],
                hoverBackgroundColor: [
                    '#2e59d9', '#17a673', '#be2617', '#dda20a', '#2c9faf'
                ],
                hoverBorderColor: "rgba(234, 236, 244, 1)",
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true,
                    }
                },
            },
            cutout: '70%',
        }
    });
});
</script>
@endsection