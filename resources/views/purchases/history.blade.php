@extends('layouts.app')

@section('content')
<div class="container">

    {{-- ══ Encabezado ══ --}}
    <div class="row mb-4 align-items-center">
        <div class="col">
            <h2 class="h3 mb-1 fw-bold" style="color: var(--verde-oscuro);">
                <i class="bi bi-bag-check-fill me-2"></i>Historial de Compras
            </h2>
            <p class="text-muted mb-0">Todas tus compras realizadas exitosamente con PayPal o Stripe.</p>
        </div>
        <div class="col-auto">
            <a href="{{ route('home') }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Volver al inicio
            </a>
        </div>
    </div>

    @if($tickets->count() > 0)

        {{-- ══ Resumen estadístico ══ --}}
        @php
            $grandTotal  = $tickets->sum('total');
            $orderCount  = $tickets->total(); // total paginado
        @endphp
        <div class="row g-3 mb-4">
            <div class="col-12 col-sm-6 col-md-3">
                <div class="card text-center h-100" style="border-left: 4px solid var(--verde-medio);">
                    <div class="card-body py-3">
                        <div class="h1 mb-1 fw-bold" style="color: var(--verde-medio);">{{ $orderCount }}</div>
                        <div class="text-muted small">Compras totales</div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <div class="card text-center h-100" style="border-left: 4px solid var(--verde-claro);">
                    <div class="card-body py-3">
                        <div class="h1 mb-1 fw-bold" style="color: var(--verde-medio);">${{ number_format($grandTotal, 2) }}</div>
                        <div class="text-muted small">Total gastado (esta página)</div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <div class="card text-center h-100" style="border-left: 4px solid var(--beige-oscuro);">
                    <div class="card-body py-3">
                        <div class="h1 mb-1 fw-bold" style="color: var(--verde-medio);">
                            <i class="bi bi-paypal" style="font-size: 2rem;"></i>
                        </div>
                        <div class="text-muted small">Pagado con PayPal</div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <div class="card text-center h-100" style="border-left: 4px solid #635bff;">
                    <div class="card-body py-3">
                        <div class="h1 mb-1 fw-bold" style="color: var(--verde-medio);">
                            <i class="bi bi-credit-card" style="font-size: 2rem; color:#635bff;"></i>
                        </div>
                        <div class="text-muted small">Pagado con Stripe</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ══ Tabla de compras ══ --}}
        <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="bi bi-clock-history"></i>
                <span>Detalle de órdenes</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="px-4 py-3">Folio</th>
                                <th class="px-4 py-3">Fecha</th>
                                <th class="px-4 py-3">Artículos comprados</th>
                                <th class="px-4 py-3 text-end">Total</th>
                                <th class="px-4 py-3 text-center">Ticket</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tickets as $ticket)
                            <tr>
                                {{-- Folio --}}
                                <td class="px-4 py-3">
                                    <span class="badge bg-light text-dark font-monospace py-2 px-3"
                                          style="border: 1px solid var(--beige-medio); font-size: 0.82rem;">
                                        {{ $ticket->folio }}
                                    </span>
                                </td>

                                {{-- Fecha --}}
                                <td class="px-4 py-3 text-muted" style="white-space: nowrap;">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    {{ $ticket->created_at->format('d M, Y') }}
                                    <small class="d-block" style="font-size:0.78rem;">
                                        {{ $ticket->created_at->format('H:i') }} hrs
                                    </small>
                                </td>

                                {{-- Artículos --}}
                                <td class="px-4 py-3">
                                    @if(is_array($ticket->items) && count($ticket->items) > 0)
                                        <ul class="list-unstyled mb-0">
                                            @foreach($ticket->items as $item)
                                            <li class="d-flex align-items-center gap-2 mb-1">
                                                <span class="badge rounded-pill"
                                                      style="background: var(--verde-suave); color: var(--verde-oscuro); border: 1px solid var(--verde-claro); font-size: 0.75rem;">
                                                    x{{ $item['quantity'] }}
                                                </span>
                                                <span style="font-size: 0.9rem; color: var(--texto-oscuro);">
                                                    {{ $item['name'] }}
                                                </span>
                                                <small class="ms-auto text-muted">${{ number_format($item['subtotal'], 2) }}</small>
                                            </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <span class="text-muted small">Sin detalle</span>
                                    @endif
                                </td>

                                {{-- Total --}}
                                <td class="px-4 py-3 text-end fw-bold" style="color: var(--verde-medio); white-space: nowrap;">
                                    ${{ number_format($ticket->total, 2) }}
                                </td>

                                {{-- Acciones --}}
                                <td class="px-4 py-3 text-center">
                                    <a href="{{ $ticket->pdf_url }}" target="_blank"
                                       class="btn btn-sm btn-outline-primary"
                                       style="border-radius: 8px;" title="Ver / Reimprimir ticket">
                                        <i class="bi bi-receipt me-1"></i>Ticket
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Paginación --}}
            @if($tickets->hasPages())
                <div class="card-footer bg-white border-top-0 px-4 py-3">
                    {{ $tickets->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>

    @else

        {{-- ══ Estado vacío ══ --}}
        <div class="card border-0 shadow-sm text-center py-5" style="border-radius: 12px;">
            <div class="card-body py-5">
                <div style="font-size: 5rem; color: var(--beige-oscuro);">
                    <i class="bi bi-bag-x"></i>
                </div>
                <h4 class="mt-3 mb-2 fw-bold" style="color: var(--verde-oscuro);">
                    Aún no tienes compras realizadas
                </h4>
                <p class="text-muted mb-4">
                    Cuando realices una compra exitosa con PayPal o Stripe, aparecerá aquí tu historial.
                </p>
                <a href="{{ route('home') }}" class="btn btn-primary px-4">
                    <i class="bi bi-bag-heart me-2"></i>Explorar productos
                </a>
            </div>
        </div>

    @endif

</div>
@endsection
