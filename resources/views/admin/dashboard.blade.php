@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 mb-0 text-gray-800"><i class="bi bi-speedometer2 me-2"></i>Tableau de bord administrateur</h2>
            <p class="mb-0 text-muted">Aperçu global des activités</p>
        </div>
        <div class="dropdown">
            <button class="btn btn-outline-primary dropdown-toggle" type="button" id="dashboardMenu" data-bs-toggle="dropdown">
                <i class="bi bi-calendar me-1"></i> 
                {{ now()->format('F Y') }}
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#">Mois en cours</a></li>
                <li><a class="dropdown-item" href="#">30 derniers jours</a></li>
                <li><a class="dropdown-item" href="#">Trimestre en cours</a></li>
            </ul>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-5">
        <!-- Projets soumis -->
       <!-- Projets soumis -->
<div class="col-xl-3 col-md-6">
    <div class="card stat-card shadow-sm border-start-primary">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-uppercase text-muted mb-2">Projets soumis</h6>
                    <h3 class="mb-0">{{ $totalProjets }}</h3>
                </div>
                <div class="icon-circle bg-primary-light text-primary">
                    <i class="bi bi-folder"></i>
                </div>
            </div>
            <p class="mt-3 mb-0 text-muted">
                <span class="{{ $evolutionProjets >= 0 ? 'text-success' : 'text-danger' }} me-2">
                    <i class="bi bi-arrow-{{ $evolutionProjets >= 0 ? 'up' : 'down' }}"></i> 
                    {{ abs($evolutionProjets) }}%
                </span>
                <span class="text-nowrap">vs mois dernier</span>
            </p>
        </div>
    </div>
</div>

        <!-- Projets validés -->
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card shadow-sm border-start-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase text-muted mb-2">Projets validés</h6>
                            <h3 class="mb-0 text-success">{{ $projetsValides }}</h3>
                        </div>
                        <div class="icon-circle bg-success-light text-success">
                            <i class="bi bi-check-circle"></i>
                        </div>
                    </div>
                    <p class="mt-3 mb-0 text-muted">
                        <span class="{{ $evolutionValides >= 0 ? 'text-success' : 'text-danger' }} me-2">
                            <i class="bi bi-arrow-{{ $evolutionValides >= 0 ? 'up' : 'down' }}"></i> 
                            {{ abs($evolutionValides) }}%
                        </span>
                        <span class="text-nowrap">vs mois dernier</span>
                    </p>
                </div>
            </div>
        </div>

        <!-- Projets rejetés -->
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card shadow-sm border-start-danger">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase text-muted mb-2">Projets rejetés</h6>
                            <h3 class="mb-0 text-danger">{{ $projetsRejetes }}</h3>
                        </div>
                        <div class="icon-circle bg-danger-light text-danger">
                            <i class="bi bi-x-circle"></i>
                        </div>
                    </div>
                    <p class="mt-3 mb-0 text-muted">
                        <span class="{{ $evolutionRejetes >= 0 ? 'text-success' : 'text-danger' }} me-2">
                            <i class="bi bi-arrow-{{ $evolutionRejetes >= 0 ? 'up' : 'down' }}"></i> 
                            {{ abs($evolutionRejetes) }}%
                        </span>
                        <span class="text-nowrap">vs mois dernier</span>
                    </p>
                </div>
            </div>
        </div>

        <!-- Candidats -->
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card shadow-sm border-start-info">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase text-muted mb-2">Candidats</h6>
                            <h3 class="mb-0">{{ $totalCandidats }}</h3>
                        </div>
                        <div class="icon-circle bg-info-light text-info">
                            <i class="bi bi-people"></i>
                        </div>
                    </div>
                    <p class="mt-3 mb-0 text-muted">
                        <span class="{{ $evolutionCandidats >= 0 ? 'text-success' : 'text-danger' }} me-2">
                            <i class="bi bi-arrow-{{ $evolutionCandidats >= 0 ? 'up' : 'down' }}"></i> 
                            {{ abs($evolutionCandidats) }}%
                        </span>
                        <span class="text-nowrap">vs mois dernier</span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Second Row Stats -->
    <div class="row g-4 mb-5">
        <!-- Offres publiées -->
       <!-- Offres publiées -->
<div class="col-xl-4 col-md-6">
    <div class="card stat-card shadow-sm border-start-warning">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-uppercase text-muted mb-2">Offres publiées</h6>
                    <h3 class="mb-0">{{ $totalOffres }}</h3>
                </div>
                <div class="icon-circle bg-warning-light text-warning">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
            </div>
            <div class="mt-3">
                <div class="progress" style="height: 6px;">
                    <div class="progress-bar bg-warning" style="width: {{ $pourcentageActives }}%"></div>
                </div>
                <small class="text-muted">{{ $offresActives }} actives, {{ $offresExpirees }} expirées</small>
            </div>
        </div>
    </div>
</div>

        <!-- Subventions totales -->
        <div class="col-xl-4 col-md-6">
            <div class="card stat-card shadow-sm border-start-dark">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase text-muted mb-2">Subventions totales</h6>
                            <h3 class="mb-0">{{ number_format($totalSubventions, 0, ',', ' ') }} FCFA</h3>
                        </div>
                        <div class="icon-circle bg-dark-light text-dark">
                            <i class="bi bi-cash-stack"></i>
                        </div>
                    </div>
                    <p class="mt-3 mb-0 text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        @if($totalProjets > 0)
                        Moyenne: {{ number_format($totalSubventions/$totalProjets, 0, ',', ' ') }} FCFA/projet
                        @else
                        Aucun projet
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <!-- Budgets globaux -->
        <div class="col-xl-4 col-md-6">
            <div class="card stat-card shadow-sm border-start-secondary">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase text-muted mb-2">Budgets globaux</h6>
                            <h3 class="mb-0">{{ number_format($totalBudgets, 0, ',', ' ') }} FCFA</h3>
                        </div>
                        <div class="icon-circle bg-secondary-light text-secondary">
                            <i class="bi bi-pie-chart"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        @if($totalBudgets > 0)
                        <span class="badge bg-light text-dark me-2">
                            <i class="bi bi-arrow-up-right text-success me-1"></i> Subvention: {{ round(($totalSubventions/$totalBudgets)*100) }}%
                        </span>
                        <span class="badge bg-light text-dark">
                            <i class="bi bi-arrow-down-right text-primary me-1"></i> Apport: {{ 100-round(($totalSubventions/$totalBudgets)*100) }}%
                        </span>
                        @else
                        <span class="text-muted">Aucun budget</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row g-4">
        <!-- Statuts des projets -->
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0"><i class="bi bi-bar-chart me-2"></i>Répartition par statut</h5>
                </div>
                <div class="card-body">
                    <canvas id="chartStatuts" height="300"></canvas>
                </div>
            </div>
        </div>

        <!-- Projets par offre -->
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0"><i class="bi bi-pie-chart me-2"></i>Projets par offre</h5>
                </div>
                <div class="card-body">
                    <canvas id="chartOffres" height="300"></canvas>
                </div>
            </div>
        </div>

        <!-- Activité mensuelle -->
        <div class="col-12 mt-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi bi-calendar-month me-2"></i>Activité mensuelle</h5>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="chartRange" data-bs-toggle="dropdown">
                                <i class="bi bi-filter me-1"></i> {{ now()->format('Y') }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                @for($i = now()->year; $i >= now()->year - 2; $i--)
                                <li><a class="dropdown-item" href="#">{{ $i }}</a></li>
                                @endfor
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="chartMois" height="300"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Chart colors
    const colors = {
        primary: '#4e73df',
        success: '#1cc88a',
        danger: '#e74a3b',
        warning: '#f6c23e',
        info: '#36b9cc',
        dark: '#5a5c69',
        secondary: '#858796'
    };

    // Statuts des projets (Bar Chart)
    new Chart(document.getElementById('chartStatuts'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($statuts->pluck('libelle')) !!},
            datasets: [{
                label: 'Nombre de projets',
                data: {!! json_encode($statuts->pluck('projets_count')) !!},
                backgroundColor: [
                    colors.secondary,
                    colors.success,
                    colors.danger
                ],
                borderColor: [
                    colors.dark,
                    colors.success,
                    colors.danger
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.raw + ' projets';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });

    // Projets par offre (Doughnut Chart)
    new Chart(document.getElementById('chartOffres'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($offres->pluck('titre')) !!},
            datasets: [{
                data: {!! json_encode($offres->pluck('projets_count')) !!},
                backgroundColor: [
                    colors.primary,
                    colors.warning,
                    colors.info,
                    colors.dark,
                    colors.secondary,
                    colors.success
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            cutout: '70%',
            plugins: {
                legend: {
                    position: 'right',
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.raw || 0;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = Math.round((value / total) * 100);
                            return `${label}: ${value} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });

    // Activité mensuelle (Line Chart)
    new Chart(document.getElementById('chartMois'), {
        type: 'line',
        data: {
            labels: {!! json_encode($projetsParMois->pluck('mois')) !!},
            datasets: [{
                label: 'Projets soumis',
                data: {!! json_encode($projetsParMois->pluck('total')) !!},
                backgroundColor: 'rgba(78, 115, 223, 0.05)',
                borderColor: colors.primary,
                borderWidth: 2,
                pointBackgroundColor: colors.primary,
                pointBorderColor: '#fff',
                pointRadius: 4,
                pointHoverRadius: 6,
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
});
</script>

<style>
    .stat-card {
        border-left: 4px solid;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1) !important;
    }
    
    .border-start-primary { border-left-color: #4e73df; }
    .border-start-success { border-left-color: #1cc88a; }
    .border-start-danger { border-left-color: #e74a3b; }
    .border-start-warning { border-left-color: #f6c23e; }
    .border-start-info { border-left-color: #36b9cc; }
    .border-start-dark { border-left-color: #5a5c69; }
    .border-start-secondary { border-left-color: #858796; }
    
    .icon-circle {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
    }
    
    .bg-primary-light { background-color: rgba(78, 115, 223, 0.1); }
    .bg-success-light { background-color: rgba(28, 200, 138, 0.1); }
    .bg-danger-light { background-color: rgba(231, 74, 59, 0.1); }
    .bg-warning-light { background-color: rgba(246, 194, 62, 0.1); }
    .bg-info-light { background-color: rgba(54, 185, 204, 0.1); }
    .bg-dark-light { background-color: rgba(90, 92, 105, 0.1); }
    .bg-secondary-light { background-color: rgba(133, 135, 150, 0.1); }
    
    .card-header {
        background-color: #f8f9fc;
    }
</style>
@endsection