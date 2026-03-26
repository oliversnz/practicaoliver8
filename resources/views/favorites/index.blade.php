@extends('layouts.app')

@section('content')
<div class="container">

    <!-- Encabezado -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <h2 class="mb-0 fw-bold" style="color: var(--verde-oscuro);">
                    <i class="bi bi-heart-fill me-2" style="color: #e74c3c;"></i>Mis Favoritos
                </h2>
                <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Volver al inicio
                </a>
            </div>
        </div>
    </div>

    <!-- Alertas -->
    @if (session('fav_success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-heart me-2"></i>{{ session('fav_success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($products->isEmpty())
        <!-- Sin favoritos -->
        <div class="row justify-content-center">
            <div class="col-md-6 text-center py-5">
                <div class="mb-4" style="font-size: 5rem; color: #f1a8a8;">
                    <i class="bi bi-heart"></i>
                </div>
                <h4 class="fw-bold mb-2" style="color: var(--verde-oscuro);">No tienes favoritos aún</h4>
                <p style="color: var(--texto-muted);">Explora el catálogo y marca los productos que más te gusten.</p>
                <a href="{{ route('home') }}" class="btn btn-primary mt-2">
                    <i class="bi bi-bag me-2"></i>Ver Productos
                </a>
            </div>
        </div>

    @else
        <!-- Contador -->
        <div class="row mb-3">
            <div class="col-12">
                <p style="color: var(--texto-muted);">
                    <i class="bi bi-heart-fill me-1" style="color: #e74c3c;"></i>
                    Tienes <strong>{{ $products->count() }}</strong>
                    {{ $products->count() === 1 ? 'producto favorito' : 'productos favoritos' }}
                </p>
            </div>
        </div>

        <!-- Grid de favoritos -->
        <div class="row g-4">
            @foreach ($products as $product)
                <div class="col-12 col-md-6 col-lg-4" id="fav-card-{{ $product->id }}">
                    <div class="card h-100 fav-card">

                        <!-- Imagen -->
                        @if ($product->hasImage())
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
                            <h5 class="card-title fw-bold mb-0" style="color: var(--verde-oscuro);">
                                <a href="{{ route('products.show', $product) }}" style="text-decoration:none; color: inherit;">
                                    {{ $product->name }}
                                </a>
                            </h5>
                            <p class="card-text" style="color: var(--texto-muted);">
                                {{ Str::limit($product->description, 90) }}
                            </p>
                        </div>

                        <!-- Footer -->
                        <div class="card-footer">
                            <div class="d-flex justify-content-between align-items-center gap-2">
                                <!-- Precio -->
                                <span class="h5 mb-0 fw-bold" style="color: var(--verde-medio);">
                                    ${{ number_format($product->price, 2) }}
                                </span>

                                <div class="d-flex gap-2">
                                    <!-- Agregar al carrito -->
                                    <form action="{{ route('cart.add', $product) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit"
                                                class="btn btn-sm btn-primary"
                                                title="Agregar al carrito">
                                            <i class="bi bi-cart-plus me-1"></i>Carrito
                                        </button>
                                    </form>
                                    <a href="{{ route('products.show', $product) }}#comment-form"
                                       class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-chat-dots me-1"></i>Comentar
                                    </a>

                                    <!-- Quitar de favoritos (AJAX) -->
                                    <button type="button"
                                            class="btn btn-sm btn-outline-danger fav-toggle-btn"
                                            data-product-id="{{ $product->id }}"
                                            data-url="{{ route('favorites.toggle', $product) }}"
                                            data-is-favorite="true"
                                            title="Quitar de favoritos">
                                        <i class="bi bi-heart-fill"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>

        <!-- Acciones globales -->
        <div class="row mt-5">
            <div class="col-12 d-flex justify-content-center gap-3">
                <a href="{{ route('home') }}" class="btn btn-primary">
                    <i class="bi bi-bag me-2"></i>Seguir explorando
                </a>
                <a href="{{ route('cart.index') }}" class="btn btn-outline-primary">
                    <i class="bi bi-cart3 me-2"></i>Ver mi carrito
                </a>
            </div>
        </div>

    @endif

</div>
@endsection

@push('styles')
<style>
    .fav-card {
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .fav-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 0.75rem 1.5rem rgba(45, 90, 61, 0.18) !important;
    }
    .fav-toggle-btn.removing {
        opacity: 0.6;
        pointer-events: none;
    }
    .fav-card-removing {
        transition: opacity 0.4s ease, transform 0.4s ease;
        opacity: 0;
        transform: scale(0.95);
    }
</style>
@endpush

@push('scripts')
<script>
document.querySelectorAll('.fav-toggle-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        const productId = btn.dataset.productId;
        const url       = btn.dataset.url;
        const card      = document.getElementById('fav-card-' + productId);

        btn.classList.add('removing');

        fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept':       'application/json',
                'Content-Type': 'application/json',
            },
        })
        .then(response => response.json())
        .then(data => {
            if (!data.is_favorite) {
                // Animar y remover la tarjeta
                card.classList.add('fav-card-removing');
                setTimeout(function() {
                    card.remove();
                    // Si no quedan favoritos, recargar para mostrar el estado vacío
                    const remaining = document.querySelectorAll('[id^="fav-card-"]').length;
                    if (remaining === 0) {
                        window.location.reload();
                    }
                }, 420);
            }
        })
        .catch(function() {
            btn.classList.remove('removing');
            alert('Ocurrió un error. Por favor intenta de nuevo.');
        });
    });
});
</script>
@endpush
