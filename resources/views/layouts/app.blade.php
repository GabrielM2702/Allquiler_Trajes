<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Inkillay</title>
    
    @if(file_exists(public_path('images/logo.png')))
        <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    @else
        <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🎭</text></svg>">
    @endif
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-principal: #0F0F0F;
            --bg-panel: #1A1A1A;
            --bg-card: #242424;
            --gold: #D4A017;
            --gold-light: #F4C542;
            --text-light: #F5F5F5;
            --text-gray: #BDBDBD;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-principal);
            color: var(--text-light);
            overflow-x: hidden;
        }
        
        /* Select2 Dark Theme */
        .select2-container--bootstrap-5 .select2-selection {
            background-color: var(--bg-panel) !important;
            border-color: rgba(255, 255, 255, 0.1) !important;
            color: var(--text-light) !important;
        }
        
        .select2-container--bootstrap-5 .select2-dropdown {
            background-color: var(--bg-panel) !important;
            border-color: var(--gold) !important;
        }
        
        .select2-container--bootstrap-5 .select2-results__option {
            background-color: var(--bg-panel) !important;
            color: var(--text-light) !important;
        }
        
        .select2-container--bootstrap-5 .select2-results__option--highlighted {
            background-color: var(--gold) !important;
            color: var(--bg-principal) !important;
        }
        
        .select2-container--bootstrap-5 .select2-search__field {
            background-color: var(--bg-card) !important;
            border-color: rgba(255, 255, 255, 0.1) !important;
            color: var(--text-light) !important;
        }
        
        .select2-container--bootstrap-5 .select2-selection__rendered {
            color: var(--text-light) !important;
        }
        
        .select2-container--bootstrap-5 .select2-selection__placeholder {
            color: var(--text-gray) !important;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 280px;
            background: var(--bg-panel);
            border-right: 1px solid var(--gold);
            padding: 0;
            overflow-y: auto;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .sidebar-header {
            padding: 1.5rem;
            text-align: center;
            border-bottom: 1px solid rgba(212, 160, 23, 0.3);
        }

        .logo-container {
            width: 140px;
            height: 140px;
            margin: 0 auto 1rem;
            background: linear-gradient(135deg, var(--gold) 0%, var(--gold-light) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            animation: pulse 2s ease-in-out infinite;
            border: 3px solid var(--gold);
        }

        @keyframes pulse {
            0%, 100% { box-shadow: 0 0 20px rgba(212, 160, 23, 0.3); }
            50% { box-shadow: 0 0 30px rgba(212, 160, 23, 0.6); }
        }

        .logo-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .logo-emoji {
            font-size: 4rem;
        }

        .company-name {
            color: var(--gold);
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
        }

        .sidebar-nav {
            padding: 1rem 0;
        }

        .nav-item {
            margin: 0.25rem 0;
        }

        .nav-link {
            color: var(--text-gray);
            padding: 0.875rem 1.5rem;
            display: flex;
            align-items: center;
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }

        .nav-link:hover {
            background-color: rgba(212, 160, 23, 0.1);
            color: var(--gold-light);
            border-left-color: var(--gold);
        }

        .nav-link.active {
            background-color: rgba(212, 160, 23, 0.2);
            color: var(--gold);
            border-left-color: var(--gold);
            font-weight: 600;
        }

        .nav-link i {
            width: 24px;
            margin-right: 0.75rem;
            font-size: 1.1rem;
        }

        /* Main Content */
        .main-content {
            margin-left: 280px;
            min-height: 100vh;
            background-color: var(--bg-principal);
        }

        /* Top Bar */
        .top-bar {
            background: var(--bg-panel);
            border-bottom: 1px solid rgba(212, 160, 23, 0.3);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--gold) 0%, var(--gold-light) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--bg-principal);
            font-weight: 600;
        }

        /* Custom Styles */
        .bg-dark-panel {
            background-color: var(--bg-panel) !important;
        }

        .bg-dark-card {
            background-color: var(--bg-card) !important;
        }

        .text-gold {
            color: var(--gold) !important;
        }

        .text-gold-light {
            color: var(--gold-light) !important;
        }

        .text-light-gray {
            color: var(--text-gray) !important;
        }

        .border-gold {
            border-color: var(--gold) !important;
        }

        .border-dark {
            border-color: rgba(255, 255, 255, 0.1) !important;
        }

        .btn-gold {
            background: linear-gradient(135deg, var(--gold) 0%, var(--gold-light) 100%);
            color: var(--bg-principal);
            border: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-gold:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(212, 160, 23, 0.4);
            color: var(--bg-principal);
        }

        .btn-outline-gold {
            color: var(--gold);
            border: 2px solid var(--gold);
            background: transparent;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-outline-gold:hover {
            background: var(--gold);
            color: var(--bg-principal);
            transform: translateY(-2px);
        }

        .card {
            border-radius: 12px;
            overflow: hidden;
        }

        .card-header {
            background-color: var(--bg-panel);
            border-bottom: 1px solid rgba(212, 160, 23, 0.3);
            padding: 1rem 1.5rem;
        }

        .form-control:focus,
        .form-select:focus {
            background-color: var(--bg-panel);
            border-color: var(--gold);
            color: var(--text-light);
            box-shadow: 0 0 0 0.2rem rgba(212, 160, 23, 0.25);
        }

        .form-control,
        .form-select {
            background-color: var(--bg-panel);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: var(--text-light);
        }

        .form-control::placeholder {
            color: var(--text-gray);
        }

        .table-dark {
            background-color: var(--bg-card);
            color: var(--text-light);
        }

        .table-dark thead tr {
            border-bottom: 2px solid var(--gold);
        }

        .table-dark tbody tr {
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .table-dark tbody tr:hover {
            background-color: rgba(212, 160, 23, 0.05);
        }

        /* Alerts */
        .alert {
            border-radius: 8px;
            border-left: 4px solid;
        }

        .alert-success {
            background-color: rgba(46, 125, 50, 0.1);
            border-left-color: #2E7D32;
            color: #81C784;
        }

        .alert-warning {
            background-color: rgba(251, 140, 0, 0.1);
            border-left-color: #FB8C00;
            color: #FFB74D;
        }

        .alert-danger {
            background-color: rgba(211, 47, 47, 0.1);
            border-left-color: #D32F2F;
            color: #E57373;
        }

        .alert-info {
            background-color: rgba(2, 136, 209, 0.1);
            border-left-color: #0288D1;
            color: #4FC3F7;
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--bg-panel);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--gold);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--gold-light);
        }

        /* Badges */
        .badge {
            padding: 0.5em 0.75em;
            font-weight: 500;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .mobile-toggle {
                display: block !important;
            }
        }

        .mobile-toggle {
            display: none;
            color: var(--gold);
            font-size: 1.5rem;
            cursor: pointer;
        }

        /* Pagination */
        .pagination {
            --bs-pagination-bg: var(--bg-panel);
            --bs-pagination-border-color: rgba(255, 255, 255, 0.1);
            --bs-pagination-hover-bg: var(--gold);
            --bs-pagination-hover-border-color: var(--gold);
            --bs-pagination-focus-bg: var(--gold);
            --bs-pagination-active-bg: var(--gold);
            --bs-pagination-active-border-color: var(--gold);
            --bs-pagination-color: var(--text-light);
            --bs-pagination-hover-color: var(--bg-principal);
        }
    </style>

    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo-container">
                @if(file_exists(public_path('images/logo.png')))
                    <img src="{{ asset('images/logo.png') }}" alt="Inkillay Logo">
                @else
                    <span class="logo-emoji">🎭</span>
                @endif
            </div>
            <h2 class="company-name">Inkillay</h2>
            <p class="text-light-gray small mb-0">Alquiler de Vestimentas</p>
        </div>

        <nav class="sidebar-nav">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('alquileres.index') }}" class="nav-link {{ request()->routeIs('alquileres.*') ? 'active' : '' }}">
                        <i class="fas fa-calendar-check"></i>
                        <span>Alquileres</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('clientes.index') }}" class="nav-link {{ request()->routeIs('clientes.*') ? 'active' : '' }}">
                        <i class="fas fa-users"></i>
                        <span>Clientes</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('trajes.index') }}" class="nav-link {{ request()->routeIs('trajes.*') ? 'active' : '' }}">
                        <i class="fas fa-tshirt"></i>
                        <span>Trajes</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('categorias.index') }}" class="nav-link {{ request()->routeIs('categorias.*') ? 'active' : '' }}">
                        <i class="fas fa-tags"></i>
                        <span>Categorías</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('pagos.index') }}" class="nav-link {{ request()->routeIs('pagos.*') ? 'active' : '' }}">
                        <i class="fas fa-money-bill-wave"></i>
                        <span>Pagos</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('mantenimientos.index') }}" class="nav-link {{ request()->routeIs('mantenimientos.*') ? 'active' : '' }}">
                        <i class="fas fa-tools"></i>
                        <span>Mantenimientos</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('configuracion-empresa.index') }}" class="nav-link {{ request()->routeIs('configuracion-empresa.*') ? 'active' : '' }}">
                        <i class="fas fa-cog"></i>
                        <span>Configuración</span>
                    </a>
                </li>
                <li class="nav-item mt-4">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="nav-link w-100 text-start border-0 bg-transparent">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Cerrar Sesión</span>
                        </button>
                    </form>
                </li>
            </ul>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="top-bar">
            <div>
                <button class="mobile-toggle btn btn-link" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
            <div class="user-info">
                <div class="text-end d-none d-md-block">
                    <div class="text-light fw-semibold">{{ Auth::user()->name }}</div>
                    <div class="text-light-gray small">{{ Auth::user()->email }}</div>
                </div>
                <div class="user-avatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                </div>
            </div>
        </div>

        <!-- Page Content -->
        <div class="content-wrapper">
            @if(session('success'))
            <div class="container-fluid py-2">
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
            @endif

            @if(session('error'))
            <div class="container-fluid py-2">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
            @endif

            @if($errors->any())
            <div class="container-fluid py-2">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Por favor corrige los siguientes errores:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
            @endif

            @yield('content')
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery (requerido para Select2) -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
        }

        // Auto-hide alerts after 5 seconds
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
        
        // Inicializar Select2 en todos los selects con clase .select2
        $(document).ready(function() {
            $('.select2').select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: 'Buscar...',
                allowClear: true,
                language: {
                    noResults: function() {
                        return "No se encontraron resultados";
                    },
                    searching: function() {
                        return "Buscando...";
                    }
                }
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
