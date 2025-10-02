@extends('layouts.app')
<style>
    .star-rating {
        display: flex;
        flex-direction: row;
        gap: 0.25rem;
        font-size: 2rem;
        user-select: none;
    }

    /* Ocultamos inputs */
    .star-rating input[type="radio"] {
        display: none;
    }

    /* Estilo de las estrellas */
    .star-rating label {
        color: #ccc;
        cursor: pointer;
        transition: color 0.2s;
    }

    /* Hover: cambiar color de la estrella y todas las anteriores */
    .star-rating label:hover,
    .star-rating label:hover~label {
        color: #ffc107;
    }

    /* Estrellas seleccionadas: pintamos la estrella y todas las anteriores */
    .star-rating input[type="radio"]:checked~label,
    .star-rating input[type="radio"]:checked~label~label {
        color: #ffc107;
    }

    /* Para que la selección pinte de izquierda a derecha,
       necesitamos invertir el orden visual, pero el HTML lo dejamos normal */
    .star-rating {
        flex-direction: row-reverse;
    }

    /* Y los labels en orden inverso */
    .star-rating label {
        /* Para que el hover funcione desde la estrella hacia la izquierda */
        order: initial;
    }
</style>

</style>
@php
    $order = request('order', 'recent');
    $mine = request()->boolean('mine');
    //clases bootstrap
    // estilo botones
    $btnMineClass = $mine ? 'btn btn-light text-dark active' : 'btn btn-outline-light text-white';

    $btnReciente = $order === 'old' ? 'btn btn-outline-light text-white' : 'btn btn-light text-dark active';

    $btnAntiguo = $order === 'old' ? 'btn btn-light text-dark active' : 'btn btn-outline-light text-white';

    // Ruta de Mis comentarios
    $toggleMineUrl = route('comentarios.index', [
        'order' => $order,
        'mine' => $mine ? null : 1,
    ]);
@endphp

@section('content')
    <div class="container py-4">
        <h2 class="text-center mb-4 text-white">Comentarios</h2>
        <a href="{{ url('/') }}" class="btn btn-secondary mb-3">
            ← Volver al inicio
        </a>
        <div class="row g-4">
            {{-- Formulario --}}
            <div class="col-md-6">
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Escribe un comentario</h5>
                        @auth <small class="text-muted d-block mb-2">Usuario: {{ Auth::user()->name }}</small> @endauth

                        @auth
                            <form method="POST" action="{{ route('comentarios.store') }}">
                                @csrf
                                <textarea name="comentario" class="form-control" rows="3" placeholder="Tu comentario…" required></textarea>
                                @error('comentario')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror

                                <label class="mt-2 d-block">Valoración:</label>
                                <div class="star-rating d-flex justify-content-start gap-1">
                                    @for ($i = 5; $i >= 1; $i--)
                                        <input type="radio" id="valoracion{{ $i }}" name="valoracion"
                                            value="{{ $i }}" {{ old('valoracion') == $i ? 'checked' : '' }} required>
                                        <label for="valoracion{{ $i }}"
                                            aria-label="{{ $i }} estrella(s)">★</label>
                                    @endfor
                                </div>


                                @error('valoracion')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror


                                <button class="btn btn-primary w-100 mt-2">Enviar</button>
                            </form>

                            @if (session('success'))
                                <div class="alert alert-success mt-2">{{ session('success') }}</div>
                            @endif
                        @else
                            <p class="text-muted">Debes <a
                                    href="{{ route('social.redirect', ['provider' => 'google']) }}">iniciar sesión con
                                    Google</a>para comentar.</p>
                        @endauth
                    </div>
                </div>

                {{-- Botón Mis comentarios / Ver todos --}}
                <a href="{{ $toggleMineUrl }}" class="{{ $btnMineClass }} mb-3">
                    {{ $mine ? 'Ver todos los comentarios' : 'Mis comentarios' }}
                </a>
                {{-- Tabla con los comentarios propios --}}
                @if ($mine && $comentarios->count())
                    <h5 class="text-white mb-2">Tus comentarios</h5>
                   <table class="table table-dark table-hover text-center table-sm align-middle">
    <thead>
        <tr>
            <th>Comentario</th>
            <th>Valoración</th>
            <th>Fecha</th>
            <th colspan="2">Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($comentarios as $cmt)
            <tr>
                <td class="text-start">{{ Str::limit($cmt->comentario, 60) }}</td>
                <td>
                    @for ($i = 1; $i <= 5; $i++)
                        <span class="{{ $i <= $cmt->valoracion ? 'text-warning' : 'text-secondary' }}">★</span>
                    @endfor
                </td>
                <td>{{ $cmt->created_at->format('d/m/Y') }}</td>
                <td>
                    <a href="{{ route('comentarios.edit', ['comentario' => $cmt->comentario_id]) }}" class="btn btn-sm btn-outline-primary" title="Editar">
                        <img src="{{ asset('img/iconos/icono-editar.png') }}" width="22" alt="Editar">
                    </a>
                </td>
                <td>
                    <form method="POST" action="{{ route('comentarios.destroy', ['comentario' => $cmt->comentario_id]) }}" onsubmit="return confirm('¿Eliminar este comentario?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" title="Eliminar">
                            <img src="{{ asset('img/iconos/icono-delete.png') }}" width="22" alt="Eliminar">
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

                    <div class="d-flex justify-content-center">
                        {{ $comentarios->withQueryString()->links('vendor.pagination.bootstrap-5') }}
                    </div>
                @endif
            </div>

            {{-- Listado general y filtros --}}
            <div class="col-md-6">
                <div class="btn-group w-100 mb-3">
    <a href="{{ route('comentarios.index', ['order' => 'recent']) }}"
        class="{{ $order === 'recent' ? 'btn btn-light text-dark active' : 'btn btn-outline-light text-white' }}">
        Reciente
    </a>
    <a href="{{ route('comentarios.index', ['order' => 'old']) }}"
        class="{{ $order === 'old' ? 'btn btn-light text-dark active' : 'btn btn-outline-light text-white' }}">
        Antiguo
    </a>
    <a href="{{ route('comentarios.index', ['order' => 'best']) }}"
        class="{{ $order === 'best' ? 'btn btn-light text-dark active' : 'btn btn-outline-light text-white' }}">
        Mejores valoraciones
    </a>
</div>


                @forelse($comentarios as $comentario)
                    <div class="card shadow-sm border-0 mb-3">
                        <div class="card-body d-flex gap-3">
                            {{-- Avatar de usuaruo --}}
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                                style="min-width:48px;height:48px;">
                                {{ strtoupper(substr($comentario->users->name ?? 'I', 0, 1)) }}
                            </div>

                            <div class="flex-grow-1">
                                <p class="mb-1 fs-5">{{ $comentario->comentario }}</p>
                                @if ($comentario->valoracion)
                                    <div class="mb-1">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <span
                                                class="{{ $i <= $comentario->valoracion ? 'text-warning' : 'text-secondary' }}">★</span>
                                        @endfor
                                    </div>
                                @endif
                                <small class="text-muted">
                                    {{ $comentario->users->name ?? 'Invitado' }} •
                                    {{ $comentario->created_at?->diffForHumans() }}
                                </small>

                            </div>
                        </div>
                    </div>
                @empty
                    <div class="alert alert-info text-center">Aún no hay comentarios.</div>
                @endforelse

                <div class="d-flex justify-content-center">
                    {{ $comentarios->withQueryString()->links('vendor.pagination.bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
@endsection
