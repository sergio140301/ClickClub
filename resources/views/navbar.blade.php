<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ url('/') }}">
            <img src="{{ asset('img/img/marca-av-sin fondo.png') }}" alt="Logo AV" style="width:100px;">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                {{-- Mostrar a invitados y a usuarios  --}}
                @if (!Auth::check() || Auth::user()->rol !== 'ADMIN')
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('preguntas.index') }}">Preguntas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('comentarios.index') }}">Comentarios</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('usuario.resumen') }}">Mi Sesión</a>
                    </li>
                @endif

                {{-- Enlaces  para ADMIN --}}
                @auth
                    @if (Auth::user()->rol === 'ADMIN')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.usuarios.index') }}">Usuarios</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.preguntas.index') }}">Ver todas las preguntas</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.comentarios.index') }}">Ver todos los comentarios</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.citas.index') }}">Citas agendadas</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('tiposesion.index') }}">Tipos de Sesión</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('lugares.index') }}">Tipos de Lugares</a>
                        </li>
                    @endif
                @endauth
            </ul>


            @auth
                <span class="text-white">
                    Nombre: {{ Auth::user()->name }} ROL: ({{ strtoupper(Auth::user()->rol) }})
                </span>

                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button class="btn btn-outline-danger">Cerrar sesión</button>
                </form>
            @else
                {{-- Queda solo el botón Google --}}
                <form action=""><a href="{{ route('social.redirect', ['provider' => 'google']) }}"
                        class="btn btn-danger w-100">Entrar con Google</a></form>

                {{-- <a href="{{ route('social.redirect', ['provider' => 'facebook']) }}" class="btn btn-primary">Iniciar sesión
                    con Facebook</a> --}}

            @endauth
        </div>
    </div>
</nav>
