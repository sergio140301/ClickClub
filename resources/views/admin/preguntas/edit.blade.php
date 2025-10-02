@extends('layouts.app')

@section('content')
    <div class="container py-4">

        {{-- Botón volver con filtro y página --}}
        <a href="{{ request('return', route('admin.preguntas.index')) }}" class="btn btn-secondary mb-3">
            ← Volver a todas las preguntas
        </a>

        {{-- Mensaje de éxito --}}
        @if (session('success'))
            <div class="alert alert-success mt-3">{{ session('success') }}</div>
        @endif

        {{-- Tarjeta de la pregunta --}}
        <div class="card border-0 shadow-sm">

            {{-- Encabezado con la pregunta y el usuario --}}
            <div class="card-header bg-dark text-white">
                {{ $preguntaf->pregunta }}
                <span class="badge bg-secondary float-end">
                    {{ $preguntaf->users->name ?? 'Invitado' }}
                </span>
            </div>

            {{-- Formulario de actualización --}}
            <form method="POST" action="{{ route('admin.preguntas.update', $preguntaf) }}" class="d-inline">
                @csrf
                @method('PUT')

                {{-- Campo oculto para redirección (mantener filtro y página) --}}
                <input type="hidden" name="return" value="{{ request('return', route('admin.preguntas.index')) }}">

                <div class="card-body">
                    <label class="form-label">Respuesta</label>
                    <textarea name="respuesta" rows="4" class="form-control" required>{{ old('respuesta', $preguntaf->respuesta) }}</textarea>
                </div>

                <div class="card-footer d-flex justify-content-end gap-2">
                    <button class="btn btn-primary btn-sm">Actualizar</button>
            </form>

            {{-- Botón eliminar --}}
            <form method="POST" action="{{ route('admin.preguntas.destroy', $preguntaf) }}"
                  onsubmit="return confirm('¿Eliminar esta pregunta?')" class="d-inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm">
                    <img src="{{ asset('img/iconos/icono-delete.png') }}" width="20">
                </button>
            </form>
        </div>
    </div>
@endsection
