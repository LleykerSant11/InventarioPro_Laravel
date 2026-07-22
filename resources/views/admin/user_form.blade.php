@extends('admin.layouts.app')

@section('title', $user ? 'Editar Usuario' : 'Nuevo Usuario')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ $user ? 'Editar Usuario' : 'Nuevo Usuario' }}</h3>
    </div>
    <form method="POST" action="{{ $user ? route('admin.users.update', $user->id) : route('admin.users.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="card-body">
            <!-- Foto de Perfil -->
            <div class="form-group">
                <label>Foto de Perfil</label>
                <div class="row">
                    <div class="col-md-3 text-center mb-3">
                        <div id="photoPreview" class="mb-2">
                            @if($user && isset($user->profile_photo) && $user->profile_photo)
                                @if(strpos($user->profile_photo, 'http') === 0)
                                    <img src="{{ $user->profile_photo }}" alt="Foto de perfil" class="img-thumbnail rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">
                                @else
                                    <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="Foto de perfil" class="img-thumbnail rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">
                                @endif
                            @else
                                <div class="img-thumbnail rounded-circle d-flex align-items-center justify-content-center bg-light" style="width: 150px; height: 150px;">
                                    <i class="fas fa-user fa-5x" style="color: #ccc;"></i>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="input-group">
                            <input type="file" name="profile_photo" id="profilePhoto" class="form-control-file" accept="image/*">
                            <button type="button" class="btn btn-info ml-2" id="generateAvatar" title="Generar avatar automático">
                                <i class="fas fa-magic"></i> Auto
                            </button>
                        </div>
                        <small class="form-text text-muted d-block mt-2">
                            <i class="fas fa-info-circle"></i> Formatos permitidos: JPG, PNG, GIF. Máximo 2MB
                        </small>
                        <div id="imageError" class="alert alert-danger d-none mt-2" style="font-size: 0.875rem;"></div>
                        @if($user && isset($user->profile_photo) && $user->profile_photo && strpos($user->profile_photo, 'http') !== false)
                            <div class="mt-2">
                                <label class="custom-control custom-checkbox">
                                    <input type="checkbox" name="remove_photo" class="custom-control-input" value="1">
                                    <span class="custom-control-label">Eliminar foto actual</span>
                                </label>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <hr>

            <div class="form-group">
                <label>Nombre</label>
                <input type="text" name="name" class="form-control" value="{{ $user->name ?? '' }}" required>
            </div>
            <div class="form-group">
                <label>Correo</label>
                <input type="email" name="email" class="form-control" value="{{ $user->email ?? '' }}" required>
            </div>
            <div class="form-group">
                <label>Teléfono</label>
                <input type="text" name="phone" class="form-control" value="{{ $user->phone ?? '' }}">
            </div>
            <div class="form-group">
                <label>Dirección</label>
                <input type="text" name="address" class="form-control" value="{{ $user->address ?? '' }}">
            </div>
            <div class="form-group">
                <label>Fecha de nacimiento</label>
                <input type="date" name="birthdate" class="form-control" value="{{ $user->birthdate ?? '' }}">
            </div>
            <div class="form-group">
                <label>Estado</label>
                <select name="status" class="form-control">
                    <option value="activo" {{ (isset($user) && $user->status == 'activo') ? 'selected' : '' }}>Activo</option>
                    <option value="inactivo" {{ (isset($user) && $user->status == 'inactivo') ? 'selected' : '' }}>Inactivo</option>
                </select>
            </div>
            <div class="form-group">
                <label>Rol</label>
                <select name="role" class="form-control">
                    <option value="Admin" {{ (isset($user) && $user->role == 'Admin') ? 'selected' : '' }}>Admin</option>
                    <option value="Usuario" {{ (isset($user) && $user->role == 'Usuario') ? 'selected' : '' }}>Usuario</option>
                </select>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="{{ route('admin.users') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const form = document.querySelector('form');
    const nameInput = form.querySelector('input[name="name"]');
    const emailInput = form.querySelector('input[name="email"]');
    
    // Generar avatar automático
    document.getElementById('generateAvatar').addEventListener('click', function() {
        const name = nameInput.value || 'User';
        const email = emailInput.value || '';
        
        // Usar un servicio de avatar online con el nombre/email
        const avatarUrl = `https://i.pravatar.cc/150?u=${encodeURIComponent(email || name)}&name=${encodeURIComponent(name)}`;
        
        // Limpiar input de archivo
        document.getElementById('profilePhoto').value = '';
        
        // Actualizar preview
        document.getElementById('photoPreview').innerHTML = 
            `<img src="${avatarUrl}" alt="Foto de perfil" class="img-thumbnail rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">`;
        
        // Guardar la URL en un campo oculto o atributo
        form.setAttribute('data-avatar-url', avatarUrl);
    });
    
    document.getElementById('profilePhoto').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const errorDiv = document.getElementById('imageError');
        const allowedFormats = ['image/jpeg', 'image/png', 'image/gif'];
        const maxSize = 2 * 1024 * 1024; // 2MB

        // Limpiar URL de avatar si se selecciona archivo
        document.querySelector('form').removeAttribute('data-avatar-url');

        if (file) {
            // Validar formato
            if (!allowedFormats.includes(file.type)) {
                errorDiv.textContent = 'Formato no permitido. Use JPG, PNG o GIF.';
                errorDiv.classList.remove('d-none');
                e.target.value = '';
                return;
            }

            // Validar tamaño
            if (file.size > maxSize) {
                errorDiv.textContent = 'El archivo es demasiado grande. Máximo 2MB.';
                errorDiv.classList.remove('d-none');
                e.target.value = '';
                return;
            }

            // Ocultar error si todo está bien
            errorDiv.classList.add('d-none');

            // Mostrar vista previa
            const reader = new FileReader();
            reader.onload = function(event) {
                document.getElementById('photoPreview').innerHTML = 
                    '<img src="' + event.target.result + '" alt="Foto de perfil" class="img-thumbnail rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">';
            };
            reader.readAsDataURL(file);
        }
    });
    
    // Si hay una URL de avatar, agregarla al formulario antes de enviar
    form.addEventListener('submit', function(e) {
        const avatarUrl = this.getAttribute('data-avatar-url');
        if (avatarUrl && !document.getElementById('profilePhoto').files.length) {
            // Crear un input oculto con la URL del avatar
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'avatar_url';
            input.value = avatarUrl;
            this.appendChild(input);
        }
    });
</script>
@endpush
