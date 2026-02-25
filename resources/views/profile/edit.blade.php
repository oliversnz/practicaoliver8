@extends('layouts.app')

@section('content')
<div class="container">

    <!-- Encabezado -->
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold mb-0" style="color: var(--verde-oscuro);">
                <i class="bi bi-gear-fill me-2"></i>Ajustes de Perfil
            </h2>
            <p class="mt-1" style="color: var(--texto-muted);">Administra tu información personal y foto de perfil.</p>
        </div>
    </div>

    <!-- Alertas -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">

        <!-- ── Columna izquierda: Foto de perfil ── -->
        <div class="col-12 col-lg-4">
            <div class="card h-100">
                <div class="card-header">
                    <i class="bi bi-person-circle me-2"></i>Foto de Perfil
                </div>
                <div class="card-body text-center py-4">

                    <!-- Avatar actual -->
                    <div class="position-relative d-inline-block mb-3">
                        @if ($user->avatar && Storage::disk('public')->exists($user->avatar))
                            <img id="avatarPreview"
                                 src="{{ asset('storage/' . $user->avatar) }}"
                                 alt="{{ $user->name }}"
                                 class="rounded-circle shadow"
                                 style="width: 140px; height: 140px; object-fit: cover; border: 4px solid var(--verde-claro);">
                        @else
                            <div id="avatarInitials"
                                 class="rounded-circle d-flex align-items-center justify-content-center shadow"
                                 style="width: 140px; height: 140px; background: linear-gradient(135deg, var(--verde-medio), var(--verde-oscuro)); border: 4px solid var(--verde-claro);">
                                <span style="font-size: 3.5rem; font-weight: 800; color: #fff;">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </span>
                            </div>
                            <img id="avatarPreview"
                                 src=""
                                 alt="{{ $user->name }}"
                                 class="rounded-circle shadow d-none"
                                 style="width: 140px; height: 140px; object-fit: cover; border: 4px solid var(--verde-claro);">
                        @endif

                        <!-- Botón cámara superpuesto -->
                        <label for="avatarInput"
                               class="position-absolute bottom-0 end-0 btn btn-sm btn-primary rounded-circle d-flex align-items-center justify-content-center"
                               style="width: 38px; height: 38px; cursor: pointer; border: 3px solid var(--beige-blanco);"
                               title="Cambiar foto">
                            <i class="bi bi-camera-fill" style="font-size: 1rem;"></i>
                        </label>
                    </div>

                    <!-- Nombre del usuario -->
                    <h5 class="fw-bold mb-0" style="color: var(--verde-oscuro);">{{ $user->name }}</h5>
                    <small style="color: var(--texto-muted);">{{ $user->email }}</small>

                    <!-- Formulario de foto -->
                    <form action="{{ route('profile.update') }}" method="POST"
                          enctype="multipart/form-data" id="avatarForm" class="mt-3">
                        @csrf
                        <input type="hidden" name="name"  value="{{ $user->name }}">
                        <input type="hidden" name="email" value="{{ $user->email }}">

                        <input type="file"
                               id="avatarInput"
                               name="avatar"
                               accept="image/*"
                               class="d-none">

                        <!-- Info del archivo seleccionado -->
                        <div id="fileInfo" class="d-none mb-3">
                            <div class="p-2 rounded" style="background: var(--verde-suave); border: 1px solid var(--verde-claro);">
                                <small style="color: var(--verde-oscuro);">
                                    <i class="bi bi-file-image me-1"></i>
                                    <span id="fileName"></span>
                                </small>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" id="saveAvatarBtn"
                                    class="btn btn-primary d-none">
                                <i class="bi bi-cloud-upload me-2"></i>Guardar Foto
                            </button>
                            <label for="avatarInput" class="btn btn-outline-primary" style="cursor: pointer;">
                                <i class="bi bi-image me-2"></i>Seleccionar Foto
                            </label>
                        </div>
                    </form>

                    <!-- Quitar foto actual -->
                    @if ($user->avatar)
                        <form action="{{ route('profile.remove-avatar') }}" method="POST"
                              class="mt-2"
                              onsubmit="return confirm('¿Estás seguro de eliminar tu foto de perfil?')">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                                <i class="bi bi-trash3 me-1"></i>Quitar foto actual
                            </button>
                        </form>
                    @endif

                    <!-- Formatos aceptados -->
                    <div class="mt-3 p-2 rounded" style="background: var(--beige-claro); border: 1px solid var(--beige-medio);">
                        <small style="color: var(--texto-muted);">
                            <i class="bi bi-info-circle me-1"></i>
                            JPG, PNG, WEBP, GIF — máx. 5MB
                        </small>
                    </div>

                </div>
            </div>
        </div>

        <!-- ── Columna derecha: Info personal + contraseña ── -->
        <div class="col-12 col-lg-8">

            <form action="{{ route('profile.update') }}" method="POST"
                  enctype="multipart/form-data" id="profileForm">
                @csrf

                <!-- ── Información personal ── -->
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="bi bi-person-fill me-2"></i>Información Personal
                    </div>
                    <div class="card-body p-4">

                        <div class="row g-3">
                            <!-- Nombre -->
                            <div class="col-12">
                                <label for="name" class="form-label">
                                    <i class="bi bi-person me-1"></i>Nombre completo
                                </label>
                                <input type="text"
                                       id="name"
                                       name="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $user->name) }}"
                                       placeholder="Tu nombre completo"
                                       required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="col-12">
                                <label for="email" class="form-label">
                                    <i class="bi bi-envelope me-1"></i>Correo electrónico
                                </label>
                                <input type="email"
                                       id="email"
                                       name="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $user->email) }}"
                                       placeholder="tucorreo@ejemplo.com"
                                       required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Miembro desde -->
                            <div class="col-12">
                                <div class="p-3 rounded d-flex align-items-center gap-3"
                                     style="background: var(--beige-claro); border: 1px solid var(--beige-medio);">
                                    <i class="bi bi-calendar-check" style="font-size: 1.4rem; color: var(--verde-claro);"></i>
                                    <div>
                                        <small style="color: var(--texto-muted);">Miembro desde</small>
                                        <div class="fw-bold" style="color: var(--verde-oscuro);">
                                            {{ $user->created_at->translatedFormat('d \d\e F \d\e Y') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-floppy-fill me-2"></i>Guardar Cambios
                            </button>
                        </div>

                    </div>
                </div>

                <!-- ── Cambiar contraseña ── -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center"
                         id="passwordToggle"
                         style="cursor: pointer;"
                         onclick="togglePasswordSection()">
                        <span>
                            <i class="bi bi-lock-fill me-2"></i>Cambiar Contraseña
                        </span>
                        <i class="bi bi-chevron-down" id="passwordChevron"
                           style="transition: transform 0.3s;"></i>
                    </div>
                    <div class="card-body p-4" id="passwordSection" style="display: none;">

                        <div class="p-3 rounded mb-4"
                             style="background: #fff8e1; border-left: 4px solid #f0d080;">
                            <small style="color: #7a5c1e;">
                                <i class="bi bi-info-circle me-1"></i>
                                Deja los campos vacíos si no deseas cambiar tu contraseña.
                            </small>
                        </div>

                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label for="password" class="form-label">
                                    <i class="bi bi-lock me-1"></i>Nueva contraseña
                                </label>
                                <div class="input-group">
                                    <input type="password"
                                           id="password"
                                           name="password"
                                           class="form-control @error('password') is-invalid @enderror"
                                           placeholder="Mínimo 8 caracteres"
                                           autocomplete="new-password">
                                    <button type="button" class="btn btn-outline-secondary toggle-pwd" data-target="password">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="password_confirmation" class="form-label">
                                    <i class="bi bi-lock-fill me-1"></i>Confirmar contraseña
                                </label>
                                <div class="input-group">
                                    <input type="password"
                                           id="password_confirmation"
                                           name="password_confirmation"
                                           class="form-control"
                                           placeholder="Repite la contraseña"
                                           autocomplete="new-password">
                                    <button type="button" class="btn btn-outline-secondary toggle-pwd" data-target="password_confirmation">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Indicador de fortaleza -->
                            <div class="col-12" id="strengthWrapper" style="display:none;">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="flex-grow-1" style="height: 6px; background: var(--beige-medio); border-radius: 3px; overflow: hidden;">
                                        <div id="strengthBar" style="height: 100%; width: 0%; border-radius: 3px; transition: width 0.3s, background 0.3s;"></div>
                                    </div>
                                    <small id="strengthLabel" style="min-width: 70px; color: var(--texto-muted);"></small>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-shield-lock-fill me-2"></i>Actualizar Contraseña
                            </button>
                        </div>

                    </div>
                </div>

            </form>
        </div>

    </div><!-- /row -->

    <!-- ── Selector de Tema de Color ── -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-palette-fill me-2"></i>Tema de Color
                </div>
                <div class="card-body p-4">
                    <p class="mb-4" style="color: var(--texto-muted);">
                        Elige el tema de colores de la aplicación. El cambio se aplica de inmediato y se recuerda para las próximas visitas.
                    </p>

                    <div class="row g-3" id="themeOptions">

                        <!-- ── Verde (default) ── -->
                        <div class="col-12 col-sm-4">
                            <div class="theme-card" data-theme="verde" onclick="applyTheme('verde')"
                                 title="Tema Verde">
                                <!-- Preview colores -->
                                <div class="theme-preview">
                                    <div class="theme-bar" style="background: #2d5a3d;"></div>
                                    <div class="theme-bar" style="background: #4a8c62;"></div>
                                    <div class="theme-bar" style="background: #7ab897;"></div>
                                    <div class="theme-bar" style="background: #fdfaf5; border: 1px solid #e8dcc8;"></div>
                                </div>
                                <div class="theme-info">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div>
                                            <div class="theme-name">
                                                <i class="bi bi-tree-fill me-2" style="color: #4a8c62;"></i>Verde Natural
                                            </div>
                                            <small class="theme-desc">Verde bosque con beige cálido</small>
                                        </div>
                                        <div class="theme-check" id="check-verde">
                                            <i class="bi bi-check-circle-fill"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ── Azul ── -->
                        <div class="col-12 col-sm-4">
                            <div class="theme-card" data-theme="azul" onclick="applyTheme('azul')"
                                 title="Tema Azul">
                                <div class="theme-preview">
                                    <div class="theme-bar" style="background: #1a3a6c;"></div>
                                    <div class="theme-bar" style="background: #2563a8;"></div>
                                    <div class="theme-bar" style="background: #5b9fd4;"></div>
                                    <div class="theme-bar" style="background: #f8faff; border: 1px solid #d4e4f0;"></div>
                                </div>
                                <div class="theme-info">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div>
                                            <div class="theme-name">
                                                <i class="bi bi-water me-2" style="color: #2563a8;"></i>Azul Océano
                                            </div>
                                            <small class="theme-desc">Azul marino con blanco limpio</small>
                                        </div>
                                        <div class="theme-check" id="check-azul">
                                            <i class="bi bi-check-circle-fill"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ── Rosa Palo ── -->
                        <div class="col-12 col-sm-4">
                            <div class="theme-card" data-theme="rosa" onclick="applyTheme('rosa')"
                                 title="Tema Rosa Palo">
                                <div class="theme-preview">
                                    <div class="theme-bar" style="background: #7a2d4a;"></div>
                                    <div class="theme-bar" style="background: #b85580;"></div>
                                    <div class="theme-bar" style="background: #d98aaa;"></div>
                                    <div class="theme-bar" style="background: #fff8fb; border: 1px solid #f0d4e4;"></div>
                                </div>
                                <div class="theme-info">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div>
                                            <div class="theme-name">
                                                <i class="bi bi-flower1 me-2" style="color: #b85580;"></i>Rosa Palo
                                            </div>
                                            <small class="theme-desc">Rosa suave con blanco delicado</small>
                                        </div>
                                        <div class="theme-check" id="check-rosa">
                                            <i class="bi bi-check-circle-fill"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div><!-- /row temas -->
                </div>
            </div>
        </div>
    </div><!-- /row selector tema -->

</div>
@endsection

@push('styles')
<style>
    /* ── Tarjetas de tema ── */
    .theme-card {
        border: 2px solid var(--beige-medio);
        border-radius: 0.75rem;
        overflow: hidden;
        cursor: pointer;
        transition: transform 0.18s, border-color 0.18s, box-shadow 0.18s;
        background: var(--beige-blanco);
    }
    .theme-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.12);
        border-color: var(--verde-claro);
    }
    .theme-card.active {
        border-color: var(--verde-medio);
        box-shadow: 0 0 0 3px rgba(74,140,98,0.2);
    }
    html[data-theme="azul"] .theme-card.active {
        box-shadow: 0 0 0 3px rgba(37,99,168,0.2);
    }
    html[data-theme="rosa"] .theme-card.active {
        box-shadow: 0 0 0 3px rgba(184,85,128,0.2);
    }
    .theme-preview {
        display: flex;
        height: 52px;
    }
    .theme-bar {
        flex: 1;
    }
    .theme-info {
        padding: 0.75rem 1rem;
    }
    .theme-name {
        font-weight: 700;
        font-size: 0.9rem;
        color: var(--texto-oscuro);
        margin-bottom: 0.1rem;
    }
    .theme-desc {
        color: var(--texto-muted);
        font-size: 0.78rem;
    }
    .theme-check {
        font-size: 1.35rem;
        color: var(--verde-medio);
        opacity: 0;
        transition: opacity 0.2s;
        flex-shrink: 0;
    }
    .theme-card.active .theme-check {
        opacity: 1;
    }

    /* Abrir sección de contraseña si hay errores */
    @if ($errors->has('password'))
        #passwordSection  { display: block !important; }
        #passwordChevron  { transform: rotate(180deg); }
    @endif

    .card-header[id="passwordToggle"]:hover {
        background: linear-gradient(135deg, var(--color-grad) 0%, var(--verde-oscuro) 100%) !important;
    }

    /* Drag-over en el avatar */
    .avatar-drop-active {
        outline: 3px dashed var(--verde-claro);
        outline-offset: 6px;
        border-radius: 50%;
    }
</style>
@endpush

@push('scripts')
<script>
// ── Selector de tema de color ──────────────────────────────
function applyTheme(theme) {
    // Aplicar al HTML
    document.documentElement.setAttribute('data-theme', theme);

    // Guardar en localStorage
    localStorage.setItem('app-theme', theme);

    // Actualizar estado visual de las tarjetas
    document.querySelectorAll('.theme-card').forEach(function(card) {
        card.classList.toggle('active', card.dataset.theme === theme);
    });
}

function initThemeSelector() {
    var current = document.documentElement.getAttribute('data-theme') || 'verde';
    document.querySelectorAll('.theme-card').forEach(function(card) {
        card.classList.toggle('active', card.dataset.theme === current);
    });
}

document.addEventListener('DOMContentLoaded', initThemeSelector);

// ── Toggle sección contraseña ──────────────────────────────
function togglePasswordSection() {
    const section  = document.getElementById('passwordSection');
    const chevron  = document.getElementById('passwordChevron');
    const isHidden = section.style.display === 'none';
    section.style.display = isHidden ? 'block' : 'none';
    chevron.style.transform = isHidden ? 'rotate(180deg)' : 'rotate(0deg)';
}

// ── Mostrar / ocultar contraseña ───────────────────────────
document.querySelectorAll('.toggle-pwd').forEach(function(btn) {
    btn.addEventListener('click', function() {
        const input = document.getElementById(btn.dataset.target);
        const icon  = btn.querySelector('i');
        if (input.type === 'password') {
            input.type  = 'text';
            icon.className = 'bi bi-eye-slash';
        } else {
            input.type  = 'password';
            icon.className = 'bi bi-eye';
        }
    });
});

// ── Indicador de fortaleza de contraseña ───────────────────
const pwdInput      = document.getElementById('password');
const strengthBar   = document.getElementById('strengthBar');
const strengthLabel = document.getElementById('strengthLabel');
const strengthWrap  = document.getElementById('strengthWrapper');

if (pwdInput) {
    pwdInput.addEventListener('input', function() {
        const val = pwdInput.value;
        strengthWrap.style.display = val.length > 0 ? 'block' : 'none';

        let score = 0;
        if (val.length >= 8)               score++;
        if (/[A-Z]/.test(val))             score++;
        if (/[0-9]/.test(val))             score++;
        if (/[^A-Za-z0-9]/.test(val))      score++;

        const levels = [
            { label: 'Muy débil', color: '#e74c3c', width: '20%' },
            { label: 'Débil',     color: '#e67e22', width: '40%' },
            { label: 'Regular',   color: '#f1c40f', width: '60%' },
            { label: 'Fuerte',    color: '#2ecc71', width: '80%' },
            { label: 'Muy fuerte',color: '#27ae60', width: '100%' },
        ];

        const lvl = levels[Math.min(score, 4)];
        strengthBar.style.width      = lvl.width;
        strengthBar.style.background = lvl.color;
        strengthLabel.textContent    = lvl.label;
        strengthLabel.style.color    = lvl.color;
    });
}

// ── Preview de avatar al seleccionar archivo ───────────────
const avatarInput   = document.getElementById('avatarInput');
const avatarPreview = document.getElementById('avatarPreview');
const avatarInitials= document.getElementById('avatarInitials');
const saveAvatarBtn = document.getElementById('saveAvatarBtn');
const fileInfo      = document.getElementById('fileInfo');
const fileName      = document.getElementById('fileName');

if (avatarInput) {
    avatarInput.addEventListener('change', function() {
        const file = this.files[0];
        if (!file) return;

        // Validaciones rápidas
        const allowed = ['image/jpeg','image/png','image/webp','image/gif'];
        if (!allowed.includes(file.type)) {
            alert('Formato no válido. Usa JPG, PNG, WEBP o GIF.');
            this.value = '';
            return;
        }
        if (file.size > 5 * 1024 * 1024) {
            alert('La imagen supera los 5MB permitidos.');
            this.value = '';
            return;
        }

        // Mostrar preview
        const reader = new FileReader();
        reader.onload = function(e) {
            if (avatarInitials) avatarInitials.classList.add('d-none');
            avatarPreview.src = e.target.result;
            avatarPreview.classList.remove('d-none');
        };
        reader.readAsDataURL(file);

        // Mostrar nombre del archivo y botón guardar
        fileName.textContent = file.name;
        fileInfo.classList.remove('d-none');
        saveAvatarBtn.classList.remove('d-none');
    });
}
</script>
@endpush
