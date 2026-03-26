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
    @if (session('stripe_success') && session('ticket_url'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center justify-content-between" role="alert">
            <div>
                <i class="bi bi-check-circle me-2"></i>
                ¡Tu pago con Stripe fue completado exitosamente! Puedes imprimir tu comprobante.
            </div>
            <div class="d-flex gap-2">
                @if (session('ticket_url_large'))
                    <a class="btn btn-sm btn-success" target="_blank" href="{{ session('ticket_url_large') }}">
                        <i class="bi bi-printer-fill me-1"></i>Ticket grande
                    </a>
                @endif
                <a class="btn btn-sm btn-outline-success" target="_blank" href="{{ session('ticket_url') }}">
                    <i class="bi bi-receipt me-1"></i>Imprimir comprobante
                </a>
            </div>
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
                                    data-bs-toggle="modal" data-bs-target="#paymentModal">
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

<!-- ══════════════════════════════════════════
     Modal: Métodos de Pago
══════════════════════════════════════════ -->
<div class="modal fade" id="paymentModal" tabindex="-1"
     aria-labelledby="paymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border:none; border-radius:1.1rem; overflow:hidden;">

            <!-- Header -->
            <div class="modal-header border-0 pb-0"
                 style="background: linear-gradient(135deg, var(--verde-oscuro), var(--color-grad)); padding: 1.2rem 1.5rem 1rem;">
                <div>
                    <h5 class="modal-title fw-bold mb-0" id="paymentModalLabel" style="color:#fff;">
                        <i class="bi bi-lock-fill me-2"></i>Pago Seguro
                    </h5>
                    <small style="color:rgba(255,255,255,0.75);">Selecciona tu método de pago preferido</small>
                </div>
                <div class="ms-auto text-end me-3">
                    <small style="color:rgba(255,255,255,0.75);">Total a pagar</small>
                    <div class="fw-bold fs-5" style="color:#fff;">${{ number_format($total, 2) }} MXN</div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <!-- Body -->
            <div class="modal-body p-0" style="background: var(--beige-blanco);">

                <!-- ── Paso 1: Elige método ── -->
                <div id="stepMethod" class="p-4">
                    <p class="fw-semibold mb-3" style="color: var(--texto-muted); font-size:.85rem; text-transform:uppercase; letter-spacing:.06em;">
                        ¿Cómo deseas pagar?
                    </p>

                    <div class="row g-3">

                        <!-- Tarjeta -->
                        <div class="col-12 col-sm-3">
                            <div class="pay-method-card" data-method="card" onclick="selectMethod('card')">
                                <div class="pay-method-icon" style="background: linear-gradient(135deg,#1a1a2e,#16213e);">
                                    <i class="bi bi-credit-card-2-front-fill" style="font-size:1.8rem; color:#fff;"></i>
                                </div>
                                <div class="pay-method-label">Tarjeta de Crédito / Débito</div>
                                <div class="pay-method-sub">Visa, Mastercard, AMEX</div>
                                <div class="pay-method-logos mt-2">
                                    <span class="card-brand-badge" style="background:#1a1f71; color:#fff;">VISA</span>
                                    <span class="card-brand-badge" style="background:#eb001b; color:#fff;">MC</span>
                                    <span class="card-brand-badge" style="background:#007bc1; color:#fff;">AMEX</span>
                                </div>
                            </div>
                        </div>

                        <!-- PayPal -->
                        <div class="col-12 col-sm-3">
                            <div class="pay-method-card" data-method="paypal" onclick="selectMethod('paypal')">
                                <div class="pay-method-icon" style="background: linear-gradient(135deg,#003087,#009cde);">
                                    <i class="bi bi-paypal" style="font-size:1.8rem; color:#fff;"></i>
                                </div>
                                <div class="pay-method-label">PayPal</div>
                                <div class="pay-method-sub">Paga con tu cuenta PayPal</div>
                                <div class="mt-2">
                                    <span style="font-size:.75rem; color:#009cde; font-weight:700;">Protección al comprador</span>
                                </div>
                            </div>
                        </div>

                        <!-- Stripe -->
                        <div class="col-12 col-sm-3">
                            <div class="pay-method-card" data-method="stripe" onclick="selectMethod('stripe')">
                                <div class="pay-method-icon" style="background: linear-gradient(135deg,#635bff,#00d4ff);">
                                    <i class="bi bi-credit-card" style="font-size:1.8rem; color:#fff;"></i>
                                </div>
                                <div class="pay-method-label">Stripe</div>
                                <div class="pay-method-sub">Tarjeta con Stripe</div>
                            </div>
                        </div>

                        <!-- OXXO -->
                        <div class="col-12 col-sm-3">
                            <div class="pay-method-card" data-method="oxxo" onclick="selectMethod('oxxo')">
                                <div class="pay-method-icon" style="background: linear-gradient(135deg,#dc0000,#ff4500);">
                                    <i class="bi bi-shop-window" style="font-size:1.8rem; color:#fff;"></i>
                                </div>
                                <div class="pay-method-label">OXXO Pay</div>
                                <div class="pay-method-sub">Paga en efectivo en OXXO</div>
                                <div class="mt-2">
                                    <span style="font-size:.75rem; color:#dc0000; font-weight:700;">Sin tarjeta ni internet</span>
                                </div>
                            </div>
                        </div>

                    </div><!-- /row métodos -->
                </div>

                <!-- ── Paso 2: Formulario (se muestra bajo la selección) ── -->
                <div id="stepForm" style="display:none;">

                    <!-- ─── TARJETA ─── -->
                    <div id="formCard" class="pay-form-section" style="display:none;">
                        <div class="pay-form-header" style="background:#1a1a2e;">
                            <i class="bi bi-credit-card-2-front-fill me-2"></i>
                            Datos de tu tarjeta
                        </div>
                        <div class="p-4">

                            <!-- Visual de la tarjeta -->
                            <div class="card-visual mb-4">
                                <div class="card-visual-inner" id="cardFlip">
                                    <!-- Frente -->
                                    <div class="card-visual-front">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <div style="font-size:1.6rem; filter: drop-shadow(0 1px 3px rgba(0,0,0,.4));">
                                                <i class="bi bi-sim-fill" style="color:rgba(255,255,255,.7);"></i>
                                            </div>
                                            <div id="cardBrandLogo" style="font-weight:900; font-size:1.1rem; color:#fff; letter-spacing:.05em;">
                                                ••••
                                            </div>
                                        </div>
                                        <div id="cardNumberDisplay" class="card-number-display">
                                            •••• •••• •••• ••••
                                        </div>
                                        <div class="d-flex justify-content-between align-items-end mt-3">
                                            <div>
                                                <div style="font-size:.6rem; color:rgba(255,255,255,.6); text-transform:uppercase; letter-spacing:.08em;">Titular</div>
                                                <div id="cardNameDisplay" style="font-size:.85rem; color:#fff; font-weight:600; letter-spacing:.06em;">NOMBRE APELLIDO</div>
                                            </div>
                                            <div>
                                                <div style="font-size:.6rem; color:rgba(255,255,255,.6); text-transform:uppercase; letter-spacing:.08em;">Vence</div>
                                                <div id="cardExpiryDisplay" style="font-size:.85rem; color:#fff; font-weight:600;">MM/AA</div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Reverso -->
                                    <div class="card-visual-back">
                                        <div class="card-mag-strip"></div>
                                        <div class="card-cvv-row">
                                            <div class="card-cvv-strip"></div>
                                            <div class="card-cvv-box">
                                                <div style="font-size:.6rem; color:#888; text-transform:uppercase; letter-spacing:.08em;">CVV</div>
                                                <div id="cardCvvDisplay" style="font-size:.95rem; font-weight:700; color:#333; letter-spacing:.2em;">•••</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Campos -->
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label" style="color: var(--verde-oscuro); font-weight:600; font-size:.85rem;">
                                        <i class="bi bi-credit-card me-1"></i>Número de Tarjeta
                                    </label>
                                    <input type="text" id="cardNumber" class="form-control"
                                           placeholder="0000 0000 0000 0000"
                                           maxlength="19" autocomplete="cc-number"
                                           oninput="formatCardNumber(this)">
                                </div>
                                <div class="col-12">
                                    <label class="form-label" style="color: var(--verde-oscuro); font-weight:600; font-size:.85rem;">
                                        <i class="bi bi-person me-1"></i>Nombre en la tarjeta
                                    </label>
                                    <input type="text" id="cardName" class="form-control"
                                           placeholder="Como aparece en la tarjeta"
                                           oninput="updateCardName(this)">
                                </div>
                                <div class="col-6">
                                    <label class="form-label" style="color: var(--verde-oscuro); font-weight:600; font-size:.85rem;">
                                        <i class="bi bi-calendar me-1"></i>Vencimiento
                                    </label>
                                    <input type="text" id="cardExpiry" class="form-control"
                                           placeholder="MM/AA" maxlength="5"
                                           oninput="formatExpiry(this)">
                                </div>
                                <div class="col-6">
                                    <label class="form-label" style="color: var(--verde-oscuro); font-weight:600; font-size:.85rem;">
                                        <i class="bi bi-lock me-1"></i>CVV
                                    </label>
                                    <input type="text" id="cardCvv" class="form-control"
                                           placeholder="•••" maxlength="4"
                                           onfocus="flipCard(true)" onblur="flipCard(false)"
                                           oninput="updateCvv(this)">
                                </div>
                            </div>

                            <button class="btn btn-primary w-100 mt-4 py-2 fw-bold"
                                    onclick="confirmPayment('card')"
                                    style="font-size:1rem; background: linear-gradient(135deg,#1a1a2e,#16213e) !important; border-color:#1a1a2e !important;">
                                <i class="bi bi-lock-fill me-2"></i>Pagar ${{ number_format($total, 2) }} MXN
                            </button>
                            <div class="text-center mt-2">
                                <small style="color: var(--texto-muted);">
                                    <i class="bi bi-shield-lock me-1"></i>Cifrado SSL de 256 bits. Tu información está segura.
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- ─── PAYPAL (Real SDK) ─── -->
                    <div id="formPaypal" class="pay-form-section" style="display:none;">
                        <div class="pay-form-header" style="background: linear-gradient(135deg,#003087,#009cde);">
                            <i class="bi bi-paypal me-2"></i>
                            Pagar con PayPal
                        </div>
                        <div class="p-4 text-center">

                            <div class="mb-3" style="font-size:3.5rem; color:#009cde;">
                                <i class="bi bi-paypal"></i>
                            </div>
                            <h6 class="fw-bold mb-1" style="color:#003087;">Pago Seguro con PayPal</h6>
                            <p style="color: var(--texto-muted); font-size:.88rem;">
                                Haz clic en el botón de PayPal para completar tu pago de forma segura.
                            </p>

                            <div class="p-3 rounded mb-4"
                                 style="background:#e8f4fc; border:1px solid #b3d9f0; text-align:left;">
                                <div class="d-flex justify-content-between mb-1" style="font-size:.88rem;">
                                    <span style="color:#003087;">Subtotal del pedido</span>
                                    <span style="color:#003087; font-weight:600;">${{ number_format($total, 2) }} MXN</span>
                                </div>
                                <hr style="border-color:#b3d9f0; margin:.6rem 0;">
                                <div class="d-flex justify-content-between fw-bold">
                                    <span style="color:#003087;">Total</span>
                                    <span style="color:#003087; font-size:1.05rem;">${{ number_format($total, 2) }} MXN</span>
                                </div>
                            </div>

                            <!-- Aquí el SDK de PayPal renderiza el botón oficial -->
                            <div id="paypal-button-container" class="mb-3"></div>

                            <!-- Mensaje de error PayPal -->
                            <div id="paypal-error-msg" class="alert alert-danger py-2" style="display:none; font-size:.88rem;"></div>

                            <div class="text-center mt-2">
                                <small style="color: var(--texto-muted);">
                                    <i class="bi bi-shield-check me-1" style="color:#009cde;"></i>
                                    Protección al comprador PayPal incluida
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- ─── STRIPE ─── -->
                    <div id="formStripe" class="pay-form-section" style="display:none;">
                        <div class="pay-form-header" style="background: linear-gradient(135deg,#635bff,#00d4ff);">
                            <i class="bi bi-credit-card me-2"></i>
                            Pagar con Stripe
                        </div>
                        <div class="p-4 text-center">
                            <div class="mb-3" style="font-size:3.2rem; color:#635bff;">
                                <i class="bi bi-credit-card-2-front"></i>
                            </div>
                            <h6 class="fw-bold mb-1" style="color:#343a40;">Pago con tarjeta vía Stripe</h6>
                            <p style="color: var(--texto-muted); font-size:.88rem;">
                                Al continuar serás redirigido a una página segura de Stripe.
                            </p>
                            <div class="p-3 rounded mb-4"
                                 style="background:#f3f2ff; border:1px solid #d8d6ff; text-align:left;">
                                <div class="d-flex justify-content-between fw-bold">
                                    <span>Total</span>
                                    <span>${{ number_format($total, 2) }} MXN</span>
                                </div>
                            </div>
                            <button class="btn btn-primary" onclick="startStripeCheckout()" style="background:#635bff; border-color:#635bff;">
                                Pagar con Stripe
                            </button>
                            <div id="stripe-error-msg" class="alert alert-danger py-2 mt-3" style="display:none; font-size:.88rem;"></div>
                        </div>
                    </div>

                    <!-- ─── OXXO ─── -->
                    <div id="formOxxo" class="pay-form-section" style="display:none;">
                        <div class="pay-form-header" style="background: linear-gradient(135deg,#dc0000,#ff4500);">
                            <i class="bi bi-shop-window me-2"></i>
                            Pago en OXXO
                        </div>
                        <div class="p-4">

                            <div class="d-flex align-items-center gap-3 mb-4 p-3 rounded"
                                 style="background:#fff5f5; border:2px solid #dc0000;">
                                <!-- Logo OXXO simulado -->
                                <div class="oxxo-logo-badge">
                                    <span class="oxxo-logo-text">OXXO</span>
                                </div>
                                <div>
                                    <div class="fw-bold" style="color:#dc0000; font-size:.95rem;">OXXO Pay</div>
                                    <div style="color: var(--texto-muted); font-size:.8rem;">
                                        Paga en efectivo en cualquier tienda OXXO del país
                                    </div>
                                </div>
                            </div>

                            <!-- Referencia generada -->
                            <div id="oxxoReferenceBlock" style="display:none;">
                                <div class="text-center mb-3">
                                    <div style="font-size:.8rem; color: var(--texto-muted); text-transform:uppercase; letter-spacing:.08em; margin-bottom:.3rem;">
                                        Tu referencia de pago
                                    </div>
                                    <div id="oxxoReference"
                                         class="oxxo-reference-number">
                                        <!-- se llena por JS -->
                                    </div>
                                    <div class="oxxo-barcode mt-2" id="oxxoBarcode"></div>
                                    <small style="color: var(--texto-muted);">
                                        <i class="bi bi-clock me-1"></i>Válida por <strong>72 horas</strong>
                                    </small>
                                </div>

                                <div class="p-3 rounded mb-3"
                                     style="background:#fff5f5; border:1px solid #ffc0c0;">
                                    <div class="fw-bold mb-2" style="color:#dc0000; font-size:.85rem;">
                                        <i class="bi bi-list-ol me-1"></i>Instrucciones de pago:
                                    </div>
                                    <ol style="color: var(--texto-oscuro); font-size:.85rem; margin:0; padding-left:1.2rem;">
                                        <li class="mb-1">Ve a cualquier tienda OXXO</li>
                                        <li class="mb-1">Dile al cajero que harás un pago <strong>OXXO Pay</strong></li>
                                        <li class="mb-1">Proporciona el número de referencia o muestra el código de barras</li>
                                        <li class="mb-1">Paga en efectivo: <strong>${{ number_format($total, 2) }} MXN</strong></li>
                                        <li>Guarda tu comprobante de pago</li>
                                    </ol>
                                </div>

                                <div class="p-3 rounded mb-4"
                                     style="background: var(--verde-suave); border:1px solid var(--verde-claro);">
                                    <small style="color: var(--verde-oscuro);">
                                        <i class="bi bi-info-circle me-1"></i>
                                        Recibirás una confirmación por correo electrónico en un plazo de <strong>1 hora</strong> después de realizar tu pago.
                                    </small>
                                </div>

                                <button class="btn btn-primary w-100 py-2 fw-bold"
                                        onclick="confirmPayment('oxxo')"
                                        style="font-size:1rem; background: linear-gradient(135deg,#dc0000,#ff4500) !important; border-color:#dc0000 !important;">
                                    <i class="bi bi-check-circle me-2"></i>Confirmar — Pagaré en OXXO
                                </button>
                            </div>

                            <!-- Botón generar referencia -->
                            <div id="oxxoGenerateBlock">
                                <div class="mb-3">
                                    <label class="form-label" style="color: var(--verde-oscuro); font-weight:600; font-size:.85rem;">
                                        <i class="bi bi-envelope me-1"></i>Correo para recibir la referencia
                                    </label>
                                    <input type="email" id="oxxoEmail" class="form-control"
                                           placeholder="tucorreo@ejemplo.com">
                                </div>
                                <div class="d-flex justify-content-between align-items-center p-3 rounded mb-4"
                                     style="background: var(--beige-claro); border:1px solid var(--beige-medio);">
                                    <span style="color: var(--texto-oscuro); font-weight:600;">Total a pagar en OXXO:</span>
                                    <span style="color:#dc0000; font-weight:800; font-size:1.1rem;">
                                        ${{ number_format($total, 2) }} MXN
                                    </span>
                                </div>
                                <button class="btn w-100 py-2 fw-bold"
                                        onclick="generateOxxoReference()"
                                        style="background: linear-gradient(135deg,#dc0000,#ff4500); color:#fff; border:none; font-size:1rem; border-radius:.6rem;">
                                    <i class="bi bi-upc-scan me-2"></i>Generar Referencia OXXO
                                </button>
                            </div>

                        </div>
                    </div>

                    <!-- Volver a métodos -->
                    <div class="px-4 pb-4">
                        <button class="btn btn-sm btn-outline-secondary w-100" onclick="backToMethods()">
                            <i class="bi bi-arrow-left me-1"></i>Elegir otro método de pago
                        </button>
                    </div>

                </div><!-- /stepForm -->

                <!-- ── Paso 3: Éxito ── -->
                <div id="stepSuccess" style="display:none;" class="p-5 text-center">
                    <div style="font-size:5rem; animation: popIn .5s ease;" class="mb-3">
                        <i class="bi bi-patch-check-fill" style="color: var(--verde-medio);"></i>
                    </div>
                    <h4 class="fw-bold mb-2" style="color: var(--verde-oscuro);">¡Pago Procesado!</h4>
                    <p style="color: var(--texto-muted);" id="successMessage">
                        Tu pago ha sido procesado exitosamente.
                    </p>
                    <div class="p-3 rounded mb-4 d-inline-block"
                         style="background: var(--verde-suave); border:1px solid var(--verde-claro);">
                        <small style="color: var(--verde-oscuro);">
                            <i class="bi bi-envelope-check me-1"></i>
                            Se ha enviado un comprobante a tu correo electrónico
                        </small>
                    </div>
                    <div class="d-grid gap-2" style="max-width:320px; margin:0 auto;">
                        <button id="btnTicketLarge" onclick="printReceiptLarge()" class="btn btn-success" style="display:none; border-radius: 8px; font-weight: 600;">
                            <i class="bi bi-printer-fill me-2"></i>Imprimir Ticket Grande
                        </button>
                        <button id="btnTicketReceipt" onclick="printReceipt()" class="btn btn-success" style="display:none; border-radius: 8px; font-weight: 600;">
                            <i class="bi bi-receipt me-2"></i>Imprimir Comprobante
                        </button>
                        <button id="btnReprintTicket" onclick="printReceipt()" class="btn btn-outline-success" style="display:none; border-radius: 8px; border-width: 2px; font-weight: 600;">
                            <i class="bi bi-printer me-2"></i>Imprimir Ticket Pequeño
                        </button>
                        <button class="btn btn-primary" data-bs-dismiss="modal"
                                onclick="window.location.reload()">
                            <i class="bi bi-house me-2"></i>Volver al inicio
                        </button>
                    </div>
                </div>

            </div><!-- /modal-body -->

        </div>
    </div>
</div>
<!-- /Modal Pago -->

@endsection

@push('styles')
<style>
    /* ── Tarjetas de método de pago ── */
    .pay-method-card {
        border: 2px solid var(--beige-medio);
        border-radius: .85rem;
        padding: 1.1rem .9rem 1rem;
        text-align: center;
        cursor: pointer;
        transition: transform .18s, border-color .18s, box-shadow .18s;
        background: var(--beige-blanco);
        height: 100%;
    }
    .pay-method-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(0,0,0,.12);
        border-color: var(--verde-claro);
    }
    .pay-method-card.selected {
        border-color: var(--verde-medio);
        box-shadow: 0 0 0 3px rgba(74,140,98,.2);
    }
    .pay-method-icon {
        width: 60px; height: 60px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto .7rem;
        box-shadow: 0 4px 12px rgba(0,0,0,.2);
    }
    .pay-method-label {
        font-weight: 700;
        font-size: .88rem;
        color: var(--texto-oscuro);
        margin-bottom: .15rem;
    }
    .pay-method-sub {
        font-size: .75rem;
        color: var(--texto-muted);
    }
    .pay-method-logos { display: flex; justify-content: center; gap: .3rem; flex-wrap: wrap; }
    .card-brand-badge {
        font-size: .6rem; font-weight: 800;
        padding: .15rem .35rem;
        border-radius: .25rem;
        letter-spacing: .04em;
    }

    /* ── Sección de formulario ── */
    .pay-form-header {
        color: #fff;
        font-weight: 600;
        padding: .75rem 1.25rem;
        font-size: .95rem;
    }

    /* ── Tarjeta visual 3D ── */
    .card-visual {
        perspective: 1000px;
        height: 175px;
    }
    .card-visual-inner {
        position: relative;
        width: 100%;
        height: 100%;
        transform-style: preserve-3d;
        transition: transform .5s ease;
        border-radius: 14px;
    }
    .card-visual-inner.flipped { transform: rotateY(180deg); }
    .card-visual-front,
    .card-visual-back {
        position: absolute; inset: 0;
        backface-visibility: hidden;
        border-radius: 14px;
        padding: 1.2rem 1.4rem;
        box-shadow: 0 8px 30px rgba(0,0,0,.25);
        background: linear-gradient(135deg,#1a1a2e 0%,#16213e 50%,#0f3460 100%);
    }
    .card-visual-back {
        transform: rotateY(180deg);
        background: linear-gradient(135deg,#2a2a3e 0%,#1a1a2e 100%);
    }
    .card-number-display {
        font-size: 1.25rem;
        letter-spacing: .18em;
        color: #fff;
        font-family: 'Courier New', monospace;
        text-shadow: 0 1px 4px rgba(0,0,0,.4);
        margin-top: .4rem;
    }
    .card-mag-strip {
        height: 42px;
        background: #111;
        margin: 1.2rem -1.4rem .8rem;
        box-shadow: 0 2px 6px rgba(0,0,0,.4);
    }
    .card-cvv-row {
        display: flex;
        align-items: center;
        gap: .8rem;
    }
    .card-cvv-strip {
        flex: 1;
        height: 36px;
        background: repeating-linear-gradient(90deg,#eee 0px,#eee 8px,#ddd 8px,#ddd 16px);
        border-radius: 4px;
    }
    .card-cvv-box {
        background: #fff;
        border-radius: 6px;
        padding: .35rem .7rem;
        text-align: center;
        min-width: 60px;
        box-shadow: 0 2px 6px rgba(0,0,0,.15);
    }

    /* ── OXXO ── */
    .oxxo-logo-badge {
        background: linear-gradient(135deg,#dc0000,#ff4500);
        border-radius: .5rem;
        padding: .4rem .9rem;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .oxxo-logo-text {
        color: #fff;
        font-weight: 900;
        font-size: 1.1rem;
        letter-spacing: .1em;
        font-style: italic;
    }
    .oxxo-reference-number {
        font-family: 'Courier New', monospace;
        font-size: 1.3rem;
        font-weight: 800;
        letter-spacing: .18em;
        color: #dc0000;
        background: #fff5f5;
        border: 2px dashed #dc0000;
        border-radius: .6rem;
        padding: .6rem 1rem;
        display: inline-block;
        word-break: break-all;
    }
    .oxxo-barcode {
        height: 48px;
        background: repeating-linear-gradient(
            90deg,
            #111 0px, #111 2px,
            #fff 2px, #fff 4px,
            #111 4px, #111 7px,
            #fff 7px, #fff 9px,
            #111 9px, #111 11px,
            #fff 11px, #fff 15px,
            #111 15px, #111 17px,
            #fff 17px, #fff 19px,
            #111 19px, #111 22px,
            #fff 22px, #fff 25px,
            #111 25px, #111 27px,
            #fff 27px, #fff 30px
        );
        border-radius: 4px;
        max-width: 260px;
        margin: .5rem auto;
        opacity: .85;
    }

    /* ── Animación éxito ── */
    @keyframes popIn {
        0%   { transform: scale(.4); opacity:0; }
        70%  { transform: scale(1.15); }
        100% { transform: scale(1); opacity:1; }
    }

    /* ── Tabla ── */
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// ── Botones + y - para cantidad ─────────────────────────────
document.querySelectorAll('.qty-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        const form   = btn.closest('form');
        const input  = form.querySelector('.qty-input');
        let   val    = parseInt(input.value) || 1;
        const action = btn.dataset.action;

        if (action === 'plus'  && val < 99) val++;
        if (action === 'minus' && val > 1)  val--;

        input.value = val;
        form.submit();
    });
});

// ══════════════════════════════════════════════
//  LÓGICA DEL MODAL DE PAGO
// ══════════════════════════════════════════════

// Resetear el modal al cerrarlo
document.getElementById('paymentModal').addEventListener('hidden.bs.modal', function () {
    backToMethods();
    // limpiar campos
    ['cardNumber','cardName','cardExpiry','cardCvv','paypalEmail','oxxoEmail'].forEach(function(id) {
        var el = document.getElementById(id);
        if (el) el.value = '';
    });
    document.getElementById('cardNumberDisplay').textContent  = '•••• •••• •••• ••••';
    document.getElementById('cardNameDisplay').textContent    = 'NOMBRE APELLIDO';
    document.getElementById('cardExpiryDisplay').textContent  = 'MM/AA';
    document.getElementById('cardCvvDisplay').textContent     = '•••';
    document.getElementById('cardBrandLogo').textContent      = '••••';
    flipCard(false);
    // oxxo
    document.getElementById('oxxoGenerateBlock').style.display = 'block';
    document.getElementById('oxxoReferenceBlock').style.display = 'none';
    document.getElementById('stepSuccess').style.display = 'none';
});

// ── Seleccionar método de pago ──────────────────────────────
function selectMethod(method) {
    // Marcar tarjeta activa
    document.querySelectorAll('.pay-method-card').forEach(function(c) {
        c.classList.toggle('selected', c.dataset.method === method);
    });

    // Ocultar todos los forms
    ['formCard','formPaypal','formStripe','formOxxo'].forEach(function(id) {
        document.getElementById(id).style.display = 'none';
    });

    // Mostrar el form correspondiente
    var map = { card:'formCard', paypal:'formPaypal', stripe:'formStripe', oxxo:'formOxxo' };
    if (map[method]) {
        document.getElementById(map[method]).style.display = 'block';
    }

    document.getElementById('stepMethod').style.display = 'none';
    document.getElementById('stepForm').style.display   = 'block';
}

// ── Volver a elegir método ──────────────────────────────────
function backToMethods() {
    document.getElementById('stepForm').style.display    = 'none';
    document.getElementById('stepSuccess').style.display = 'none';
    document.getElementById('stepMethod').style.display  = 'block';
    document.querySelectorAll('.pay-method-card').forEach(function(c) {
        c.classList.remove('selected');
    });
}

// ── Confirmar pago ──────────────────────────────────────────
function confirmPayment(method) {
    var messages = {
        card:   'Tu pago con tarjeta ha sido procesado correctamente. ¡Gracias por tu compra!',
        paypal: 'Tu pago vía PayPal fue completado. Recibirás un correo de confirmación.',
        stripe: 'Tu pago con Stripe fue completado exitosamente.',
        oxxo:   'Tu referencia OXXO ha sido registrada. Tienes 72 horas para pagar en tienda.'
    };

    document.getElementById('successMessage').textContent = messages[method] || messages.card;
    document.getElementById('stepForm').style.display    = 'none';
    document.getElementById('stepSuccess').style.display = 'block';
}

// ── Generar referencia OXXO ─────────────────────────────────
function generateOxxoReference() {
    var email = document.getElementById('oxxoEmail').value.trim();
    if (!email) {
        document.getElementById('oxxoEmail').focus();
        document.getElementById('oxxoEmail').classList.add('is-invalid');
        setTimeout(function() {
            document.getElementById('oxxoEmail').classList.remove('is-invalid');
        }, 2000);
        return;
    }

    // Generar referencia de 18 dígitos
    var ref = '';
    for (var i = 0; i < 18; i++) {
        if (i > 0 && i % 6 === 0) ref += ' ';
        ref += Math.floor(Math.random() * 10);
    }
    document.getElementById('oxxoReference').textContent = ref;
    document.getElementById('oxxoGenerateBlock').style.display = 'none';
    document.getElementById('oxxoReferenceBlock').style.display = 'block';
}

// ══════════════════════════════════════════════
//  TARJETA VISUAL — Funciones de actualización
// ══════════════════════════════════════════════

// Formatear número de tarjeta (grupos de 4)
function formatCardNumber(input) {
    var raw    = input.value.replace(/\D/g, '').substring(0, 16);
    var groups = raw.match(/.{1,4}/g) || [];
    input.value = groups.join(' ');

    // Mostrar en la tarjeta visual
    var display = raw.padEnd(16, '•');
    var parts   = display.match(/.{1,4}/g) || ['••••','••••','••••','••••'];
    document.getElementById('cardNumberDisplay').textContent = parts.join(' ');

    // Detectar marca
    var brand = '••••';
    if (/^4/.test(raw))          brand = 'VISA';
    else if (/^5[1-5]/.test(raw) || /^2[2-7]/.test(raw)) brand = 'MASTERCARD';
    else if (/^3[47]/.test(raw)) brand = 'AMEX';
    document.getElementById('cardBrandLogo').textContent = brand;
}

// Actualizar nombre en la tarjeta visual
function updateCardName(input) {
    var val = input.value.toUpperCase().trim() || 'NOMBRE APELLIDO';
    document.getElementById('cardNameDisplay').textContent = val.substring(0, 26);
}

// Formatear vencimiento MM/AA
function formatExpiry(input) {
    var raw = input.value.replace(/\D/g, '').substring(0, 4);
    if (raw.length >= 3) {
        input.value = raw.substring(0,2) + '/' + raw.substring(2);
    } else {
        input.value = raw;
    }
    var display = input.value || 'MM/AA';
    document.getElementById('cardExpiryDisplay').textContent = display;
}

// Actualizar CVV en reverso de la tarjeta
function updateCvv(input) {
    var val = input.value.replace(/\D/g, '').substring(0, 4);
    input.value = val;
    document.getElementById('cardCvvDisplay').textContent = val || '•••';
}

// Voltear tarjeta al hacer foco en CVV
function flipCard(flip) {
    var inner = document.getElementById('cardFlip');
    if (inner) inner.classList.toggle('flipped', flip);
}

// ── Imprimir ticket manual ─────────────────────────────────
function printReceipt() {
    if (window.lastTicketUrl) {
        window.open(window.lastTicketUrl, '_blank', 'width=400,height=600');
    }
}
function printReceiptLarge() {
    if (window.lastTicketUrlLarge) {
        window.open(window.lastTicketUrlLarge, '_blank', 'width=600,height=800');
    }
}

function startStripeCheckout() {
    var errorDiv = document.getElementById('stripe-error-msg');
    if (errorDiv) { errorDiv.style.display = 'none'; }
    fetch('{{ route("stripe.create") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(function(res){ return res.json(); })
    .then(function(data){
        if (data && data.url) {
            window.location.href = data.url;
        } else {
            if (errorDiv) {
                errorDiv.textContent = data.error || 'No se pudo iniciar el pago con Stripe.';
                errorDiv.style.display = 'block';
            }
        }
    })
    .catch(function(){
        if (errorDiv) {
            errorDiv.textContent = 'Error de red al iniciar Stripe.';
            errorDiv.style.display = 'block';
        }
    });
}
</script>

{{-- ══════════════════════════════════
     PayPal JS SDK + botón real
══════════════════════════════════ --}}
<script src="https://www.paypal.com/sdk/js?client-id={{ env('PAYPAL_SANDBOX_CLIENT_ID') }}&currency=MXN" data-sdk-integration-source="button-factory"></script>
<script>
(function () {
    var paypalRendered = false;

    // Se llama cuando el usuario selecciona "paypal" en el modal
    window.initPaypalButton = function () {
        if (paypalRendered) return;
        paypalRendered = true;

        var errorDiv = document.getElementById('paypal-error-msg');
        errorDiv.style.display = 'none';

        paypal.Buttons({
            style: {
                layout : 'vertical',
                color  : 'blue',
                shape  : 'rect',
                label  : 'pay',
                height : 45,
            },

            // 1. Crear la orden en el backend
            createOrder: function () {
                return fetch('{{ route("paypal.create") }}', {
                    method : 'POST',
                    headers: {
                        'Content-Type' : 'application/json',
                        'X-CSRF-TOKEN' : '{{ csrf_token() }}',
                    },
                    body: JSON.stringify({
                        amount  : '{{ number_format($total, 2, ".", "") }}',
                        currency: 'MXN',
                    }),
                })
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    if (data.error) {
                        errorDiv.textContent = data.error;
                        errorDiv.style.display = 'block';
                        throw new Error(data.error);
                    }
                    return data.id;
                });
            },

            // 2. Capturar cuando el usuario aprueba en PayPal
            onApprove: function (data) {
                return fetch('{{ route("paypal.capture") }}', {
                    method : 'POST',
                    headers: {
                        'Content-Type' : 'application/json',
                        'X-CSRF-TOKEN' : '{{ csrf_token() }}',
                    },
                    body: JSON.stringify({ orderID: data.orderID }),
                })
                .then(function (res) { return res.json(); })
                .then(function (result) {
                    if (result.status === 'COMPLETED') {
                        // Mostrar pantalla de éxito del modal
                        document.getElementById('successMessage').textContent =
                            '¡Tu pago con PayPal fue completado exitosamente! Recibirás un correo de confirmación.';
                        document.getElementById('stepForm').style.display    = 'none';
                        document.getElementById('stepSuccess').style.display = 'block';

                        // Check if a ticket URL was returned
                        if (result.ticket_url) {
                            // Guardo la URL en una variable global para el botón
                            window.lastTicketUrl = result.ticket_url;

                            // Muestro el botón "Imprimir Ticket Pequeño"
                            var btnPrint = document.getElementById('btnReprintTicket');
                            if (btnPrint) btnPrint.style.display = 'block';
                            var btnReceipt = document.getElementById('btnTicketReceipt');
                            if (btnReceipt) btnReceipt.style.display = 'block';
                        }

                        if (result.ticket_url_large) {
                            window.lastTicketUrlLarge = result.ticket_url_large;

                            // Muestro el botón "Imprimir Ticket Grande"
                            var btnLarge = document.getElementById('btnTicketLarge');
                            if (btnLarge) btnLarge.style.display = 'block';

                            // Abrir automáticamente el ticket grande tras un breve retraso
                            setTimeout(function() {
                                window.open(result.ticket_url_large, '_blank', 'width=600,height=800');
                            }, 500);
                        }
                    } else {
                        errorDiv.textContent = result.error || 'Ocurrió un error al capturar el pago.';
                        errorDiv.style.display = 'block';
                    }
                });
            },

            onError: function (err) {
                console.error('PayPal error:', err);
                errorDiv.textContent = 'Ocurrió un error con PayPal. Intenta de nuevo.';
                errorDiv.style.display = 'block';
            },

            onCancel: function () {
                errorDiv.textContent = 'Cancelaste el pago. Puedes intentarlo de nuevo.';
                errorDiv.style.display = 'block';
            },
        }).render('#paypal-button-container');
    };

    // Detectar cuándo se selecciona el método PayPal para inicializar el botón
    var origSelectMethod = window.selectMethod;
    window.selectMethod = function (method) {
        origSelectMethod(method);
        if (method === 'paypal') {
            window.initPaypalButton();
        }
    };
})();
</script>
@if (session('ticket_url'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    var modalEl = document.getElementById('paymentModal');
    var modal = (window.bootstrap && window.bootstrap.Modal)
        ? new bootstrap.Modal(modalEl)
        : null;
    window.lastTicketUrl = "{{ session('ticket_url') }}";
    window.lastTicketUrlLarge = "{{ session('ticket_url_large') }}";
    document.getElementById('successMessage').textContent =
        '¡Tu pago con Stripe fue completado exitosamente! Recibirás un correo de confirmación.';
    document.getElementById('stepMethod').style.display = 'none';
    document.getElementById('stepForm').style.display = 'none';
    document.getElementById('stepSuccess').style.display = 'block';
    var btnPrint = document.getElementById('btnReprintTicket'); if (btnPrint) btnPrint.style.display = 'block';
    var btnReceipt = document.getElementById('btnTicketReceipt'); if (btnReceipt) btnReceipt.style.display = 'block';
    var btnLarge = document.getElementById('btnTicketLarge'); if (btnLarge) btnLarge.style.display = 'block';
    if (modal) {
        modal.show();
    } else {
        modalEl.classList.add('show');
        modalEl.style.display = 'block';
        modalEl.removeAttribute('aria-hidden');
    }
    setTimeout(function() {
        if (window.lastTicketUrlLarge) {
            window.open(window.lastTicketUrlLarge, '_blank', 'width=600,height=800');
        } else if (window.lastTicketUrl) {
            window.open(window.lastTicketUrl, '_blank', 'width=400,height=600');
        }
    }, 500);
});
</script>
@endif
@endpush

