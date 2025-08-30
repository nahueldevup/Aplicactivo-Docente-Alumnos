<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Sistema Educativo</title>
    <link rel="stylesheet" href="{{ asset('css/styles_register.css') }}">
    <script>
        function toggleFields() {
            const rol = document.getElementById('rol').value;
            document.getElementById('comision-field').style.display = rol === 'alumno' ? 'block' : 'none';
            document.getElementById('legajo-field').style.display = rol === 'maestro' ? 'block' : 'none';
        }
    </script>
    
</head>
<body onload="toggleFields()">
    <div class="register-container">
        <div class="register-header">
            <h1>Crear Cuenta</h1>
            <p>Únete al sistema educativo</p>

        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="form-row">
                <div class="form-group">
                    <input type="text" name="name" placeholder="Nombre" required>
                </div>
                <div class="form-group">
                    <input type="text" name="apellido" placeholder="Apellido" required>
                </div>
            </div>

            <div class="form-group">
                <input type="email" name="email" placeholder="Correo electrónico" required>
            </div>
            
            <div class="form-group">
                <input type="password" name="password" placeholder="Contraseña" required>
            </div>

            <div class="form-group">
                <select name="rol" id="rol" onchange="toggleFields()" required>
                    <option value="alumno">Alumno</option>
                    <option value="maestro">Maestro</option>
                </select>
            </div>

            <div class="form-group">
                <input type="text" name="telefono" placeholder="Teléfono">
            </div>

            <div class="form-group">
                <input type="url" name="url_github" placeholder="GitHub URL">
            </div>

            <div class="form-group">
                <input type="url" name="url_linkedin" placeholder="LinkedIn URL">
            </div>
            
            <div id="comision-field" class="conditional-field">
                <select name="comision">
                    <option value="A">Comisión A</option>
                    <option value="B">Comisión B</option>
                    <option value="C">Comisión C</option>
                </select>
            </div>
            
            <div id="legajo-field" class="conditional-field" style="display:none">
                <input type="text" name="legajo_de_alta" placeholder="Legajo de Alta">
            </div>
            
            <button type="submit" class="register-btn">Registrarse</button>
        </form>
        
        <p class="login-link">¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a></p>
    </div>
</body>
</html>