@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center mb-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-leaf-fill me-2"></i>{{ __('messages.Welcome') }}
                    </h5>
                </div>

                <div class="card-body">
                    @guest
                        <h4>
                            <i class="bi bi-person-circle me-2" style="color: var(--verde-medio);"></i>
                            ¡Bienvenido, invitado!
                        </h4>
                        <p class="mt-3" style="color: var(--texto-muted);">
                            Aquí puedes acceder a la información de contenido público.
                        </p>
                        <div class="d-flex gap-2 mt-3">
                            <a href="{{ route('login') }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Iniciar Sesión
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-person-plus me-1"></i>Registrarse
                                </a>
                            @endif
                        </div>
                    @else
                        <h4>
                            <i class="bi bi-hand-wave me-2" style="color: var(--verde-medio);"></i>
                            ¡Hola, {{ Auth::user()->name }}!
                        </h4>
                        <p class="mb-2" style="color: var(--texto-muted);">Has iniciado sesión correctamente.</p>
                        <p class="mb-3" style="color: var(--texto-muted);">En breve serás redireccionado al panel...</p>
                        <a href="{{ route('home') }}" class="btn btn-primary">
                            <i class="bi bi-speedometer2 me-1"></i>{{ __('Ir al Menú Principal') }}
                        </a>
                    @endguest
                </div>
            </div>
        </div>
    </div>

    <!-- Encabezado y buscador -->
    <div class="row mb-3">
        <div class="col-12">
            <h3 class="text-center mb-4" style="color: var(--verde-oscuro); font-weight: 700;">
                <i class="bi bi-box-seam me-2"></i>Productos Disponibles
            </h3>

            <!-- Barra de búsqueda centrada -->
            <div class="d-flex justify-content-center mb-3">
                <form method="GET" action="{{ route('welcome') }}" id="searchForm" style="width: 100%; max-width: 500px;">
                    <div class="input-group">
                        <span class="input-group-text" style="background: var(--verde-oscuro); border-color: var(--verde-oscuro);">
                            <i class="bi bi-search" style="color: #fff;"></i>
                        </span>
                        <input
                            type="text"
                            name="search"
                            id="searchInput"
                            class="form-control"
                            placeholder="Buscar por nombre o precio…"
                            value="{{ $search }}"
                            autocomplete="off"
                        >
                        @if ($search !== '')
                            <a href="{{ route('welcome') }}"
                               class="btn btn-outline-secondary"
                               title="Limpiar búsqueda">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        @endif
                        <button class="btn btn-primary" type="submit">
                            Buscar
                        </button>
                    </div>
                </form>
            </div>

            <!-- Indicador de búsqueda activa -->
            @if ($search !== '')
                <div class="d-flex justify-content-center mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge" style="background: var(--verde-suave); color: var(--verde-oscuro); border: 1px solid var(--verde-claro); font-size: 0.85rem; padding: 0.45em 0.8em;">
                            <i class="bi bi-funnel-fill me-1"></i>
                            "{{ $search }}"
                        </span>
                        <small style="color: var(--texto-muted);">
                            {{ $products->total() }} resultado(s) encontrado(s)
                        </small>
                    </div>
                </div>
            @endif
        </div>
    </div>

    @if ($products->count() > 0)
        <div class="row g-4 mb-4">
            @foreach($products as $product)
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="card h-100 product-card">
                        @if($product->image && Storage::disk('public')->exists($product->image))
                            <img src="{{ asset('storage/' . $product->image) }}"
                                 class="card-img-top"
                                 alt="{{ $product->name }}"
                                 style="height: 190px; object-fit: cover; border-radius: 0.75rem 0.75rem 0 0;">
                        @else
                            <div class="d-flex align-items-center justify-content-center"
                                 style="height: 190px; background: linear-gradient(135deg, var(--verde-suave) 0%, var(--beige-medio) 100%); border-radius: 0.75rem 0.75rem 0 0;">
                                <i class="bi bi-image" style="font-size: 2.8rem; color: var(--verde-claro);"></i>
                            </div>
                        @endif

                        <div class="card-body">
                            <h6 class="card-title fw-bold" style="color: var(--verde-oscuro);">
                                {{ $product->name }}
                            </h6>
                            <p class="card-text small" style="color: var(--texto-muted);">
                                {{ Str::limit($product->description, 70) }}
                            </p>
                        </div>

                        <div class="card-footer">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h6 mb-0 fw-bold" style="color: var(--verde-medio);">
                                    ${{ number_format($product->price, 2) }}
                                </span>
                                @auth
                                    <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil me-1"></i>Editar
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Paginación -->
        <div class="row mb-4">
            <div class="col-12 d-flex justify-content-center">
                {{ $products->onEachSide(2)->links('pagination::bootstrap-5') }}
            </div>
        </div>

    @else
        <div class="row">
            <div class="col-12">
                @if ($search !== '')
                    <!-- Sin resultados de búsqueda -->
                    <div class="alert alert-warning text-center" role="alert">
                        <i class="bi bi-search me-2" style="font-size: 1.4rem;"></i>
                        <strong>Sin resultados</strong><br>
                        No se encontraron productos que coincidan con
                        <span class="fw-bold">"{{ $search }}"</span>.
                        <div class="mt-2">
                            <a href="{{ route('welcome') }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i>Ver todos los productos
                            </a>
                        </div>
                    </div>
                @else
                    <!-- Sin productos en la BD -->
                    <div class="alert alert-info text-center" role="alert">
                        <i class="bi bi-info-circle me-2"></i>
                        No hay productos disponibles en este momento.
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection

@push('styles')
<style>
    .product-card {
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .product-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 0.75rem 1.5rem rgba(45, 90, 61, 0.18) !important;
    }
</style>
@endpush

@push('scripts')
<script>
@auth
    setTimeout(function() {
        window.location.href = "{{ route('home') }}";
    }, 2000);
@endauth
</script>
@endpush
