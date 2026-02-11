<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AM.BANK - Gestion Bancaire')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 250px;
            --sidebar-bg: #2c3e50;
            --sidebar-active: #3498db;
            --sidebar-hover: #34495e;
        }

        body {
            display: flex;
            min-height: 100vh;
            background-color: #f8f9fa;
        }

        /* Sidebar Styles */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            transition: all 0.3s;
            z-index: 1000;
            display: flex;
            flex-direction: column;
        }

        .sidebar-header {
            padding: 1.5rem 1rem;
            border-bottom: 1px solid #34495e;
            text-align: center;
        }

        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
            color: white !important;
        }

        .bank-slogan {
            color: #bdc3c7;
            font-size: 0.8rem;
            margin-top: 0.5rem;
            font-style: italic;
        }

        .sidebar-nav {
            padding: 1rem 0;
            flex: 1;
        }

        .nav-item {
            margin-bottom: 0.2rem;
        }

        .nav-link {
            color: #bdc3c7;
            padding: 0.8rem 1.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }

        .nav-link:hover {
            color: white;
            background: var(--sidebar-hover);
            border-left-color: var(--sidebar-active);
            transform: translateX(5px);
        }

        .nav-link.active {
            color: white;
            background: var(--sidebar-hover);
            border-left-color: var(--sidebar-active);
        }

        .nav-link i {
            width: 20px;
            margin-right: 10px;
            text-align: center;
        }

        /* User Section in Sidebar - EN BAS */
        .user-section {
            padding: 1rem;
            border-top: 1px solid #34495e;
            background: rgba(0, 0, 0, 0.2);
            margin-top: auto;
        }

        .admin-info {
            margin-bottom: 1rem;
        }

        .admin-name {
            color: #ecf0f1;
            font-weight: 500;
            font-size: 0.9rem;
            margin-bottom: 0.3rem;
        }

        .admin-email {
            color: #bdc3c7;
            font-size: 0.75rem;
        }

        .logout-btn {
            width: 100%;
            background: transparent;
            border: 1px solid #34495e;
            color: #bdc3c7;
            transition: all 0.3s ease;
            font-size: 0.8rem;
            padding: 0.5rem;
        }

        .logout-btn:hover {
            background: #e74c3c;
            border-color: #e74c3c;
            color: white;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .content-header {
            background: white;
            padding: 1rem 0;
            border-bottom: 1px solid #dee2e6;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .page-title {
            color: #2c3e50;
            font-weight: 600;
            margin: 0;
        }

        .content-body {
            flex: 1;
            padding: 2rem 0;
        }

        /* Footer Modifié - SUPPRIMER LE NOM AM.BANK */
        .footer {
            background: #2c3e50;
            color: white;
            margin-top: auto;
            padding: 1.5rem 0;
        }

        .footer-content {
            text-align: center;
        }

        .footer-contact {
            margin-bottom: 1rem;
        }

        .footer-contact p {
            margin: 0;
            font-size: 0.9rem;
            color: #bdc3c7;
        }

        .footer-copyright {
            border-top: 1px solid #34495e;
            padding-top: 1rem;
            font-size: 0.8rem;
            color: #95a5a6;
        }

        /* Supprimer le nom AM.BANK du footer */
        .footer-copyright strong {
            display: none; /* Cache le nom AM.BANK dans le footer */
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
                overflow: visible;
            }

            .sidebar .navbar-brand span,
            .sidebar .bank-slogan,
            .sidebar .nav-link span,
            .sidebar .admin-name span,
            .sidebar .admin-email,
            .sidebar .logout-btn span {
                display: none;
            }

            .sidebar .nav-link {
                text-align: center;
                padding: 1rem 0.5rem;
            }

            .sidebar .nav-link i {
                margin-right: 0;
                font-size: 1.2rem;
            }

            .main-content {
                margin-left: 70px;
            }

            .sidebar:hover {
                width: var(--sidebar-width);
            }

            .sidebar:hover .navbar-brand span,
            .sidebar:hover .bank-slogan,
            .sidebar:hover .nav-link span,
            .sidebar:hover .admin-name span,
            .sidebar:hover .admin-email,
            .sidebar:hover .logout-btn span {
                display: inline;
            }

            .sidebar:hover .nav-link {
                text-align: left;
                padding: 0.8rem 1.5rem;
            }

            .sidebar:hover .nav-link i {
                margin-right: 10px;
            }

            .sidebar:hover .logout-btn span {
                display: inline;
            }
        }

        /* Alert Styles */
        .alert {
            border: none;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <!-- Sidebar Navigation -->
    <nav class="sidebar">
        <div class="sidebar-header">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <i class="fas fa-university"></i> 
                <span>AM.BANK</span>
            </a>
            <!-- La phrase "Votre partenaire bancaire de confiance" est maintenant ici -->
            <div class="bank-slogan">Votre partenaire bancaire de confiance</div>
        </div>

        <div class="sidebar-nav">
            <ul class="navbar-nav flex-column w-100">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" 
                       href="{{ route('dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Tableau de Bord</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('clients.*') ? 'active' : '' }}" 
                       href="{{ route('clients.index') }}">
                        <i class="fas fa-users"></i>
                        <span>Clients</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('comptes.*') ? 'active' : '' }}" 
                       href="{{ route('comptes.index') }}">
                        <i class="fas fa-wallet"></i>
                        <span>Comptes</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('virements.*') ? 'active' : '' }}" 
                       href="{{ route('virements.index') }}">
                        <i class="fas fa-exchange-alt"></i>
                        <span>Virements</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('xml.*') ? 'active' : '' }}"
                    href="{{ route('xml.index') }}">
                        <i class="fas fa-file-code"></i>
                        <span>XML Bancaire</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- User Section - MAINTENANT EN BAS -->
        @auth('admin')
        <div class="user-section">
            <div class="admin-info">
                <div class="admin-name">
                    <i class="fas fa-user-circle me-1"></i>
                    <span>{{ Auth::guard('admin')->user()->name }}</span>
                </div>
                <div class="admin-email">
                    {{ Auth::guard('admin')->user()->email }}
                </div>
            </div>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-sm logout-btn">
                    <i class="fas fa-sign-out-alt me-1"></i>
                    <span>Déconnexion</span>
                </button>
            </form>
        </div>
        @endauth
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Content Header -->
        <div class="content-header">
            <div class="container">
                @if(!request()->routeIs('clients.*') && !request()->routeIs('comptes.*') && !request()->routeIs('virements.*'))
                <h1 class="page-title">@yield('page-title', 'Tableau de Bord')</h1>
                @endif
            </div>
        </div>

        <!-- Alerts -->
        <div class="container mt-3">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>

        <!-- Main Content Body -->
        <div class="content-body">
            <div class="container">
                @yield('content')
            </div>
        </div>

        <!-- Footer Modifié - SANS LE NOM AM.BANK -->
        <footer class="footer">
            <div class="container">
                <div class="footer-content">
                    <div class="footer-contact">
                        <p>
                            <i class="fas fa-phone me-2"></i>+212 512-345678
                            <span class="mx-3">|</span>
                            <i class="fas fa-envelope me-2"></i>contact@ambank.ma
                        </p>
                    </div>
                    <div class="footer-copyright">
                        <p class="mb-0">
                            &copy; {{ date('Y') }} Tous droits réservés. 
                            <span class="text-muted">Système de Gestion Bancaire</span>
                        </p>
                    </div>
                </div>
            </div>
        </footer>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-fermeture des alertes après 5 secondes
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                var alerts = document.querySelectorAll('.alert');
                alerts.forEach(function(alert) {
                    var bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                });
            }, 5000);
        });

        // Active le lien courant dans la sidebar
        document.addEventListener('DOMContentLoaded', function() {
            const currentPath = window.location.pathname;
            const navLinks = document.querySelectorAll('.sidebar .nav-link');
            
            navLinks.forEach(link => {
                if (link.getAttribute('href') === currentPath) {
                    link.classList.add('active');
                }
                
                link.addEventListener('click', function() {
                    navLinks.forEach(l => l.classList.remove('active'));
                    this.classList.add('active');
                });
            });
        });

        // Animation pour les liens de navigation
        document.addEventListener('DOMContentLoaded', function() {
            const navLinks = document.querySelectorAll('.nav-link');
            navLinks.forEach(link => {
                link.addEventListener('mouseenter', function() {
                    if (!this.classList.contains('active')) {
                        this.style.transform = 'translateX(5px)';
                    }
                });
                link.addEventListener('mouseleave', function() {
                    if (!this.classList.contains('active')) {
                        this.style.transform = 'translateX(0)';
                    }
                });
            });
        });
    </script>
</body>
</html>