@extends('layouts.app')

@php
    //  Clases para los filtros 
    $btnAnswered = $status === 'answered' ? 'btn btn-light text-dark active'
                                          : 'btn btn-outline-light text-white';
    $btnPending  = $status === 'pending'  ? 'btn btn-light text-dark active'
                                          : 'btn btn-outline-light text-white';

    //  la url con el filtro 
    function filtro($userId, $status){
        return route('admin.usuarios.preguntasUser', [
            'user'   => $userId,
            'status' => $status !== 'all' ? $status : null,
        ]);
    }
@endphp

@section('content')
<div class="container py-4">
    <h3 class="mb-4 text-white">
        Preguntas de {{ $user->name }} ({{ $preguntas->total() }})
    </h3>

   {{-- Botón de regreso al listado de usuarios   --}}
    <a href="{{ route('admin.usuarios.index') }}" class="btn btn-secondary mb-3">
        ← Volver a usuarios
    </a>

    <!--  Filtros de estado -->
    <div class="btn-group w-100 mb-4">
        <a href="{{ filtro($user->usuario_id, 'pending')  }}"  class="{{ $btnPending  }}">Sin responder</a>
        <a href="{{ filtro($user->usuario_id, 'answered') }}"  class="{{ $btnAnswered }}">Respondidas</a>
    </div>

    <!--  Tarjetas con preguntas  -->
    @forelse ($preguntas as $p)
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-dark text-white">{{ $p->pregunta }}</div>

            <div class="card-body">
                @if($p->respuesta)
                    <p class="mb-0">
                        <strong>Respuesta:</strong><br>
                        {{ $p->respuesta }}
                    </p>
                @else
                    <form method="POST" action="{{ route('preguntasUser.update', $p) }}">
                        @csrf @method('PUT')
                        <textarea name="respuesta" class="form-control mb-2" rows="3"
                                  placeholder="Escribe una respuesta…" required></textarea>
                        <button class="btn btn-primary btn-sm">Guardar</button>
                    </form>
                @endif
            </div>

            <div class="card-footer text-muted small">
                Preguntada el {{ $p->created_at->format('d/m/Y') }}
            </div>
        </div>
    @empty
        <div class="alert alert-info">No hay preguntas para este filtro.</div>
    @endforelse

    <div class="d-flex justify-content-center">
        {{ $preguntas->links('vendor.pagination.bootstrap-5') }}
    </div>

    @if(session('success'))
        <div class="alert alert-success mt-3">{{ session('success') }}</div>
    @endif
</div>
@endsection
