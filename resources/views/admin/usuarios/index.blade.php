@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h2 class="text-center mb-4 text-white">Usuarios</h2>

        <a href="{{ url('/') }}" class="btn btn-secondary mb-3">
            ← Volver al inicio
        </a>

        @if(session('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif
        {{-- TABLA --}}
        <table class="table table-striped shadow-sm">

            {{-- encabezado--}}
            <thead class="table-dark">
                <tr>
                    <th>Rol</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Preguntas<br>sin responder</th>
                    <th>Fecha de Registro</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($usuarios as $user)
                    <tr>
                        <td>{{ $user->rol }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>

                        
                        <td>
                            <a>
                                {{ $user->pendientes_count }}
                            </a>
                        </td>

                        <td>{{ $user->created_at->format('d/m/Y') }}</td>
                        <td><div class="btn-group">
                   
                    {{-- Botón eliminar --}}
                    <form method="POST" action="{{ route('admin.usuarios.destroy', $user) }}"
                          onsubmit="return confirm('¿Eliminar este Usuario?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger ms-1">
                            <img src="{{ asset('img/iconos/icono-delete.png') }}" width="25" alt="Eliminar">
                        </button>
                    </form>
                </div></td>
                    </tr>
                @endforeach
            </tbody>

        </table>

        <div class="d-flex justify-content-center">
            {{ $usuarios->links('vendor.pagination.bootstrap-5') }}
        </div>
    </div>
@endsection
