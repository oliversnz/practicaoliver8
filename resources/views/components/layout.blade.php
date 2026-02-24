<!doctype html>
<html lang="en">

<head>
    <title>Oliver's page</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.bootstrap5.css">
    <link href="https://fonts.bunny.net/css?family=Nunito:400,500,600,700" rel="stylesheet">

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
        nav.navbar {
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

        /* Avatar inicial */
        .nav-avatar {
            width: 32px;
            height: 32px;
            background: var(--verde-claro);
            color: var(--verde-oscuro);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.85rem;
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
            color: #fff !important;
        }
        .btn-danger:hover {
            background-color: #a93226 !important;
            border-color: #a93226 !important;
        }
        .btn-success {
            background-color: var(--verde-medio) !important;
            border-color: var(--verde-medio) !important;
            color: #fff !important;
        }
        .btn-link {
            color: var(--verde-medio) !important;
        }
        .btn-link:hover { color: var(--verde-oscuro) !important; }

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
        .form-label {
            color: var(--verde-oscuro);
            font-weight: 600;
        }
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
        .table { color: var(--texto-oscuro); }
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

        /* ── DataTables ── */
        .dataTables_wrapper .dataTables_filter input {
            background-color: var(--beige-blanco);
            border: 1px solid var(--beige-medio);
            border-radius: 0.5rem;
            color: var(--texto-oscuro);
            padding: 0.3rem 0.6rem;
            margin-left: 0.4rem;
        }
        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: var(--verde-claro);
            box-shadow: 0 0 0 0.2rem rgba(74, 140, 98, 0.2);
            outline: none;
        }
        .dataTables_wrapper .dataTables_length select {
            background-color: var(--beige-blanco);
            border: 1px solid var(--beige-medio);
            border-radius: 0.4rem;
            color: var(--texto-oscuro);
            padding: 0.25rem 0.5rem;
            margin: 0 0.4rem;
        }
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            color: var(--texto-muted);
            font-size: 0.88rem;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: var(--verde-medio) !important;
            border-color: var(--verde-medio) !important;
            color: #fff !important;
            border-radius: 0.4rem;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: var(--verde-suave) !important;
            border-color: var(--verde-claro) !important;
            color: var(--verde-oscuro) !important;
            border-radius: 0.4rem;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            color: var(--verde-medio) !important;
            border-radius: 0.4rem;
        }

        /* ── Badges ── */
        .badge.bg-primary   { background-color: var(--verde-medio) !important; }
        .badge.bg-secondary { background-color: var(--beige-oscuro) !important; }

        /* ── Links ── */
        a { color: var(--verde-medio); }
        a:hover { color: var(--verde-oscuro); }

        /* ── Dropdown ── */
        .dropdown-menu {
            background-color: var(--beige-blanco);
            border-color: var(--beige-medio);
        }
        .dropdown-item { color: var(--texto-oscuro); }
        .dropdown-item:hover {
            background-color: var(--verde-suave);
            color: var(--verde-oscuro);
        }

        /* ── Main area ── */
        main {
            min-height: calc(100vh - 72px);
            padding-top: 1.5rem;
            padding-bottom: 2rem;
        }

        /* ── Scrollbar ── */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: var(--beige-claro); }
        ::-webkit-scrollbar-thumb {
            background: var(--verde-claro);
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover { background: var(--verde-medio); }
    </style>

    @yield('css')
</head>

<body>
    <header>
        <!-- Navbar -->
    </header>

    <main>
        <nav class="navbar navbar-expand-sm">
            <div class="container">
                <!-- Brand -->
                <a class="navbar-brand d-flex align-items-center gap-2" href="/">
                    <i class="bi bi-leaf-fill" style="font-size:1.3rem; color: var(--verde-claro);"></i>
                    My webApp
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapsibleNavId" aria-controls="collapsibleNavId"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="collapsibleNavId">
                    <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                    </ul>

                    <ul class="navbar-nav ms-auto mt-2 mt-lg-0 align-items-center gap-1">

                        <!-- Carrito -->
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

                        <!-- Favoritos -->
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

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2"
                                href="#" id="dropdownId"
                                data-bs-toggle="dropdown"
                                aria-haspopup="true" aria-expanded="false">
                                <span class="nav-avatar">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </span>
                                {{ Auth::user()->name }}
                            </a>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownId">
                                <a class="dropdown-item" href="{{ route('home') }}">
                                    <i class="bi bi-house me-2"></i>Dashboard
                                </a>
                                <a class="dropdown-item" href="{{ route('favorites.index') }}">
                                    <i class="bi bi-heart-fill me-2" style="color:#e74c3c;"></i>Mis Favoritos
                                </a>
                                <a class="dropdown-item" href="{{ route('cart.index') }}">
                                    <i class="bi bi-cart3 me-2"></i>Mi Carrito
                                </a>
                                <a class="dropdown-item" href="#">
                                    <i class="bi bi-person-circle me-2"></i>Editar Perfil
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); document.getElementById('logout-form-layout').submit();">
                                    <i class="bi bi-box-arrow-left me-2"></i>Cerrar sesión
                                </a>
                                <form id="logout-form-layout" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        {{ $slot }}
    </main>

    <footer class="py-3 mt-4" style="background: var(--verde-oscuro); border-top: 3px solid var(--verde-claro);">
        <div class="container text-center">
            <small style="color: rgba(255,255,255,0.7);">
                <i class="bi bi-leaf me-1" style="color: var(--verde-claro);"></i>
                &copy; {{ date('Y') }} Oliver's WebApp
            </small>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
        crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.bootstrap5.js"></script>

    @yield('js')
</body>

</html>
