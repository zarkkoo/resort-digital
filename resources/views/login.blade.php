<!DOCTYPE html>
<html lang="es"><head><meta charset="UTF-8"><title>Acceso | Resort Digital</title></head>
<body>
    <h1>Iniciar sesión</h1>
    @if (session('error')) <p>{{ session('error') }}</p> @endif
    @if ($errors->any()) <p>{{ $errors->first() }}</p> @endif
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label>Email <input type="email" name="email" value="{{ old('email') }}" required></label>
        <label>Contraseña <input type="password" name="password" required></label>
        <button type="submit">Entrar</button>
    </form>
    <p><a href="{{ route('home') }}">Volver al inicio</a></p>
</body></html>
