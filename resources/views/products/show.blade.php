@extends('layouts.app')

@section('content')
<div class="container">
    @if(session('comment_success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('comment_success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="row g-0">
                    <div class="col-3 p-3">
                        <div class="d-grid gap-2">
                            <a href="{{ $product->hasImage() ? asset('storage/' . $product->image) : '#' }}" target="_blank">
                                <div class="border rounded overflow-hidden" style="height:62px;">
                                    @if($product->hasImage())
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="" style="width:100%; height:100%; object-fit:cover;">
                                    @else
                                        <div class="d-flex align-items-center justify-content-center" style="height:62px; background: var(--verde-suave); color: var(--verde-oscuro);">IMG</div>
                                    @endif
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-9 p-3">
                        @if ($product->hasImage())
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-100 rounded" style="height:340px; object-fit:cover;">
                        @else
                            <div class="d-flex align-items-center justify-content-center rounded" style="height:340px; background: var(--verde-suave);">
                                <i class="bi bi-image" style="font-size:3rem; color: var(--verde-claro);"></i>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <span style="font-weight:700;">{{ $product->name }}</span>
                        <div class="mt-1">
                            @for($i=1; $i<=5; $i++)
                                <i class="bi {{ $i <= $avgRating ? 'bi-star-fill' : 'bi-star' }}" style="color:#f1c40f;"></i>
                            @endfor
                            <small class="text-muted ms-1">({{ $commentsCount }})</small>
                        </div>
                    </div>
                    <div class="h4 mb-0" style="color: var(--verde-medio);">${{ number_format($product->price, 2) }}</div>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-3">{{ $product->description }}</p>
                    @auth
                        <form action="{{ route('cart.add', $product) }}" method="POST" class="row g-2 align-items-end mb-4" style="max-width:420px;">
                            @csrf
                            <div class="col-4">
                                <label class="form-label">Cantidad</label>
                                <input type="number" name="quantity" class="form-control" value="1" min="1" max="99">
                            </div>
                            <div class="col-8">
                                <button class="btn btn-primary w-100"><i class="bi bi-cart-plus me-1"></i>Agregar al carrito</button>
                            </div>
                        </form>
                    @endauth
                    <div class="d-flex gap-2">
                        <a href="#comment-form" class="btn btn-outline-secondary"><i class="bi bi-chat-dots me-1"></i>Escribir comentario</a>
                        <a href="{{ route('welcome') }}" class="btn btn-link">Volver al catálogo</a>
                    </div>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-header d-flex align-items-center gap-2">
                    <i class="bi bi-chat-dots"></i>
                    <span>Opiniones</span>
                </div>
                <div class="card-body">
                    @auth
                        <form id="comment-form" action="{{ route('comments.store', $product) }}" method="POST" enctype="multipart/form-data" class="mb-4">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Calificación (opcional)</label>
                                <select class="form-select" name="rating">
                                    <option value="">Sin calificar</option>
                                    @for($i=1;$i<=5;$i++)
                                        <option value="{{ $i }}">{{ $i }} / 5</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tu comentario</label>
                                <textarea class="form-control @error('content') is-invalid @enderror" name="content" rows="3" required placeholder="Escribe qué tal la calidad...">{{ old('content') }}</textarea>
                                @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Foto (opcional)</label>
                                <input type="file" class="form-control @error('image') is-invalid @enderror" name="image" accept="image/*">
                                @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <button class="btn btn-primary"><i class="bi bi-send me-1"></i>Publicar</button>
                        </form>
                    @else
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-1"></i>
                            Inicia sesión para dejar tu opinión.
                        </div>
                    @endauth

                    @forelse ($comments as $c)
                        <div class="d-flex gap-3 pb-3 mb-3" style="border-bottom:1px solid var(--beige-medio);">
                            <div>
                                <div class="rounded-circle d-flex align-items-center justify-content-center"
                                     style="width:42px; height:42px; background: var(--verde-suave); color: var(--verde-oscuro); font-weight:700;">
                                    {{ $c->user ? strtoupper(substr($c->user->name,0,1)) : 'U' }}
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between">
                                    <div class="fw-bold" style="color: var(--verde-oscuro);">
                                        {{ $c->user->name ?? 'Usuario' }}
                                        @if($c->rating)
                                            <span class="ms-2 text-muted">({{ $c->rating }}/5)</span>
                                        @endif
                                    </div>
                                    <small class="text-muted">{{ $c->created_at->diffForHumans() }}</small>
                                </div>
                                <div class="mt-1" style="color: var(--texto-oscuro);">{{ $c->content }}</div>
                                @if($c->image)
                                    <div class="mt-2">
                                        <a href="{{ asset('storage/'.$c->image) }}" target="_blank">
                                            <img src="{{ asset('storage/'.$c->image) }}" alt="Comentario" style="max-height:160px; border-radius:8px;">
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Aún no hay comentarios. Sé el primero en opinar.</p>
                    @endforelse

                    @if($comments->hasPages())
                        <div class="mt-3">
                            {{ $comments->links('pagination::bootstrap-5') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (window.location.hash === '#comment-form') {
        var el = document.getElementById('comment-form');
        if (el) {
            el.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }
});
</script>
@endpush
