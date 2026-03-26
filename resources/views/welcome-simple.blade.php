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

    <!-- ══════════════════════════════════════════
         SECCIÓN: Tarjetas de características (estilo ML)
    ══════════════════════════════════════════ -->
    <div class="features-section mb-4">

        <!-- ── Carrusel de características ── -->
        <div class="features-scroll-wrapper mb-4">
            <div class="features-scroll">

                <!-- Envío gratis -->
                <div class="feat-card">
                    <div class="feat-icon-wrap">
                        <div class="feat-icon-circle">
                            <i class="bi bi-box-seam-fill"></i>
                        </div>
                    </div>
                    <div class="feat-title">Envío gratis</div>
                    <div class="feat-desc">Beneficio por ser tu primera compra.</div>
                    @guest
                        <a href="{{ route('login') }}" class="feat-btn">Mostrar productos</a>
                    @else
                        <a href="{{ route('welcome') }}" class="feat-btn">Mostrar productos</a>
                    @endguest
                </div>

                <!-- Inicia sesión -->
                <div class="feat-card">
                    <div class="feat-icon-wrap">
                        <div class="feat-icon-circle">
                            <i class="bi bi-person-circle"></i>
                        </div>
                    </div>
                    <div class="feat-title">Ingresa a tu cuenta</div>
                    <div class="feat-desc">Disfruta de ofertas y compra sin límites.</div>
                    @guest
                        <a href="{{ route('login') }}" class="feat-btn">Iniciar sesión</a>
                    @else
                        <a href="{{ route('home') }}" class="feat-btn">Ir al panel</a>
                    @endguest
                </div>

                <!-- Menos de $500 -->
                <div class="feat-card">
                    <div class="feat-icon-wrap">
                        <div class="feat-icon-circle">
                            <i class="bi bi-currency-dollar"></i>
                        </div>
                    </div>
                    <div class="feat-title">Menos de $500</div>
                    <div class="feat-desc">Descubre productos con precios bajos.</div>
                    @guest
                        <a href="{{ route('login') }}" class="feat-btn">Mostrar productos</a>
                    @else
                        <a href="{{ route('welcome', ['search' => '']) }}" class="feat-btn">Mostrar productos</a>
                    @endguest
                </div>

                <!-- Más vendidos -->
                <div class="feat-card">
                    <div class="feat-icon-wrap">
                        <div class="feat-icon-circle">
                            <i class="bi bi-trophy-fill"></i>
                        </div>
                    </div>
                    <div class="feat-title">Más vendidos</div>
                    <div class="feat-desc">Explora los productos que son tendencia.</div>
                    @guest
                        <a href="{{ route('login') }}" class="feat-btn">Ir a Más vendidos</a>
                    @else
                        <a href="{{ route('welcome') }}" class="feat-btn">Ir a Más vendidos</a>
                    @endguest
                </div>

                <!-- Compra protegida -->
                <div class="feat-card">
                    <div class="feat-icon-wrap">
                        <div class="feat-icon-circle">
                            <i class="bi bi-shield-check"></i>
                        </div>
                    </div>
                    <div class="feat-title">Compra protegida</div>
                    <div class="feat-desc">Puedes devolver tu compra gratis.</div>
                    @guest
                        <a href="{{ route('login') }}" class="feat-btn">Cómo funciona</a>
                    @else
                        <a href="#" class="feat-btn">Cómo funciona</a>
                    @endguest
                </div>

                <!-- Deporte en casa -->
                <div class="feat-card">
                    <div class="feat-icon-wrap">
                        <div class="feat-icon-circle">
                            <i class="bi bi-bicycle"></i>
                        </div>
                    </div>
                    <div class="feat-title">Deporte en casa</div>
                    <div class="feat-desc">Equipa tu gimnasio personal.</div>
                    @guest
                        <a href="{{ route('login') }}" class="feat-btn">Ver equipo</a>
                    @else
                        <a href="{{ route('welcome') }}" class="feat-btn">Ver equipo</a>
                    @endguest
                </div>

                <!-- Favoritos -->
                <div class="feat-card">
                    <div class="feat-icon-wrap">
                        <div class="feat-icon-circle">
                            <i class="bi bi-heart-fill"></i>
                        </div>
                    </div>
                    <div class="feat-title">Mis favoritos</div>
                    <div class="feat-desc">Guarda lo que más te gusta.</div>
                    @auth
                        <a href="{{ route('favorites.index') }}" class="feat-btn">Ver favoritos</a>
                    @else
                        <a href="{{ route('login') }}" class="feat-btn">Ingresar</a>
                    @endauth
                </div>

                <!-- Carrito -->
                <div class="feat-card">
                    <div class="feat-icon-wrap">
                        <div class="feat-icon-circle">
                            <i class="bi bi-cart3"></i>
                        </div>
                    </div>
                    <div class="feat-title">Mi carrito</div>
                    <div class="feat-desc">Revisa y completa tu pedido.</div>
                    @guest
                        <a href="{{ route('login') }}" class="feat-btn">Ir al carrito</a>
                    @else
                        <a href="{{ route('cart.index') }}" class="feat-btn">Ir al carrito</a>
                    @endguest
                </div>

            </div><!-- /features-scroll -->
        </div>


    </div>
    <!-- /SECCIÓN características -->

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
                            <a href="{{ route('products.show', $product) }}">
                                <img src="{{ asset('storage/' . $product->image) }}"
                                     class="card-img-top"
                                     alt="{{ $product->name }}"
                                     style="height: 190px; object-fit: cover; border-radius: 0.75rem 0.75rem 0 0;">
                            </a>
                        @else
                            <div class="d-flex align-items-center justify-content-center"
                                 style="height: 190px; background: linear-gradient(135deg, var(--verde-suave) 0%, var(--beige-medio) 100%); border-radius: 0.75rem 0.75rem 0 0;">
                                <i class="bi bi-image" style="font-size: 2.8rem; color: var(--verde-claro);"></i>
                            </div>
                        @endif

                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <h6 class="card-title fw-bold mb-0" style="color: var(--verde-oscuro);">
                                    <a href="{{ route('products.show', $product) }}" style="text-decoration:none; color: inherit;">
                                        {{ $product->name }}
                                    </a>
                                </h6>
                                <!-- Botón favorito -->
                                @auth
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
                                @else
                                    {{-- Invitado: abre modal de autenticación --}}
                                    <button type="button"
                                            class="btn btn-sm p-1"
                                            data-bs-toggle="modal"
                                            data-bs-target="#authRequiredModal"
                                            data-auth-action="favoritos"
                                            title="Inicia sesión para guardar favoritos"
                                            style="background: none; border: none; font-size: 1.2rem; line-height:1;">
                                        <i class="bi bi-heart" style="color: #c8b89a;"></i>
                                    </button>
                                @endauth
                            </div>
                            <p class="card-text small" style="color: var(--texto-muted);">
                                {{ Str::limit($product->description, 70) }}
                            </p>
                        </div>

                        <div class="card-footer">
                            <div class="d-flex justify-content-between align-items-center gap-2">
                                <span class="h6 mb-0 fw-bold" style="color: var(--verde-medio);">
                                    ${{ number_format($product->price, 2) }}
                                </span>
                                <div class="d-flex gap-2">
                                    <!-- Agregar al carrito -->
                                    @auth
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
                                        <!-- Editar -->
                                        <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    @else
                                        {{-- Invitado: abre modal de autenticación --}}
                                        <button type="button"
                                                class="btn btn-sm btn-primary"
                                                data-bs-toggle="modal"
                                                data-bs-target="#authRequiredModal"
                                                data-auth-action="carrito"
                                                title="Inicia sesión para agregar al carrito">
                                            <i class="bi bi-cart-plus me-1"></i>Carrito
                                        </button>
                                        <a href="{{ route('products.show', $product) }}#comment-form" class="btn btn-sm btn-outline-secondary">
                                            <i class="bi bi-chat-dots me-1"></i>Comentar
                                        </a>
                                    @endauth
                                </div>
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
    .fav-toggle-btn:hover i { transform: scale(1.2); }
    .fav-toggle-btn i { transition: transform 0.2s ease, color 0.2s ease; }

    /* ══════════════════════════════════════════
       FEATURES — carrusel horizontal
    ══════════════════════════════════════════ */
    .features-scroll-wrapper {
        position: relative;
    }
    .features-scroll {
        display: flex;
        gap: 0.85rem;
        overflow-x: auto;
        padding: 0.25rem 0.1rem 0.75rem;
        scroll-snap-type: x mandatory;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: thin;
        scrollbar-color: var(--verde-claro) transparent;
    }
    .features-scroll::-webkit-scrollbar {
        height: 5px;
    }
    .features-scroll::-webkit-scrollbar-track {
        background: transparent;
    }
    .features-scroll::-webkit-scrollbar-thumb {
        background: var(--verde-claro);
        border-radius: 4px;
    }

    /* ── Tarjeta de característica ── */
    .feat-card {
        flex: 0 0 170px;
        min-width: 170px;
        background: var(--beige-blanco);
        border: 1px solid var(--beige-medio);
        border-radius: 1rem;
        padding: 1.1rem 0.9rem 1rem;
        text-align: center;
        scroll-snap-align: start;
        transition: transform 0.18s, box-shadow 0.18s, border-color 0.18s;
        cursor: default;
    }
    .feat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        border-color: var(--verde-claro);
    }
    .feat-icon-wrap {
        display: flex;
        justify-content: center;
        margin-bottom: 0.7rem;
    }
    .feat-icon-circle {
        width: 68px;
        height: 68px;
        border-radius: 50%;
        background: var(--verde-suave);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: var(--verde-oscuro);
        transition: background 0.2s, color 0.2s;
        position: relative;
        overflow: hidden;
    }
    .feat-card:hover .feat-icon-circle {
        background: var(--verde-medio);
        color: #fff;
    }
    .feat-title {
        font-weight: 700;
        font-size: 0.82rem;
        color: var(--texto-oscuro);
        margin-bottom: 0.3rem;
        line-height: 1.2;
    }
    .feat-desc {
        font-size: 0.73rem;
        color: var(--texto-muted);
        margin-bottom: 0.75rem;
        line-height: 1.3;
        min-height: 2.4em;
    }
    .feat-btn {
        display: inline-block;
        background: var(--verde-suave);
        color: var(--verde-oscuro);
        border: none;
        border-radius: 2rem;
        padding: 0.28rem 0.75rem;
        font-size: 0.72rem;
        font-weight: 700;
        text-decoration: none;
        transition: background 0.18s, color 0.18s;
        white-space: nowrap;
    }
    .feat-btn:hover {
        background: var(--verde-medio);
        color: #fff;
    }



    /* ── Responsivo: en móvil las info-cards apilan ── */
    @media (max-width: 575px) {
        .feat-card { flex: 0 0 148px; min-width: 148px; }
        .info-card-icon { font-size: 2rem; }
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



// Favoritos AJAX
document.querySelectorAll('.fav-toggle-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        const url   = btn.dataset.url;
        const icon  = btn.querySelector('i');
        let   isFav = btn.dataset.isFavorite === 'true';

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
            alert('Error al actualizar favoritos.');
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
