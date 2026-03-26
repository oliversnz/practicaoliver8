<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="verde">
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

    <!-- Restaurar tema guardado antes de que cargue el CSS (evita parpadeo) -->
    <script>
        (function () {
            var t = localStorage.getItem('app-theme') || 'verde';
            document.documentElement.setAttribute('data-theme', t);
        })();
    </script>

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <!-- Temas de color -->
    <style>
        /* ── TEMA VERDE (default) ── */
        :root,
        html[data-theme="verde"] {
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
            --color-grad:    #3a7050;
        }

        /* ── TEMA AZUL ── */
        html[data-theme="azul"] {
            --verde-oscuro:  #1a3a6c;
            --verde-medio:   #2563a8;
            --verde-claro:   #5b9fd4;
            --verde-suave:   #e8f1fa;
            --beige-oscuro:  #9ab4c8;
            --beige-medio:   #d4e4f0;
            --beige-claro:   #eef4fb;
            --beige-blanco:  #f8faff;
            --texto-oscuro:  #12263a;
            --texto-muted:   #5a7a95;
            --color-grad:    #1a4d8a;
        }

        /* ── TEMA ROSA PALO ── */
        html[data-theme="rosa"] {
            --verde-oscuro:  #7a2d4a;
            --verde-medio:   #b85580;
            --verde-claro:   #d98aaa;
            --verde-suave:   #faecf2;
            --beige-oscuro:  #d4a8bc;
            --beige-medio:   #f0d4e4;
            --beige-claro:   #fdf0f6;
            --beige-blanco:  #fff8fb;
            --texto-oscuro:  #3d1425;
            --texto-muted:   #8a5870;
            --color-grad:    #9a3d5e;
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
            background: linear-gradient(135deg, var(--verde-oscuro) 0%, var(--color-grad) 100%) !important;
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
            background: linear-gradient(135deg, var(--verde-oscuro) 0%, var(--color-grad) 100%) !important;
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
            border-color: var(--color-grad) !important;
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
                    <img src="{{ asset('images/logo-moveon.png') }}"
                         alt="MoveOn Sport"
                         style="height: 42px; width: 42px; object-fit: contain; mix-blend-mode: multiply; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));">
                    <span style="font-weight: 800; font-size: 1.1rem; letter-spacing: 0.5px;">
                        MoveOn <span style="color: var(--verde-claro);">Sport</span>
                    </span>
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
                    <ul class="navbar-nav ms-auto align-items-center gap-1">

                        <!-- Carrito (todos) -->
                        <li class="nav-item">
                            <a class="nav-link position-relative" href="{{ route('cart.index') }}" title="Mi carrito">
                                <i class="bi bi-cart3" style="font-size:1.2rem;"></i>
                                @php $cartCount = array_sum(session('cart', [])); @endphp
                                @if ($cartCount > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill"
                                          style="background:#e74c3c; font-size:0.65rem; padding:0.3em 0.5em;">
                                        {{ $cartCount > 99 ? '99+' : $cartCount }}
                                    </span>
                                @endif
                            </a>
                        </li>

                        @auth
                        <!-- Favoritos (solo auth) -->
                        <li class="nav-item">
                            <a class="nav-link position-relative" href="{{ route('favorites.index') }}" title="Mis favoritos">
                                <i class="bi bi-heart-fill" style="font-size:1.1rem; color:#f1a8a8;"></i>
                                @php
                                    $favCount = \App\Models\Favorite::where('user_id', Auth::id())->count();
                                @endphp
                                @if ($favCount > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill"
                                          style="background: var(--verde-medio); font-size:0.65rem; padding:0.3em 0.5em;">
                                        {{ $favCount > 99 ? '99+' : $favCount }}
                                    </span>
                                @endif
                            </a>
                        </li>

                        <!-- Divisor -->
                        <li class="nav-item">
                            <span style="color: rgba(255,255,255,0.3); font-size:1.2rem; padding: 0 4px;">|</span>
                        </li>
                        @endauth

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
                                    @if (Auth::user()->avatar && Storage::disk('public')->exists(Auth::user()->avatar))
                                        <img src="{{ asset('storage/' . Auth::user()->avatar) }}"
                                             alt="{{ Auth::user()->name }}"
                                             class="rounded-circle"
                                             style="width:32px;height:32px;object-fit:cover;border:2px solid var(--verde-claro);">
                                    @else
                                        <span class="d-flex align-items-center justify-content-center rounded-circle"
                                            style="width:32px;height:32px;background:var(--verde-claro);color:var(--verde-oscuro);font-weight:700;font-size:0.85rem;">
                                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                        </span>
                                    @endif
                                    {{ Auth::user()->name }}
                                </a>
                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('home') }}">
                                        <i class="bi bi-house me-2"></i>Dashboard
                                    </a>
                                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                        <i class="bi bi-gear-fill me-2"></i>Ajustes de Perfil
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="{{ route('favorites.index') }}">
                                        <i class="bi bi-heart-fill me-2" style="color:#e74c3c;"></i>Mis Favoritos
                                    </a>
                                    <a class="dropdown-item" href="{{ route('cart.index') }}">
                                        <i class="bi bi-cart3 me-2"></i>Mi Carrito
                                    </a>
                                    <a class="dropdown-item" href="{{ route('purchases.history') }}">
                                        <i class="bi bi-bag-check-fill me-2" style="color: var(--verde-medio);"></i>Historial de Compras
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

    @guest
    <!-- ══════════════════════════════════════════
         Modal: Autenticación requerida (invitados)
    ══════════════════════════════════════════ -->
    <div class="modal fade" id="authRequiredModal" tabindex="-1"
         aria-labelledby="authModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 420px;">
            <div class="modal-content" style="border: none; border-radius: 1.2rem; overflow: hidden; box-shadow: 0 1rem 3rem rgba(45,90,61,0.25);">

                <!-- Header verde -->
                <div class="modal-header border-0 pb-0 pt-3 pe-3"
                     style="background: linear-gradient(135deg, var(--verde-oscuro), var(--color-grad));">
                    <button type="button" class="btn-close btn-close-white ms-auto"
                            data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>

                <!-- Cuerpo -->
                <div class="modal-body text-center px-4 pt-0 pb-3"
                     style="background: linear-gradient(180deg, var(--color-grad) 0%, var(--beige-blanco) 38%);">

                    <!-- Ícono grande -->
                    <div class="mb-3" style="font-size: 4.5rem; filter: drop-shadow(0 4px 8px rgba(0,0,0,0.2));">
                        <i id="authModalIcon" class="bi bi-cart-heart" style="color: #fff;"></i>
                    </div>

                    <!-- Título -->
                    <h5 class="fw-bold mb-2" style="color: var(--verde-oscuro);" id="authModalTitle">
                        ¡Agrega productos a tu carrito!
                    </h5>

                    <!-- Mensaje -->
                    <p class="mb-4" style="color: var(--texto-muted);" id="authModalMessage">
                        Inicia sesión o crea una cuenta gratis para poder
                        agregar productos a tu carrito de compras.
                    </p>

                    <!-- Botones -->
                    <div class="d-flex justify-content-center gap-3 flex-wrap mb-2">
                        <a href="{{ route('login') }}" class="btn btn-primary px-4">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Iniciar Sesión
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-outline-primary px-4">
                            <i class="bi bi-person-plus me-2"></i>Registrarse
                        </a>
                    </div>
                </div>

                <!-- Footer -->
                <div class="modal-footer border-0 justify-content-center pt-0 pb-3"
                     style="background: var(--beige-blanco);">
                    <small style="color: var(--texto-muted);">
                        <i class="bi bi-shield-check me-1" style="color: var(--verde-claro);"></i>
                        Tu información está protegida y segura
                    </small>
                </div>

            </div>
        </div>
    </div>

    <script>
        // Personaliza el modal según la acción (carrito o favoritos)
        const authModal = document.getElementById('authRequiredModal');
        if (authModal) {
            authModal.addEventListener('show.bs.modal', function (event) {
                const trigger = event.relatedTarget;
                const action  = trigger ? (trigger.dataset.authAction || 'carrito') : 'carrito';
                const icon    = document.getElementById('authModalIcon');
                const title   = document.getElementById('authModalTitle');
                const msg     = document.getElementById('authModalMessage');

                if (action === 'favoritos') {
                    icon.className  = 'bi bi-heart';
                    title.textContent = '¡Guarda tus favoritos!';
                    msg.textContent   = 'Inicia sesión o crea una cuenta gratis para guardar los productos que más te gustan.';
                } else if (action === 'acceder') {
                    icon.className  = 'bi bi-person-circle';
                    title.textContent = '¡Inicia sesión para continuar!';
                    msg.textContent   = 'Crea una cuenta gratis o inicia sesión para acceder a todas las funciones de MoveOn Sport.';
                } else {
                    icon.className  = 'bi bi-cart-heart';
                    title.textContent = '¡Agrega productos a tu carrito!';
                    msg.textContent   = 'Inicia sesión o crea una cuenta gratis para poder agregar productos a tu carrito de compras.';
                }
            });
        }
    </script>
    @endguest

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
