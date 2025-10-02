@extends('layouts.app')

@php
    // botones para para ver mis preguntas , antiguedades y recientes
    $btnMis = $mine ? 'btn btn-light text-dark active' : 'btn btn-outline-light text-white';

    $btnReciente = $order === 'old' ? 'btn btn-outline-light text-white' : 'btn btn-light text-dark active';

    $btnAntiguo = $order === 'old' ? 'btn btn-light text-dark active' : 'btn btn-outline-light text-white';

    //  Url entre “todas” y “mis” preguntas
    $toggleMine = route('preguntas.index', [
        'order' => $order,
        'mine' => $mine ? null : 1,
    ]);
@endphp

@section('content')
    <div class="container py-4">
        <h2 class="text-center mb-4 text-white">Preguntas Frecuentes</h2>


        <a href="{{ url('/') }}" class="btn btn-secondary mb-3">
            ← Volver al inicio
        </a>



        {{-- Buscador --}}
        <form method="GET" action="{{ route('preguntas.index') }}" class="input-group mb-3">
            {{-- campo de texto --}}
            <input type="text" name="q" class="form-control" placeholder="Busca una palabra clave..."
                value="{{ $q ?? '' }}">

            {{--  filtros actuales --}}
            <input type="hidden" name="order" value="{{ $order }}">
            @if ($mine)
                <input type="hidden" name="mine" value="1">
            @endif

            <button class="btn btn-outline-light" type="submit">
                <i class="fas fa-search"></i>
            </button>
        </form>



        <div class="row g-4">
            {{--  Frm preguntas y Preguntas frecuentes --}}
            <div class="col-md-7">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Escribe tu pregunta</h5>

                        {{-- sesión como invitado --}}
                        @guest
                            <p class="text-muted">Debes <a href="{{ route('social.redirect', ['provider' => 'google']) }}">iniciar sesión con Google</a>.</p>
                        @else
                            <small class="text-muted d-block mb-2">Usuario: {{ Auth::user()->name }}</small>

                            {{-- txtArea para pregunta --}}
                            <form method="POST" action="{{ route('preguntas.store') }}">
                                @csrf
                                <textarea name="pregunta" class="form-control" rows="2" placeholder="Escribe tu pregunta…" required></textarea>
                                @error('pregunta')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror

                                <button class="btn btn-primary w-100 mt-2">Enviar</button>
                            </form>

                            @if (session('success'))
                                <div class="alert alert-success mt-2">{{ session('success') }}</div>
                            @endif
                        @endguest
                    </div>
                </div>



            </div>

            {{-- PREGUNTAS --}}
            <div class="col-md-5">
                {{-- filtros de ANTIGUO Y RECIENTE --}}
                <div class="btn-group w-100 mb-3">
                    <a href="{{ $toggleMine }}" class="{{ $btnMis }}">
                        {{ $mine ? 'Ver todas' : 'Mis preguntas' }}
                    </a>
                    <a href="{{ route('preguntas.index', ['order' => 'recent', 'mine' => $mine ? 1 : null]) }}"
                        class="{{ $btnReciente }}">Reciente</a>
                    <a href="{{ route('preguntas.index', ['order' => 'old', 'mine' => $mine ? 1 : null]) }}"
                        class="{{ $btnAntiguo }}">Antiguo</a>
                </div>

                {{-- tabla de mis preguntas del usauiro --}}
                @if ($mine)
                    <table class="table table-dark table-hover text-center table-sm align-middle mb-4">
                        <thead>
                            <tr>
                                <th>Pregunta</th>
                                <th>Respuesta</th>
                                <th>Fecha</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($preguntas as $p)
                                <tr>
                                    <td class="text-start">{{ Str::limit($p->pregunta, 60) }}</td>
                                    <td class="text-start">
                                        @if ($p->respuesta)
                                            {{ Str::limit($p->respuesta, 60) }}
                                        @else
                                            <span class="text-warning">Pendiente&nbsp;de&nbsp;respuesta</span>
                                        @endif
                                    </td>
                                    <td>{{ $p->created_at->format('d/m/y') }}</td>
                                    <td>
                                        {{-- Botón Editar con ícono --}}
                                        <a href="{{ route('preguntas.edit', $p) }}"
                                            class="btn btn-sm btn-outline-primary me-1" title="Editar">
                                            <img src="{{ asset('img/iconos/icono-editar.png') }}" width="25"
                                                alt="Editar">
                                        </a>

                                        {{-- Botón Eliminar con ícono --}}
                                        <form method="POST" action="{{ route('preguntas.destroy', $p) }}" class="d-inline"
                                            onsubmit="return confirm('¿Eliminar esta pregunta?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" title="Eliminar">
                                                <img src="{{ asset('img/iconos/icono-delete.png') }}" width="25"
                                                    alt="Eliminar">
                                            </button>
                                        </form>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">Sin preguntas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                @endif


                {{-- tabla del usuario cuando muestran cuando NO se ha filtrado “Mis preguntas” --}}
                @unless ($mine)
                    @forelse($preguntas as $p)
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-header bg-dark text-white">
                                {{ $p->pregunta }}
                            </div>
                            <div class="card-body">
                                @if ($p->respuesta)
                                    <p class="mb-0">
                                        <strong>Respuesta:</strong><br>
                                        {{ $p->respuesta }}
                                    </p>
                                @endif
                            </div>
                            <div class="card-footer text-muted small">
                                {{ $p->users->name ?? 'Invitado' }} · {{ $p->created_at->diffForHumans() }}
                            </div>
                        </div>
                    @empty
                        <div class="alert alert-info text-center">Aún no hay preguntas.</div>
                    @endforelse
                @endunless

                <div class="d-flex justify-content-center">
                    {{ $preguntas->withQueryString()->links('vendor.pagination.bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
@endsection
