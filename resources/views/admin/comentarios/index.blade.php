@extends('layouts.app')

@php
    $btnAll = $status === 'all' ? 'btn btn-light text-dark active' : 'btn btn-outline-light text-white';
@endphp

@section('content')
    <div class="container py-4">

        <h2 class="text-white mb-4">
            Todos los comentarios ({{ $comentarios->total() }})
        </h2>

        <a href="{{ url('/') }}" class="btn btn-secondary mb-3">
            ← Volver al inicio
        </a>

        {{-- Buscador y filtros --}}
        <form method="GET" action="{{ route('admin.comentarios.index') }}" class="row g-2 mb-4">
            <div class="col-md-6">
                <input type="text" name="q" class="form-control" placeholder="Buscar por comentario o usuario"
                    value="{{ request('q') }}">
            </div>

            <div class="col-md-3">
                <select name="order" class="form-select">
                    <option value="recent" {{ request('order') === 'recent' ? 'selected' : '' }}>Más recientes</option>
                    <option value="old" {{ request('order') === 'old' ? 'selected' : '' }}>Más antiguos</option>
                    <option value="best" {{ request('order') === 'best' ? 'selected' : '' }}>Mejores valoraciones</option>
                </select>
            </div>

            <div class="col-md-3">
                <button class="btn btn-primary w-100">Buscar</button>
            </div>
        </form>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @forelse ($comentarios as $comentario)
            <div class="card mb-3">
                <div class="card-header bg-dark text-white">
                    Usuario: {{ $comentario->users->name ?? 'Invitado' }}
                </div>
                <div class="card-body">
                    {{ $comentario->comentario }}

                    @if ($comentario->valoracion)
                        <div class="mt-2">
                            @for ($i = 1; $i <= 5; $i++)
                                <span class="{{ $i <= $comentario->valoracion ? 'text-warning' : 'text-secondary' }}" style="font-size: 1.5rem;">
                                    ★
                                </span>
                            @endfor
                        </div>
                    @endif
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <small>{{ $comentario->created_at->format('d/m/Y') }}</small>

                    <form method="POST" action="{{ route('admin.comentarios.destroy', $comentario) }}"
                        onsubmit="return confirm('¿Eliminar este comentario?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Eliminar</button>
                    </form>
                </div>
            </div>
        @empty
            <p>No hay comentarios</p>
        @endforelse

        <div class="d-flex justify-content-center">
            {{ $comentarios->links('vendor.pagination.bootstrap-5') }}
        </div>
    </div>
@endsection
