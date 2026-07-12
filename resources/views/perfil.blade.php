@php
use Illuminate\Support\Facades\Auth;
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Perfil</title>
</head>
<body>
    <h1>Perfil del usuario</h1>
    <p><strong>Nombre:</strong> {{ $user->name }}</p>
    <p><strong>Correo:</strong> {{ $user->email }}</p>

    <hr>

    <h2>Autenticación de dos factores</h2>
    @if(is_null($user->two_factor_secret))
        <p>La autenticación de dos factores está desactivada.</p>
        <form method="POST" action="{{ url('/user/two-factor-authentication') }}">
            @csrf
            <button type="submit">Activar autenticación de dos factores</button>
        </form>

    @else
        <p><strong>La autenticación está activada.</strong></p>

        <h3>Código QR</h3>
        <div>{!! Auth::user()->twoFactorQrCodeSvg() !!}</div>

        @if(is_null($user->two_factor_confirmed_at))
            <hr>
            <h3>Confirmar autenticación de dos factores</h3>
            <form method="POST" action="{{ url('/user/confirmed-two-factor-authentication') }}">
                @csrf
                <label>Código de Google Authenticator</label><br>
                <input type="text" name="code" maxlength="6" required>
                <br><br>
                <button type="submit">Confirmar código</button>
            </form>
        @endif

        <h3>Códigos de recuperación</h3>
        <pre>{{ implode("\n", json_decode(decrypt(Auth::user()->two_factor_recovery_codes), true)) }}</pre>

        <form method="POST" action="{{ url('/user/two-factor-authentication') }}">
            @csrf
            @method('DELETE')

            <button type="submit">Desactivar autenticación</button>
        </form>
    @endif

    @if(auth()->user()->rol === 'admin')
        <hr>
        <h2>Panel de Administración</h2>
        <ul>
            <li>
                <a href="{{ route('admin.productos.index') }}">Administrar productos</a>
            </li>
        </ul>
    @endif
    <hr>
    
    <h2>Cambiar contraseña</h2>
    <form method="POST" action="/user/password">
        @csrf
        @method('PUT')
        <label>Contraseña actual</label><br>
        <input type="password" name="current_password" required>
        <br><br>
        <label>Nueva contraseña</label><br>
        <input type="password" name="password" required>
        <br><br>
        <label>Confirmar nueva contraseña</label><br>
        <input type="password" name="password_confirmation" required>
        <br><br>
        <button type="submit">Cambiar contraseña</button>
    </form>
    <hr>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Cerrar sesión</button>
    </form>
</body>
</html>