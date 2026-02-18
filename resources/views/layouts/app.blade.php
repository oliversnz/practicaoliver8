<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito:400,500,600,700" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <!-- Tema Global Verde-Beige -->
    <style>
        :root {
            --verde-oscuro:  #2d5a3d;
            --verde-medio:   #4a8c62;
            --verde-claro:   #7ab897;
            --verde-suave:   #e8f4ed;
            --beige-oscuro:  #c8b89a;
            --beige-medio:   #e8dcc8;
            --beige-claro:   #f5f0e4;
            --beige-blanco:  #fdfaf5;
            --texto-oscuro:  #2a3d2e;
            --texto-muted:   #6b7c6e;
        }

        /* ── Base ── */
        body {
            background-color: var(--beige-claro) !important;
            color: var(--texto-oscuro);
            font-family: 'Nunito', sans-serif;
            min-height: 100vh;
        }

        /* ── Navbar ── */
        .navbar {
            background: linear-gradient(135deg, var(--verde-oscuro) 0%, #3a7050 100%) !important;
            border-bottom: 3px solid var(--verde-claro);
            box-shadow: 0 2px 10px rgba(45, 90, 61, 0.3);
        }
        .navbar-brand {
            color: #fff !important;
            font-weight: 700;
            font-size: 1.2rem;
            letter-spacing: 0.5px;
        }
        .navbar-brand:hover { color: var(--verde-claro) !important; }
        .navbar .nav-link,
        .navbar .nav-link.dropdown-toggle {
            color: rgba(255,255,255,0.9) !important;
            font-weight: 500;
            transition: color 0.2s;
        }
        .navbar .nav-link:hover,
        .navbar .nav-link:focus {
            color: #fff !important;
        }
        .navbar-toggler {
            border-color: rgba(255,255,255,0.5);
        }
        .navbar-toggler-icon {
            filter: invert(1);
        }
        .navbar .dropdown-menu {
            background-color: var(--beige-blanco);
            border: 1px solid var(--beige-medio);
            border-radius: 0.6rem;
            box-shadow: 0 4px 15px rgba(45, 90, 61, 0.15);
            margin-top: 0.5rem;
        }
        .navbar .dropdown-item {
            color: var(--texto-oscuro);
            transition: background 0.2s, color 0.2s;
        }
        .navbar .dropdown-item:hover {
            background-color: var(--verde-suave);
            color: var(--verde-oscuro);
        }
        .navbar .dropdown-divider {
            border-color: var(--beige-medio);
        }

        /* ── Cards ── */
        .card {
            background-color: var(--beige-blanco) !important;
            border: 1px solid var(--beige-medio) !important;
            border-radius: 0.75rem !important;
            box-shadow: 0 2px 8px rgba(45, 90, 61, 0.08);
        }
        .card-header {
            background: linear-gradient(135deg, var(--verde-oscuro) 0%, #3a7050 100%) !important;
            color: #fff !important;
            border-bottom: none !important;
            border-radius: 0.75rem 0.75rem 0 0 !important;
            font-weight: 600;
            padding: 0.85rem 1.25rem;
        }
        .card-footer {
            background-color: rgba(232, 220, 200, 0.3) !important;
            border-top: 1px solid var(--beige-medio) !important;
            border-radius: 0 0 0.75rem 0.75rem !important;
        }

        /* ── Buttons ── */
        .btn-primary {
            background-color: var(--verde-medio) !important;
            border-color: var(--verde-medio) !important;
            color: #fff !important;
            font-weight: 600;
            transition: all 0.2s;
        }
        .btn-primary:hover, .btn-primary:focus {
            background-color: var(--verde-oscuro) !important;
            border-color: var(--verde-oscuro) !important;
            box-shadow: 0 4px 12px rgba(45, 90, 61, 0.35) !important;
        }
        .btn-outline-primary {
            border-color: var(--verde-medio) !important;
            color: var(--verde-medio) !important;
            font-weight: 600;
            transition: all 0.2s;
        }
        .btn-outline-primary:hover {
            background-color: var(--verde-medio) !important;
            border-color: var(--verde-medio) !important;
            color: #fff !important;
        }
        .btn-secondary {
            background-color: var(--beige-oscuro) !important;
            border-color: var(--beige-oscuro) !important;
            color: #fff !important;
        }
        .btn-secondary:hover {
            background-color: #b5a485 !important;
            border-color: #b5a485 !important;
        }
        .btn-danger {
            background-color: #c0392b !important;
            border-color: #c0392b !important;
        }
        .btn-danger:hover {
            background-color: #a93226 !important;
            border-color: #a93226 !important;
        }
        .btn-link {
            color: var(--verde-medio) !important;
        }
        .btn-link:hover {
            color: var(--verde-oscuro) !important;
        }

        /* ── Text colors ── */
        .text-primary { color: var(--verde-medio) !important; }
        .text-muted   { color: var(--texto-muted) !important; }

        /* ── Form controls ── */
        .form-control, .form-select {
            background-color: var(--beige-blanco);
            border-color: var(--beige-medio);
            color: var(--texto-oscuro);
        }
        .form-control:focus, .form-select:focus {
            background-color: #fff;
            border-color: var(--verde-claro);
            box-shadow: 0 0 0 0.25rem rgba(74, 140, 98, 0.25);
            color: var(--texto-oscuro);
        }
        .form-control::placeholder { color: #a0937a; }
        .input-group-text {
            background-color: var(--beige-medio);
            border-color: var(--beige-medio);
            color: var(--verde-oscuro);
            font-weight: 600;
        }
        .form-label { color: var(--verde-oscuro); font-weight: 600; }
        .form-check-input:checked {
            background-color: var(--verde-medio);
            border-color: var(--verde-medio);
        }

        /* ── Alerts ── */
        .alert-success {
            background-color: var(--verde-suave) !important;
            border-color: var(--verde-claro) !important;
            color: var(--verde-oscuro) !important;
        }
        .alert-info {
            background-color: #e8f4ed !important;
            border-color: var(--verde-claro) !important;
            color: var(--verde-oscuro) !important;
        }
        .alert-danger {
            background-color: #fdf0ee !important;
            border-color: #e8a89f !important;
            color: #7b2d26 !important;
        }
        .alert-warning {
            background-color: #fdf6e3 !important;
            border-color: #f0d080 !important;
            color: #7a5c1e !important;
        }

        /* ── Pagination ── */
        .pagination .page-link {
            color: var(--verde-medio);
            background-color: var(--beige-blanco);
            border-color: var(--beige-medio);
            font-weight: 500;
            transition: all 0.2s;
        }
        .pagination .page-link:hover {
            color: var(--verde-oscuro);
            background-color: var(--verde-suave);
            border-color: var(--verde-claro);
        }
        .pagination .page-item.active .page-link {
            background-color: var(--verde-medio);
            border-color: var(--verde-medio);
            color: #fff;
            font-weight: 700;
        }
        .pagination .page-item.disabled .page-link {
            background-color: var(--beige-claro);
            border-color: var(--beige-medio);
            color: var(--beige-oscuro);
        }

        /* ── Table ── */
        .table {
            color: var(--texto-oscuro);
        }
        .table > thead {
            background-color: var(--verde-oscuro);
            color: #fff;
        }
        .table > thead th {
            background-color: var(--verde-oscuro) !important;
            color: #fff !important;
            border-color: #3a7050 !important;
            font-weight: 600;
        }
        .table-striped > tbody > tr:nth-of-type(odd) > * {
            background-color: rgba(168, 213, 181, 0.12);
        }
        .table-hover > tbody > tr:hover > * {
            background-color: rgba(122, 184, 151, 0.2);
        }
        .table > :not(caption) > * > * {
            border-color: var(--beige-medio);
        }

        /* ── Badges ── */
        .badge.bg-primary { background-color: var(--verde-medio) !important; }
        .badge.bg-secondary { background-color: var(--beige-oscuro) !important; }

        /* ── Links ── */
        a { color: var(--verde-medio); }
        a:hover { color: var(--verde-oscuro); }

        /* ── Dropdowns ── */
        .dropdown-menu {
            background-color: var(--beige-blanco);
            border-color: var(--beige-medio);
        }
        .dropdown-item { color: var(--texto-oscuro); }
        .dropdown-item:hover {
            background-color: var(--verde-suave);
            color: var(--verde-oscuro);
        }

        /* ── Invalid feedback ── */
        .was-validated .form-control:valid,
        .form-control.is-valid {
            border-color: var(--verde-claro);
        }

        /* ── Main area ── */
        main.py-4 {
            min-height: calc(100vh - 72px);
            padding-top: 2rem !important;
            padding-bottom: 2rem !important;
        }

        /* ── Scrollbar (webkit) ── */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: var(--beige-claro); }
        ::-webkit-scrollbar-thumb {
            background: var(--verde-claro);
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover { background: var(--verde-medio); }
    </style>

    <!-- Page-specific styles -->
    @stack('styles')
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md shadow-sm">
            <div class="container">
                <!-- Brand -->
                <a class="navbar-brand d-flex align-items-center gap-2" href="{{ url('/') }}">
                    <i class="bi bi-leaf-fill" style="font-size:1.3rem; color: var(--verde-claro);"></i>
                    {{ config('app.name', 'Laravel') }}
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent"
                    aria-controls="navbarSupportedContent"
                    aria-expanded="false"
                    aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left -->
                    <ul class="navbar-nav me-auto">
                    </ul>

                    <!-- Right -->
                    <ul class="navbar-nav ms-auto">
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">
                                        <i class="bi bi-box-arrow-in-right me-1"></i>{{ __('Login') }}
                                    </a>
                                </li>
                            @endif
                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">
                                        <i class="bi bi-person-plus me-1"></i>{{ __('Register') }}
                                    </a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle d-flex align-items-center gap-2"
                                    href="#" role="button" data-bs-toggle="dropdown"
                                    aria-haspopup="true" aria-expanded="false">
                                    <span class="d-flex align-items-center justify-content-center rounded-circle"
                                        style="width:32px;height:32px;background:var(--verde-claro);color:var(--verde-oscuro);font-weight:700;font-size:0.85rem;">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </span>
                                    {{ Auth::user()->name }}
                                </a>
                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('home') }}">
                                        <i class="bi bi-house me-2"></i>Dashboard
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="bi bi-box-arrow-left me-2"></i>{{ __('Logout') }}
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>
    </div>

    @stack('scripts')

    <script>
        $(document).ready(function() {
            @guest
                $(window).on('pageshow', function(event) {
                    if (event.originalEvent && event.originalEvent.persisted) {
                        window.location.replace('/');
                    }
                });
            @endguest

            @auth
                if (window.location.pathname.includes('login') || window.location.pathname.includes('register')) {
                    window.location.replace('/home');
                }
            @endauth
        });
    </script>
</body>
</html>
