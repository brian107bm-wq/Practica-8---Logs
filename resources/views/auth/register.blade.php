<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
</head>
<body>
    <h1>Registro</h1>
    <form method="POST" action="{{ route('register.store') }}">
        @csrf
        <p>
            <label>Nombre</label><br>
            <input type="text" name="name" required>
        </p>
        <p>
            <label>Correo</label><br>
            <input type="email" name="email" required>
        </p>
        <p>
            <label>Contraseña</label><br>
            <input type="password" name="password" required>
        </p>
        <p>
            <label>Confirmar contraseña</label><br>
            <input type="password" name="password_confirmation" required>
        </p>
        <p>
            <label>Rol</label><br>
            <select name="rol" required>
                <option value="usuario">Usuario</option>
                <option value="admin">Administrador</option>
            </select>
        </p>
        
        <button type="submit">Registrarse</button>
    </form>
</body>
</html>