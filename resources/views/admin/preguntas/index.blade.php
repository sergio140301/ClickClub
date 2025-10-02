@extends('layouts.app')

@php
    $btnAll = $status === 'all' ? 'btn btn-light text-dark active' : 'btn btn-outline-light text-white';
    $btnAnswered = $status === 'answered' ? 'btn btn-light text-dark active' : 'btn btn-outline-light text-white';
    $btnPending = $status === 'pending' ? 'btn btn-light text-dark active' : 'btn btn-outline-light text-white';
@endphp

@section('content')
    <div class="container py-4">
        <h2 class="text-white mb-4">Todas las preguntas ({{ $preguntas->total() }})</h2>

        {{-- boton para inico --}}
        <a href="{{ url('/') }}" class="btn btn-secondary mb-3">
            ← Volver al inicio
        </a>
        {{-- Buscador --}}
        <form method="GET" action="{{ route('admin.preguntas.index') }}" class="input-group mb-3">
            <input type="text" name="q" class="form-control" placeholder="Buscar por palabra clave…"
                value="{{ $q ?? '' }}">

            {{--  filtro  --}}
            <input type="hidden" name="status" value="{{ $status ?? 'all' }}">

            <button class="btn btn-outline-light" type="submit">
                <i class="fas fa-search"></i>
            </button>
        </form>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- Filtros --}}
        <div class="btn-group w-100 mb-4">
            <a href="{{ route('admin.preguntas.index', ['status' => 'all']) }}" class="{{ $btnAll }}">Todas</a>
            <a href="{{ route('admin.preguntas.index', ['status' => 'pending']) }}" class="{{ $btnPending }}">Sin
                responder</a>
            <a href="{{ route('admin.preguntas.index', ['status' => 'answered']) }}"
                class="{{ $btnAnswered }}">Respondidas</a>
        </div>

        {{-- Tarjetas --}}
        @forelse ($preguntas as $p)
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-dark text-white d-flex justify-content-between">
                    {{ $p->pregunta }}
                    <span class="badge bg-secondary">{{ $p->users->name ?? 'Invitado' }}</span>
                </div>

                {{-- FORMULARIO UPDATE --}}
                @if ($status === 'pending')
                    <form method="POST" action="{{ route('admin.preguntas.update', [$p, 'status' => $status]) }}"
                        class="d-inline">
                        @csrf
                        @method('PUT')

                        <input type="hidden" name="status" value="{{ $status }}">

                        <div class="card-body">
                            <label class="form-label">Respuesta</label>
                            <textarea name="respuesta" rows="4" class="form-control" required>{{ old('respuesta', $p->respuesta) }}</textarea>
                        </div>

                        <div class="card-footer d-flex justify-content-between align-items-center">
                            <small class="text-muted">Preguntada el {{ $p->created_at->format('d/m/Y') }}</small>

                            <div class="btn-group">
                                <button class="btn btn-primary btn-sm">Guardar</button>
                            </div>

                        </div>

                    </form>
                @else
                    {{-- vista solo‑lectura para “all” y “answered” --}}
                    <div class="card-body">
                        <label class="form-label">Respuesta</label>
                        <textarea class="form-control" rows="4" disabled> {{ $p->respuesta ?? 'Sin respuesta aún.' }}</textarea>
                    </div>

                    <div class="card-footer d-flex justify-content-between align-items-center">
                        <small class="text-muted">Preguntada el {{ $p->created_at->format('d/m/Y') }}</small>

                        <div class="btn-group">
                            <a href="{{ route('admin.preguntas.edit', $p) }}" class="btn btn-sm btn-outline-primary">
                                <img src="{{ asset('img/iconos/icono-editar.png') }}" width="22" alt="Editar">
                            </a>

                            <form method="POST" action="{{ route('admin.preguntas.destroy', $p) }}"
                                onsubmit="return confirm('¿Eliminar esta pregunta?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger ms-1">
                                    <img src="{{ asset('img/iconos/icono-delete.png') }}" width="22" alt="Eliminar">
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            </div>
        @empty
            <div class="alert alert-info">No hay preguntas para mostrar.</div>
        @endforelse


        {{-- Paginación --}}
        <div class="d-flex justify-content-center">
            {{ $preguntas->links('vendor.pagination.bootstrap-5') }}
        </div>
    </div>
@endsection
