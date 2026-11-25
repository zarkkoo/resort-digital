<!DOCTYPE html>
<html lang="es"><head><meta charset="UTF-8"><title>Mi habitación | Resort Digital</title></head>
<body>
    <h1>Bienvenido a tu habitación, {{ auth()->user()->name }}</h1>
    <p>Esta es tu zona privada de cliente.</p>
    @if (session('error')) <p role="alert">{{ session('error') }}</p> @endif
    <nav><a href="{{ route('casino') }}">Ir al casino</a></nav>
    @if (auth()->user()->is_admin) <p><a href="{{ route('admin') }}">Oficina de dirección</a></p> @endif
    <form method="POST" action="{{ route('logout') }}">@csrf <button type="submit">Cerrar sesión</button></form>
</body></html>
