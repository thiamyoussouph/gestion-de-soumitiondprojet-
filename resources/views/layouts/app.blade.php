<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soumission Projets - Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        :root {
            --primary: #4e73df;
            --primary-dark: #2e59d9;
            --secondary: #f8f9fc;
            --dark: #5a5c69;
            --light: #f8f9fa;
            --sidebar-width: 250px;
            --navbar-height: 60px;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--light);
            overflow-x: hidden;
        }
        
        /* Navbar responsive */
        .navbar {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            padding: 0.5rem 1rem;
            height: var(--navbar-height);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
        }
        
        .navbar-brand {
            font-weight: 600;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            white-space: nowrap;
        }
        
        .navbar-brand i {
            margin-right: 8px;
            font-size: 1.2rem;
        }
        
        /* Sidebar responsive */
        .sidebar {
            width: var(--sidebar-width);
            background: white;
            position: fixed;
            top: var(--navbar-height);
            left: 0;
            bottom: 0;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
            transition: transform 0.3s ease;
            z-index: 1020;
            overflow-y: auto;
        }
        
        .sidebar-header {
            padding: 1rem 1rem 0.5rem;
            border-bottom: 1px solid #e3e6f0;
            position: sticky;
            top: 0;
            background: white;
            z-index: 10;
        }
        
        .sidebar-header h3 {
            font-weight: 700;
            color: var(--dark);
            font-size: 1.2rem;
            margin: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .sidebar .nav {
            padding: 0.5rem 0;
        }
        
        .sidebar .nav-link {
            color: var(--dark);
            padding: 0.7rem 1.2rem;
            margin: 0.1rem 0.8rem;
            border-radius: 0.3rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            transition: all 0.2s;
            white-space: nowrap;
        }
        
        .sidebar .nav-link i {
            margin-right: 10px;
            font-size: 1rem;
            min-width: 20px;
            text-align: center;
        }
        
        .sidebar .nav-link:hover {
            background-color: var(--secondary);
            color: var(--primary);
        }
        
        .sidebar .nav-link.active {
            background-color: var(--primary);
            color: white;
        }
        
        /* Contenu principal responsive */
        .main-content {
            margin-top: var(--navbar-height);
            margin-left: var(--sidebar-width);
            padding: 1.5rem;
            min-height: calc(100vh - var(--navbar-height));
            transition: margin-left 0.3s ease;
        }
        
        /* Header du dashboard */
        .dashboard-header {
            background: white;
            border-radius: 0.5rem;
            padding: 1.2rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 0.1rem 0.5rem 0 rgba(58, 59, 69, 0.1);
        }
        
        .dashboard-header h1 {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.5rem;
            font-size: 1.8rem;
        }
        
        .dashboard-header .lead {
            color: #858796;
            margin-bottom: 0;
            font-size: 1rem;
        }
        
        /* User profile responsive */
        .user-profile {
            display: flex;
            align-items: center;
        }
        
        .user-profile img {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            margin-right: 8px;
            object-fit: cover;
        }
        
        .user-profile .user-name {
            font-weight: 500;
            color: white;
            margin-right: 10px;
            font-size: 0.9rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 120px;
        }
        
        /* Cartes responsive */
        .card {
            border: none;
            border-radius: 0.5rem;
            box-shadow: 0 0.1rem 0.5rem 0 rgba(58, 59, 69, 0.1);
            margin-bottom: 1.5rem;
        }
        
        .card-header {
            background-color: white;
            border-bottom: 1px solid #e3e6f0;
            font-weight: 600;
            padding: 1rem 1.2rem;
            border-radius: 0.5rem 0.5rem 0 0 !important;
        }
        
        /* Gestion responsive */
        @media (max-width: 1199.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .navbar-brand span {
                display: none;
            }
            
            .navbar-brand i {
                margin-right: 0;
                font-size: 1.4rem;
            }
        }
        
        @media (max-width: 767.98px) {
            .main-content {
                padding: 1rem;
            }
            
            .dashboard-header {
                padding: 1rem;
            }
            
            .dashboard-header h1 {
                font-size: 1.5rem;
            }
            
            .user-profile .user-name {
                display: none;
            }
        }
        
        @media (max-width: 575.98px) {
            :root {
                --sidebar-width: 220px;
            }
            
            .sidebar .nav-link {
                padding: 0.6rem 1rem;
                font-size: 0.9rem;
            }
            
            .card-header {
                padding: 0.8rem 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar responsive -->
     <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <button class="navbar-toggler me-2" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <a class="navbar-brand" href="#">
                <i class="bi bi-kanban"></i>
                <span>Soumission Projets</span>
            </a>
            
            <div class="ms-auto d-flex align-items-center">
                <div class="user-profile">
                    <div class="user-name">{{ Auth::user()->name }}</div>
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=random" alt="Profile">
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="dropdownUser">
                            <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i> Profil</a></li>
                            <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i> Paramètres</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="bi bi-box-arrow-right me-2"></i> Déconnexion
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Sidebar responsive -->
   <div class="sidebar collapse d-lg-block bg-light" id="sidebarCollapse">
    <div class="sidebar-header p-3">
        <h4>Soumission Projets</h4>
    </div>

    <ul class="nav flex-column px-3">

        {{-- ADMIN --}}
        @if(Auth::user()->role === 'admin')
            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active fw-bold' : '' }}">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard Admin
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('offres.index') }}" class="nav-link {{ request()->routeIs('offres.*') ? 'active fw-bold' : '' }}">
                    <i class="bi bi-briefcase me-2"></i> Offres
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.projets.index') }}" class="nav-link {{ request()->routeIs('admin.projets.*') ? 'active fw-bold' : '' }}">
                    <i class="bi bi-folder me-2"></i> Tous les Projets
                </a>
            </li>
            <li class="nav-item">
            <a href="{{ route('responsables.index') }}" class="nav-link {{ request()->routeIs('responsables.*') ? 'active fw-bold' : '' }}">
        <i class="bi bi-person-lines-fill me-2"></i> Responsables
    </a>
    </li>
    <li class="nav-item">
    <a href="{{ route('admin.parametrage') }}" class="nav-link {{ request()->routeIs('admin.parametrage') ? 'active fw-bold' : '' }}">
        <i class="bi bi-gear me-2"></i> Paramétrage
    </a>
</li>

        @endif

        {{-- CANDIDAT --}}
        @if(Auth::user()->role === 'candidat')
            <li class="nav-item">
                <a href="{{ route('candidat.dashboard') }}" class="nav-link {{ request()->routeIs('candidat.dashboard') ? 'active fw-bold' : '' }}">
                    <i class="bi bi-house-door me-2"></i> Dashboard
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('projets.index') }}" class="nav-link {{ request()->routeIs('projets.index') ? 'active fw-bold' : '' }}">
                    <i class="bi bi-collection me-2"></i> Mes projets
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('projets.create') }}" class="nav-link {{ request()->routeIs('projets.create') ? 'active fw-bold' : '' }}">
                    <i class="bi bi-plus-square me-2"></i> Soumettre un projet
                </a>
            </li>
        @endif

    </ul>
</div>



    <!-- Contenu principal responsive -->
    <main class="main-content">
     @yield('content')

       

     
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Gestion du sidebar responsive
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.querySelector('.sidebar');
            const navbarToggler = document.querySelector('.navbar-toggler');
            
            // Toggle sidebar
            navbarToggler.addEventListener('click', function() {
                sidebar.classList.toggle('show');
                document.body.classList.toggle('sidebar-open');
            });
            
            // Fermer le sidebar quand on clique à l'extérieur
            document.addEventListener('click', function(event) {
                const isClickInsideSidebar = sidebar.contains(event.target);
                const isClickOnToggler = navbarToggler.contains(event.target);
                
                if (!isClickInsideSidebar && !isClickOnToggler && window.innerWidth < 992) {
                    sidebar.classList.remove('show');
                    document.body.classList.remove('sidebar-open');
                }
            });
            
            // Adapter le contenu quand le sidebar s'ouvre/ferme
            const observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    if (mutation.attributeName === 'class') {
                        const isSidebarVisible = sidebar.classList.contains('show');
                        document.body.style.overflow = isSidebarVisible && window.innerWidth < 992 ? 'hidden' : '';
                    }
                });
            });
            
            observer.observe(sidebar, {
                attributes: true
            });
            
            // Redimensionnement de la fenêtre
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 992) {
                    sidebar.classList.remove('show');
                    document.body.classList.remove('sidebar-open');
                    document.body.style.overflow = '';
                }
            });
        });
    </script>
</body>
</html>