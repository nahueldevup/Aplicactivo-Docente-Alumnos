<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema Educativo</title>
    <link rel="stylesheet" href="{{ asset('css/styles_login.css') }}">
</head>

<body>
    <div class="login-container">
        <div class="login-header">
            <h1>Bienvenido</h1>
            <p>Accede a tu cuenta del sistema educativo</p>

        <!-- CORRECCIÓN: Usar route('login') en el action -->
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <input type="email" name="email" placeholder="Correo" required>
            </div>
            
            <div class="form-group">
               <input type="password" name="password" placeholder="Contraseña" required>
            </div>
            
            <button type="submit" class="login-btn">Ingresar</button>
        </form>
        
        <!-- Enlace a registro -->
        <p class="register-link">¿No tienes cuenta? <a href="{{ route('register') }}">Regístrate aquí</a></p>
    </div>
</body>
</html>