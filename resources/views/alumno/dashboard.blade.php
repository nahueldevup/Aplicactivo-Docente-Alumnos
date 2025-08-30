<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard del Alumno - Laravel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
     <link rel="stylesheet" href="{{ asset('css/styles_alumno.css') }}">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-brand">CampusVirtual</div>
        <div class="navbar-nav">
            <a href="#" class="nav-link" id="inicio-link"><i class="fas fa-home"></i> Inicio</a>
            <div class="profile-dropdown">
                <button class="profile-btn">
                    <img src="{{ $user->foto_perfil ? asset('storage/' . $user->foto_perfil) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name . ' ' . $user->apellido) . '&background=7b9acc&color=fff' }}" 
                         class="profile-img" id="navbar-profile-img" alt="Foto de perfil">
                    <span>Mi Perfil</span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="dropdown-menu" id="dropdown-menu">
                    <a href="#" class="dropdown-item" id="editar-perfil-link"><i class="fas fa-edit"></i> Editar Perfil</a>
                    <div class="dropdown-divider"></div>
                    <a href="#" class="dropdown-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container">
        <div class="dashboard-header">
            <h1 class="dashboard-title">Dashboard del Alumno</h1>
            <div>Bienvenido, <span id="user-name">{{ $user->name }} {{ $user->apellido }}</span></div>
        </div>

        <!-- Inicio Content -->
        <div id="inicio-content">
            <div class="alert alert-success" id="success-message">
                Perfil actualizado correctamente!
            </div>
            
            <div class="card">
                <h2 class="card-header"><i class="fas fa-user-circle"></i> Información Personal</h2>
                <div class="profile-info">
                    <div>
                        <div class="info-group">
                            <div class="info-label">Nombre</div>
                            <div class="info-value" id="display-name">{{ $user->name }}</div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">Apellido</div>
                            <div class="info-value" id="display-apellido">{{ $user->apellido }}</div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">Teléfono</div>
                            <div class="info-value" id="display-telefono">{{ $user->telefono ?? 'No especificado' }}</div>
                        </div>
                    </div>
                    <div>
                        <div class="info-group">
                            <div class="info-label">Comisión</div>
                            <div class="info-value" id="display-comision">{{ $user->comision }}</div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">Enlaces</div>
                            <div class="social-links">
                                @if($user->url_github)
                                <a href="{{ $user->url_github }}" class="social-link" id="display-github" target="_blank">
                                    <i class="fab fa-github"></i> GitHub
                                </a>
                                @endif
                                @if($user->url_linkedin)
                                <a href="{{ $user->url_linkedin }}" class="social-link" id="display-linkedin" target="_blank">
                                    <i class="fab fa-linkedin"></i> LinkedIn
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Formulario Editar Perfil (oculto inicialmente) -->
    <div class="overlay" id="form-overlay"></div>
    
    <div class="form-container" id="edit-form">
        <div class="form-header">
            <h2>Editar Perfil</h2>
            <button class="close-btn" id="close-form">&times;</button>
        </div>
        
        <form method="POST" action="{{ route('alumno.update') }}" enctype="multipart/form-data" id="profile-form">
            @csrf
            <div class="profile-image-container">
                <img src="{{ $user->foto_perfil ? asset('storage/' . $user->foto_perfil) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name . ' ' . $user->apellido) . '&background=7b9acc&color=fff' }}" 
                     class="profile-image-preview" id="profile-image-preview" alt="Vista previa de foto de perfil">
                <label for="foto_perfil" class="image-upload-btn">
                    <i class="fas fa-camera"></i> Cambiar foto de perfil
                </label>
                <input type="file" id="foto_perfil" name="foto_perfil" accept="image/jpeg,image/png,image/jpg,image/gif" style="display: none;">
            </div>
            
            <div class="form-group">
                <label class="form-label" for="name">Nombre</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="apellido">Apellido</label>
                <input type="text" class="form-control" id="apellido" name="apellido" value="{{ old('apellido', $user->apellido) }}" required>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="telefono">Teléfono</label>
                <input type="text" class="form-control" id="telefono" name="telefono" value="{{ old('telefono', $user->telefono) }}">
            </div>
            
            <div class="form-group">
                <label class="form-label" for="url_github">URL de GitHub</label>
                <input type="url" class="form-control" id="url_github" name="url_github" value="{{ old('url_github', $user->url_github) }}">
            </div>
            
            <div class="form-group">
                <label class="form-label" for="url_linkedin">URL de LinkedIn</label>
                <input type="url" class="form-control" id="url_linkedin" name="url_linkedin" value="{{ old('url_linkedin', $user->url_linkedin) }}">
            </div>
            
            <div class="form-group">
                <label class="form-label" for="comision">Comisión</label>
                <select class="form-control" id="comision" name="comision" required>
                    <option value="A" {{ $user->comision == 'A' ? 'selected' : '' }}>A</option>
                    <option value="B" {{ $user->comision == 'B' ? 'selected' : '' }}>B</option>
                    <option value="C" {{ $user->comision == 'C' ? 'selected' : '' }}>C</option>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">Actualizar Datos</button>
        </form>
    </div>

    <script>
        // Toggle dropdown menu
        document.querySelector('.profile-btn').addEventListener('click', function() {
            document.getElementById('dropdown-menu').classList.toggle('show');
        });

        // Close dropdown when clicking outside
        window.addEventListener('click', function(e) {
            if (!e.target.matches('.profile-btn') && !e.target.closest('.profile-btn')) {
                const dropdown = document.getElementById('dropdown-menu');
                if (dropdown.classList.contains('show')) {
                    dropdown.classList.remove('show');
                }
            }
        });

        // Mostrar formulario de edición
        document.getElementById('editar-perfil-link').addEventListener('click', function(e) {
            e.preventDefault();
            // Close dropdown
            document.getElementById('dropdown-menu').classList.remove('show');
            // Show form
            document.getElementById('edit-form').classList.add('active');
            document.getElementById('form-overlay').classList.add('active');
        });

        // Cerrar formulario
        document.getElementById('close-form').addEventListener('click', function() {
            document.getElementById('edit-form').classList.remove('active');
            document.getElementById('form-overlay').classList.remove('active');
        });

        // Cerrar formulario al hacer clic en el overlay
        document.getElementById('form-overlay').addEventListener('click', function() {
            document.getElementById('edit-form').classList.remove('active');
            this.classList.remove('active');
        });

        // Manejar la subida de imagen de perfil
        document.getElementById('foto_perfil').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    document.getElementById('profile-image-preview').src = event.target.result;
                }
                reader.readAsDataURL(file);
            }
        });

        // Manejar el envío del formulario
        document.getElementById('profile-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Crear FormData para enviar el formulario con AJAX
            const formData = new FormData(this);
            
            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                if (response.redirected) {
                    // Si hay una redirección, recargar la página
                    window.location.reload();
                    return {};
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    // Actualizar la interfaz con los nuevos datos
                    document.getElementById('display-name').textContent = document.getElementById('name').value;
                    document.getElementById('display-apellido').textContent = document.getElementById('apellido').value;
                    document.getElementById('user-name').textContent = document.getElementById('name').value + ' ' + document.getElementById('apellido').value;
                    document.getElementById('display-telefono').textContent = document.getElementById('telefono').value;
                    document.getElementById('display-comision').textContent = document.getElementById('comision').value;
                    
                    // Actualizar enlaces sociales
                    const githubUrl = document.getElementById('url_github').value;
                    const linkedinUrl = document.getElementById('url_linkedin').value;
                    
                    if (githubUrl) {
                        let githubLink = document.getElementById('display-github');
                        if (!githubLink) {
                            const socialLinks = document.querySelector('.social-links');
                            githubLink = document.createElement('a');
                            githubLink.id = 'display-github';
                            githubLink.className = 'social-link';
                            githubLink.target = '_blank';
                            githubLink.innerHTML = '<i class="fab fa-github"></i> GitHub';
                            socialLinks.appendChild(githubLink);
                        }
                        githubLink.href = githubUrl;
                    }
                    
                    if (linkedinUrl) {
                        let linkedinLink = document.getElementById('display-linkedin');
                        if (!linkedinLink) {
                            const socialLinks = document.querySelector('.social-links');
                            linkedinLink = document.createElement('a');
                            linkedinLink.id = 'display-linkedin';
                            linkedinLink.className = 'social-link';
                            linkedinLink.target = '_blank';
                            linkedinLink.innerHTML = '<i class="fab fa-linkedin"></i> LinkedIn';
                            socialLinks.appendChild(linkedinLink);
                        }
                        linkedinLink.href = linkedinUrl;
                    }
                    
                    // Actualizar la imagen de perfil en la barra de navegación
                    const profileImagePreview = document.getElementById('profile-image-preview').src;
                    document.getElementById('navbar-profile-img').src = profileImagePreview;
                    
                    // Mostrar mensaje de éxito
                    document.getElementById('success-message').style.display = 'block';
                    
                    // Ocultar mensaje después de 3 segundos
                    setTimeout(() => {
                        document.getElementById('success-message').style.display = 'none';
                    }, 3000);
                    
                    // Cerrar formulario después de 1 segundo
                    setTimeout(() => {
                        document.getElementById('edit-form').classList.remove('active');
                        document.getElementById('form-overlay').classList.remove('active');
                    }, 1000);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al actualizar el perfil');
            });
        });
    </script>
</body>
</html>