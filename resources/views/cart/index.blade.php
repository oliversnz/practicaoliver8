@extends('layouts.app')

@section('content')
<div class="container">

    <!-- Encabezado -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <h2 class="mb-0 fw-bold" style="color: var(--verde-oscuro);">
                    <i class="bi bi-cart3 me-2"></i>Carrito de Compras
                </h2>
                <a href="{{ url()->previous() == route('cart.index') ? route('welcome') : url()->previous() }}"
                   class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Seguir comprando
                </a>
            </div>
        </div>
    </div>

    <!-- Alertas -->
    @if (session('cart_success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('cart_success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('info'))
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>{{ session('info') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @guest
    <!-- Invitado: bloque de autenticación requerida -->
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card text-center" style="border: 2px dashed var(--beige-medio);">
                <div class="card-body py-5">
                    <div class="mb-3" style="font-size: 4rem; color: var(--verde-claro);">
                        <i class="bi bi-cart-heart"></i>
                    </div>
                    <h4 class="fw-bold mb-2" style="color: var(--verde-oscuro);">
                        ¡Tu carrito te espera!
                    </h4>
                    <p class="mb-4" style="color: var(--texto-muted);">
                        Inicia sesión o crea una cuenta para agregar productos
                        y gestionar tu carrito de compras.
                    </p>
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a href="{{ route('login') }}" class="btn btn-primary px-4">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Iniciar Sesión
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-outline-primary px-4">
                            <i class="bi bi-person-plus me-2"></i>Registrarse
                        </a>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('welcome') }}" style="color: var(--texto-muted); font-size: 0.88rem;">
                            <i class="bi bi-arrow-left me-1"></i>Seguir viendo productos
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @else

    @if ($products->isEmpty())
        <!-- Carrito vacío -->
        <div class="row justify-content-center">
            <div class="col-md-6 text-center py-5">
                <div class="mb-4" style="font-size: 5rem; color: var(--verde-claro);">
                    <i class="bi bi-cart-x"></i>
                </div>
                <h4 class="fw-bold mb-2" style="color: var(--verde-oscuro);">Tu carrito está vacío</h4>
                <p style="color: var(--texto-muted);">Agrega productos desde el catálogo para comenzar.</p>
                <a href="{{ route('welcome') }}" class="btn btn-primary mt-2">
                    <i class="bi bi-bag me-2"></i>Ver Productos
                </a>
            </div>
        </div>

    @else
        <div class="row g-4">

            <!-- Tabla de productos -->
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>
                            <i class="bi bi-list-ul me-2"></i>
                            {{ $products->count() }} {{ $products->count() === 1 ? 'producto' : 'productos' }}
                        </span>
                        <!-- Vaciar carrito -->
                        <form action="{{ route('cart.clear') }}" method="POST"
                              onsubmit="return confirm('¿Vaciar todo el carrito?')">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash3 me-1"></i>Vaciar carrito
                            </button>
                        </form>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th style="width:80px;">Imagen</th>
                                        <th>Producto</th>
                                        <th class="text-center" style="width:150px;">Cantidad</th>
                                        <th class="text-end">Precio</th>
                                        <th class="text-end">Subtotal</th>
                                        <th style="width:60px;"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($products as $item)
                                        <tr>
                                            <!-- Imagen -->
                                            <td>
                                                @if ($item->product->hasImage())
                                                    <img src="{{ asset('storage/' . $item->product->image) }}"
                                                         alt="{{ $item->product->name }}"
                                                         class="rounded"
                                                         style="width:65px; height:65px; object-fit:cover;">
                                                @else
                                                    <div class="rounded d-flex align-items-center justify-content-center"
                                                         style="width:65px; height:65px; background: linear-gradient(135deg, var(--verde-suave), var(--beige-medio));">
                                                        <i class="bi bi-image" style="color: var(--verde-claro); font-size:1.5rem;"></i>
                                                    </div>
                                                @endif
                                            </td>

                                            <!-- Nombre y descripción -->
                                            <td>
                                                <div class="fw-bold" style="color: var(--verde-oscuro);">
                                                    {{ $item->product->name }}
                                                </div>
                                                <small style="color: var(--texto-muted);">
                                                    {{ Str::limit($item->product->description, 50) }}
                                                </small>
                                            </td>

                                            <!-- Cantidad editable -->
                                            <td class="text-center">
                                                <form action="{{ route('cart.update', $item->product->id) }}"
                                                      method="POST"
                                                      class="d-flex align-items-center justify-content-center gap-1">
                                                    @csrf
                                                    <button type="button"
                                                            class="btn btn-sm btn-outline-secondary qty-btn"
                                                            data-action="minus"
                                                            style="width:30px; height:30px; padding:0;">
                                                        <i class="bi bi-dash"></i>
                                                    </button>
                                                    <input type="number"
                                                           name="quantity"
                                                           value="{{ $item->quantity }}"
                                                           min="1" max="99"
                                                           class="form-control form-control-sm text-center qty-input"
                                                           style="width:55px;"
                                                           onchange="this.form.submit()">
                                                    <button type="button"
                                                            class="btn btn-sm btn-outline-secondary qty-btn"
                                                            data-action="plus"
                                                            style="width:30px; height:30px; padding:0;">
                                                        <i class="bi bi-plus"></i>
                                                    </button>
                                                </form>
                                            </td>

                                            <!-- Precio unitario -->
                                            <td class="text-end">
                                                <span style="color: var(--texto-muted);">
                                                    ${{ number_format($item->product->price, 2) }}
                                                </span>
                                            </td>

                                            <!-- Subtotal -->
                                            <td class="text-end fw-bold" style="color: var(--verde-medio);">
                                                ${{ number_format($item->subtotal, 2) }}
                                            </td>

                                            <!-- Eliminar -->
                                            <td class="text-center">
                                                <form action="{{ route('cart.remove', $item->product->id) }}"
                                                      method="POST">
                                                    @csrf
                                                    <button type="submit"
                                                            class="btn btn-sm btn-outline-danger"
                                                            title="Eliminar del carrito"
                                                            onclick="return confirm('¿Eliminar este producto del carrito?')">
                                                        <i class="bi bi-trash3"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Resumen del pedido -->
            <div class="col-lg-4">
                <div class="card" style="position: sticky; top: 1rem;">
                    <div class="card-header">
                        <i class="bi bi-receipt me-2"></i>Resumen del Pedido
                    </div>
                    <div class="card-body">

                        <!-- Desglose -->
                        @foreach ($products as $item)
                            <div class="d-flex justify-content-between mb-1" style="font-size: 0.88rem;">
                                <span style="color: var(--texto-muted);">
                                    {{ Str::limit($item->product->name, 22) }}
                                    <span class="badge" style="background: var(--beige-medio); color: var(--texto-oscuro);">
                                        x{{ $item->quantity }}
                                    </span>
                                </span>
                                <span>${{ number_format($item->subtotal, 2) }}</span>
                            </div>
                        @endforeach

                        <hr style="border-color: var(--beige-medio);">

                        <!-- Total -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="fw-bold fs-5" style="color: var(--verde-oscuro);">Total</span>
                            <span class="fw-bold fs-4" style="color: var(--verde-medio);">
                                ${{ number_format($total, 2) }}
                            </span>
                        </div>

                        <!-- Botón comprar -->
                        <div class="d-grid gap-2">
                            <button class="btn btn-primary"
                                    onclick="alert('¡Funcionalidad de pago próximamente!')">
                                <i class="bi bi-credit-card me-2"></i>Proceder al Pago
                            </button>
                            <a href="{{ route('welcome') }}" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-bag me-1"></i>Seguir comprando
                            </a>
                        </div>

                        <!-- Info adicional -->
                        <div class="mt-3 p-3 rounded text-center"
                             style="background: var(--verde-suave); border: 1px solid var(--verde-claro);">
                            <small style="color: var(--verde-oscuro);">
                                <i class="bi bi-shield-check me-1"></i>Compra segura y protegida
                            </small>
                        </div>

                    </div>
                </div>
            </div>

        </div><!-- /row -->
    @endif

    @endguest

</div>
@endsection

@push('styles')
<style>
    .table > thead th {
        padding: 0.85rem 1rem;
    }
    .table > tbody > tr > td {
        padding: 0.85rem 1rem;
        border-bottom: 1px solid var(--beige-medio);
    }
    .table > tbody > tr:last-child > td {
        border-bottom: none;
    }
    .table > tbody > tr:hover > td {
        background-color: rgba(232, 244, 237, 0.5);
    }
    .qty-input::-webkit-inner-spin-button,
    .qty-input::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    .qty-input { -moz-appearance: textfield; }
</style>
@endpush

@push('scripts')
<script>
    // Botones + y - para cantidad
    document.querySelectorAll('.qty-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const form    = btn.closest('form');
            const input   = form.querySelector('.qty-input');
            let   val     = parseInt(input.value) || 1;
            const action  = btn.dataset.action;

            if (action === 'plus'  && val < 99) val++;
            if (action === 'minus' && val > 1)  val--;

            input.value = val;
            form.submit();
        });
    });
</script>
@endpush
