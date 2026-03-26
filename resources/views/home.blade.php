@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-speedometer2 me-2"></i>{{ __('Dashboard') }}
                    </h5>
                </div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <h4>
                        <i class="bi bi-hand-wave me-2" style="color: var(--verde-medio);"></i>
                        ¡Hola, {{ Auth::user()->name }}!
                    </h4>
                    <p class="text-muted">Productos que <strong style="color: var(--verde-medio);">MoveOn Sport</strong> ofrece para ti.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Encabezado y buscador -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                <h3 class="mb-0" style="color: var(--verde-oscuro);">
                    <i class="bi bi-box-seam me-2"></i>Productos Disponibles
                </h3>
                <a href="{{ route('products.index') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-grid me-1"></i>Ver Todos
                </a>
            </div>

            <!-- Barra de búsqueda -->
            <form method="GET" action="{{ route('home') }}" id="searchForm">
                <div class="input-group" style="max-width: 480px;">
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
                        <a href="{{ route('home') }}"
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

            <!-- Indicador de búsqueda activa -->
            @if ($search !== '')
                <div class="mt-2 d-flex align-items-center gap-2">
                    <span class="badge" style="background: var(--verde-suave); color: var(--verde-oscuro); border: 1px solid var(--verde-claro); font-size: 0.85rem; padding: 0.45em 0.8em;">
                        <i class="bi bi-funnel-fill me-1"></i>
                        "{{ $search }}"
                    </span>
                    <small style="color: var(--texto-muted);">
                        {{ $products->total() }} resultado(s) encontrado(s)
                    </small>
                </div>
            @endif
        </div>
    </div>

    @if ($products->count() > 0)
        <div class="row g-4">
            @foreach($products as $product)
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 hover-card">
                        <!-- Imagen -->
                        @if($product->image && Storage::disk('public')->exists($product->image))
                            <a href="{{ route('products.show', $product) }}">
                                <img src="{{ asset('storage/' . $product->image) }}"
                                     class="card-img-top"
                                     alt="{{ $product->name }}"
                                     style="height: 200px; object-fit: cover; border-radius: 0.75rem 0.75rem 0 0;">
                            </a>
                        @else
                            <div class="d-flex align-items-center justify-content-center"
                                 style="height: 200px; background: linear-gradient(135deg, var(--verde-suave) 0%, var(--beige-medio) 100%); border-radius: 0.75rem 0.75rem 0 0;">
                                <i class="bi bi-image" style="font-size: 3rem; color: var(--verde-claro);"></i>
                            </div>
                        @endif

                        <!-- Cuerpo -->
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <h5 class="card-title fw-bold mb-0" style="color: var(--verde-oscuro);">
                                    <a href="{{ route('products.show', $product) }}" style="text-decoration:none; color: inherit;">
                                        {{ $product->name }}
                                    </a>
                                </h5>
                                <!-- Botón favorito (solo auth, AJAX) -->
                                <button type="button"
                                        class="btn btn-sm fav-toggle-btn p-1"
                                        data-product-id="{{ $product->id }}"
                                        data-url="{{ route('favorites.toggle', $product) }}"
                                        data-is-favorite="{{ in_array($product->id, $favoriteIds) ? 'true' : 'false' }}"
                                        title="{{ in_array($product->id, $favoriteIds) ? 'Quitar de favoritos' : 'Agregar a favoritos' }}"
                                        style="background: none; border: none; font-size: 1.2rem; line-height:1;">
                                    <i class="bi {{ in_array($product->id, $favoriteIds) ? 'bi-heart-fill' : 'bi-heart' }}"
                                       style="color: {{ in_array($product->id, $favoriteIds) ? '#e74c3c' : '#c8b89a' }};"></i>
                                </button>
                            </div>
                            <p class="card-text" style="color: var(--texto-muted);">
                                {{ Str::limit($product->description, 90) }}
                            </p>
                        </div>

                        <!-- Footer -->
                        <div class="card-footer">
                            <div class="d-flex justify-content-between align-items-center gap-2">
                                <span class="h5 mb-0 fw-bold" style="color: var(--verde-medio);">
                                    ${{ number_format($product->price, 2) }}
                                </span>
                                <div class="d-flex gap-2">
                                    <!-- Agregar al carrito -->
                                    <form action="{{ route('cart.add', $product) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn btn-sm btn-primary" title="Agregar al carrito">
                                            <i class="bi bi-cart-plus me-1"></i>Carrito
                                        </button>
                                    </form>
                                    <a href="{{ route('products.show', $product) }}#comment-form" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-chat-dots me-1"></i>Comentar
                                    </a>
                                    <!-- Editar (solo auth) -->
                                    <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Paginación -->
        <div class="row mt-4">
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
                            <a href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i>Ver todos los productos
                            </a>
                        </div>
                    </div>
                @else
                    <!-- Sin productos en la BD -->
                    <div class="alert alert-info text-center" role="alert">
                        <i class="bi bi-info-circle me-2"></i>
                        No hay productos disponibles en este momento.
                        <a href="{{ route('products.create') }}" class="alert-link fw-bold">
                            Agregar el primer producto
                        </a>
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>

<style>
    .hover-card {
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .hover-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 0.75rem 1.5rem rgba(45, 90, 61, 0.18) !important;
    }
    .fav-toggle-btn:hover i { transform: scale(1.2); }
    .fav-toggle-btn i { transition: transform 0.2s ease, color 0.2s ease; }
</style>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.fav-toggle-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        const url       = btn.dataset.url;
        const icon      = btn.querySelector('i');
        let   isFav     = btn.dataset.isFavorite === 'true';

        fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept':       'application/json',
                'Content-Type': 'application/json',
            },
        })
        .then(r => r.json())
        .then(data => {
            isFav = data.is_favorite;
            btn.dataset.isFavorite = isFav ? 'true' : 'false';

            if (isFav) {
                icon.classList.remove('bi-heart');
                icon.classList.add('bi-heart-fill');
                icon.style.color = '#e74c3c';
                btn.title = 'Quitar de favoritos';
            } else {
                icon.classList.remove('bi-heart-fill');
                icon.classList.add('bi-heart');
                icon.style.color = '#c8b89a';
                btn.title = 'Agregar a favoritos';
            }

            // Actualizar badge del navbar
            updateFavBadge(isFav ? 1 : -1);
        })
        .catch(function() {
            alert('Error al actualizar favoritos. ¿Iniciaste sesión?');
        });
    });
});

function updateFavBadge(delta) {
    const badge = document.querySelector('a[href*="favorites"] .badge');
    if (!badge) return;
    let count = parseInt(badge.textContent) || 0;
    count = Math.max(0, count + delta);
    if (count > 0) {
        badge.textContent = count > 99 ? '99+' : count;
        badge.style.display = '';
    } else {
        badge.style.display = 'none';
    }
}
</script>
@endpush
