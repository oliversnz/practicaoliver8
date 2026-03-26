@extends('components.layout')

@section('title', 'Historial de Tickets')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col">
        <h2 class="h3 mb-0" style="color: var(--verde-oscuro);">
            <i class="bi bi-receipt me-2"></i>Historial de Tickets
        </h2>
        <p class="text-muted mb-0">Listado de todas las ventas y comprobantes generados.</p>
    </div>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="min-width: 800px;">
                <thead style="background-color: var(--beige-blanco);">
                    <tr>
                        <th class="border-0 px-4 py-3" style="color: var(--verde-oscuro); font-weight: 600;">Folio</th>
                        <th class="border-0 px-4 py-3" style="color: var(--verde-oscuro); font-weight: 600;">Fecha</th>
                        <th class="border-0 px-4 py-3" style="color: var(--verde-oscuro); font-weight: 600;">Cliente</th>
                        <th class="border-0 px-4 py-3" style="color: var(--verde-oscuro); font-weight: 600;">Total</th>
                        <th class="border-0 px-4 py-3" style="color: var(--verde-oscuro); font-weight: 600;">Artículos</th>
                        <th class="border-0 px-4 py-3 text-end" style="color: var(--verde-oscuro); font-weight: 600;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets as $ticket)
                        <tr>
                            <td class="px-4 py-3">
                                <span class="badge bg-light text-dark font-monospace py-2 px-2" style="border: 1px solid #dee2e6;">
                                    {{ $ticket->folio }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-muted">
                                {{ $ticket->created_at->format('d M, Y - H:i') }}
                            </td>
                            <td class="px-4 py-3 fw-bold" style="color: var(--texto-oscuro);">
                                {{ $ticket->cliente }}
                            </td>
                            <td class="px-4 py-3" style="color: var(--verde-medio); font-weight: 600;">
                                ${{ number_format($ticket->total, 2) }}
                            </td>
                            <td class="px-4 py-3 text-muted">
                                @if(is_array($ticket->items))
                                    {{ count($ticket->items) }} producto(s)
                                @else
                                    0 productos
                                @endif
                            </td>
                            <td class="px-4 py-3 text-end">
                                <a href="{{ $ticket->pdf_url }}" target="_blank" class="btn btn-sm btn-outline-primary" style="border-radius: 8px;">
                                    <i class="bi bi-printer me-1"></i> Reimprimir
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-5 text-center text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-3" style="color: #dee2e6;"></i>
                                No hay tickets generados todavía.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($tickets->hasPages())
        <div class="card-footer bg-white border-top-0 px-4 py-3">
            {{ $tickets->links() }}
        </div>
    @endif
</div>
@endsection
