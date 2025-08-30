<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard del Profesor - Laravel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/styles_profesor.css') }}">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-brand">CampusVirtual - Profesor</div>
        <div class="navbar-nav">
            <a href="#" class="nav-link" id="inicio-link"><i class="fas fa-home"></i> Inicio</a>
            <div class="profile-dropdown">
                <button class="profile-btn">
                    <img src="{{ $user->foto_perfil ? asset('storage/' . $user->foto_perfil) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name . ' ' . $user->apellido) . '&background=6a8cbc&color=fff' }}" 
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
            <h1 class="dashboard-title">Dashboard del Profesor</h1>
            <div>Bienvenido, <span id="user-name">{{ $user->name }} {{ $user->apellido }}</span></div>
        </div>

        <!-- Inicio Content -->
        <div id="inicio-content">
            <div class="alert alert-success" id="success-message">
                Perfil actualizado correctamente!
            </div>
            
            <div class="card">
                <h2 class="card-header"><i class="fas fa-search"></i> Buscar Alumnos</h2>
                <form class="search-form" id="search-form">
                    <div class="form-group">
                        <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombre o Apellido">
                    </div>
                    <div class="form-group">
                        <select class="form-control" id="comision" name="comision">
                            <option value="">Todas las comisiones</option>
                            <option value="A">Comisión A</option>
                            <option value="B">Comisión B</option>
                            <option value="C">Comisión C</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-search"></i> Buscar</button>
                    </div>
                </form>
            </div>
            
            <div class="card">
                <h2 class="card-header"><i class="fas fa-users"></i> Lista de Alumnos</h2>
                <div class="students-count" id="students-count">
                    Mostrando <span id="current-count">0</span> de <span id="total-count">{{ $alumnos->count() }}</span> alumnos
                </div>
                <div class="students-grid" id="students-container">
                    <!-- Los alumnos se cargarán aquí con JavaScript -->
                </div>
                <div class="pagination" id="pagination">
                    <!-- La paginación se generará con JavaScript -->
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
        
        <form method="POST" action="{{ route('maestro.update') }}" enctype="multipart/form-data" id="profile-form">
            @csrf
            <div class="profile-image-container">
                <img src="{{ $user->foto_perfil ? asset('storage/' . $user->foto_perfil) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name . ' ' . $user->apellido) . '&background=6a8cbc&color=fff' }}" 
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
            
            <button type="submit" class="btn btn-primary btn-block">Actualizar Datos</button>
        </form>
    </div>

    <script>
        // Datos de alumnos desde Laravel
        const alumnos = @json($alumnos);
        let currentPage = 1;
        const itemsPerPage = 12;
        let filteredAlumnos = [...alumnos];
        
        // Obtener la URL base de storage desde Laravel
        const storageBaseUrl = "{{ asset('storage') }}";

        // Función para renderizar alumnos
        function renderAlumnos(alumnosList, page = 1) {
            const container = document.getElementById('students-container');
            const pagination = document.getElementById('pagination');
            const totalCount = document.getElementById('total-count');
            const currentCount = document.getElementById('current-count');
            
            // Actualizar contadores
            totalCount.textContent = alumnosList.length;
            
            // Calcular paginación
            const totalPages = Math.ceil(alumnosList.length / itemsPerPage);
            const startIndex = (page - 1) * itemsPerPage;
            const endIndex = Math.min(startIndex + itemsPerPage, alumnosList.length);
            const paginatedAlumnos = alumnosList.slice(startIndex, endIndex);
            
            currentCount.textContent = `${startIndex + 1}-${endIndex}`;
            
            // Limpiar contenedores
            container.innerHTML = '';
            pagination.innerHTML = '';
            
            if (paginatedAlumnos.length === 0) {
                container.innerHTML = '<p class="no-results">No se encontraron alumnos.</p>';
                return;
            }
            
            // Renderizar alumnos
            paginatedAlumnos.forEach(alumno => {
                const card = document.createElement('div');
                card.className = 'student-card';
                card.setAttribute('data-id', alumno.id);
                
                // CORRECCIÓN: Construir correctamente la URL de la imagen
                const avatarUrl = alumno.foto_perfil 
                    ? `${storageBaseUrl}/${alumno.foto_perfil}`
                    : `https://ui-avatars.com/api/?name=${encodeURIComponent(alumno.name + ' ' + alumno.apellido)}&background=3a5e8c&color=fff`;
                
                card.innerHTML = `
                    <div class="student-card-header">
                        <img src="${avatarUrl}" 
                             class="student-avatar" alt="${alumno.name} ${alumno.apellido}">
                        <div>
                            <div class="student-name">${alumno.name} ${alumno.apellido}</div>
                            <div class="student-comision">Comisión ${alumno.comision}</div>
                        </div>
                    </div>
                    <div class="student-details">
                        <div class="student-info">
                            <span class="student-info-label">Email:</span>
                            <span class="student-info-value">${alumno.email}</span>
                        </div>
                        <div class="student-info">
                            <span class="student-info-label">Teléfono:</span>
                            <span class="student-info-value">${alumno.telefono || 'No especificado'}</span>
                        </div>
                        <div class="social-links">
                            ${alumno.url_github ? `<a href="${alumno.url_github}" target="_blank" class="social-link"><i class="fab fa-github"></i> GitHub</a>` : ''}
                            ${alumno.url_linkedin ? `<a href="${alumno.url_linkedin}" target="_blank" class="social-link"><i class="fab fa-linkedin"></i> LinkedIn</a>` : ''}
                        </div>
                    </div>
                `;
                
                // Agregar evento de clic para expandir/contraer
                card.addEventListener('click', function(e) {
                    if (e.target.tagName === 'A' || e.target.closest('a')) return;
                    
                    document.querySelectorAll('.student-card.expanded').forEach(openCard => {
                        if (openCard !== card) {
                            openCard.classList.remove('expanded');
                        }
                    });
                    
                    card.classList.toggle('expanded');
                });
                
                container.appendChild(card);
            });
            
            // Renderizar paginación
            if (totalPages > 1) {
                for (let i = 1; i <= totalPages; i++) {
                    const pageBtn = document.createElement('button');
                    pageBtn.className = `pagination-btn ${i === page ? 'active' : ''}`;
                    pageBtn.textContent = i;
                    pageBtn.addEventListener('click', () => {
                        currentPage = i;
                        renderAlumnos(alumnosList, i);
                    });
                    pagination.appendChild(pageBtn);
                }
            }
        }

        // Inicializar con todos los alumnos
        document.addEventListener('DOMContentLoaded', function() {
            renderAlumnos(alumnos, currentPage);
            
            // Cargar imagen de perfil guardada (si existe)
            const savedImage = localStorage.getItem('profileImage');
            if (savedImage) {
                document.getElementById('profile-image-preview').src = savedImage;
                document.getElementById('navbar-profile-img').src = savedImage;
            }
        });

        // Buscar alumnos
        document.getElementById('search-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const nombre = document.getElementById('nombre').value.toLowerCase();
            const comision = document.getElementById('comision').value;
            
            filteredAlumnos = alumnos.filter(alumno => {
                const nombreCompleto = `${alumno.name} ${alumno.apellido}`.toLowerCase();
                const nombreCompletoInvertido = `${alumno.apellido} ${alumno.name}`.toLowerCase();
                const searchTerm = nombre.toLowerCase();
                
                const matchesNombre = nombre === '' || 
                    alumno.name.toLowerCase().includes(searchTerm) || 
                    alumno.apellido.toLowerCase().includes(searchTerm) ||
                    nombreCompleto.includes(searchTerm) ||
                    nombreCompletoInvertido.includes(searchTerm);
                
                const matchesComision = comision === '' || alumno.comision === comision;
                
                return matchesNombre && matchesComision;
            });
            
            currentPage = 1;
            renderAlumnos(filteredAlumnos, currentPage);
        });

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
            document.getElementById('dropdown-menu').classList.remove('show');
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
                    window.location.reload();
                    return {};
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    document.getElementById('user-name').textContent = document.getElementById('name').value + ' ' + document.getElementById('apellido').value;
                    
                    const profileImagePreview = document.getElementById('profile-image-preview').src;
                    document.getElementById('navbar-profile-img').src = profileImagePreview;
                    
                    document.getElementById('success-message').style.display = 'block';
                    
                    setTimeout(() => {
                        document.getElementById('success-message').style.display = 'none';
                    }, 3000);
                    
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