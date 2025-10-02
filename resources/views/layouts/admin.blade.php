<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Admin - Fotografía AV</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body  class="min-h-screen bg-gray-100 dark:bg-gray-900">

    {{-- Navbar simple para el admin --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('admin.dashboard') }}">Admin AV</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a href="{{ route('admin.citas.index') }}" class="nav-link">Citas</a></li>
                    <li class="nav-item"><a href="{{ route('logout') }}" class="nav-link">Cerrar sesión</a></li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- Contenido principal --}}
    <main class="container mt-4">
        @yield('content')
    </main>

    {{-- Footer opcional --}}
    <footer class="text-center mt-5 py-3 bg-dark text-white">
        Panel de administración - Fotografía AV
    </footer>

</body>
</html>
@stack('scripts')
