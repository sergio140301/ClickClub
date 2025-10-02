@extends('layouts.app')

@section('content')
    <div class="container">
        <h1 class="text-white">Gestión de Lugares</h1>

        <div class="d-flex justify-content-start gap-2 mb-3">
            <a href="{{ url('/') }}" class="btn btn-secondary">Regresar al inicio</a>
            <a href="{{ route('admin.lugares.create') }}" class="btn btn-primary">Agregar Nuevo Lugar</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($lugares->isEmpty())
            <div class="alert alert-warning">No hay lugares registrados aún.</div>
        @else
            <table class="table table-bordered table-dark text-white">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Precio</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($lugares as $lugar)
                        <tr>
                            <td>{{ $lugar->id }}</td>
                            <td>{{ $lugar->nombre }}</td>
                            <td>${{ number_format($lugar->precio, 2) }}</td>
                            <td>
                                <a href="{{ route('admin.lugares.edit', $lugar) }}" class="btn btn-sm btn-warning">Editar</a>
                                <form action="{{ route('admin.lugares.destroy', $lugar) }}" method="POST"
                                    style="display:inline-block;"
                                    onsubmit="return confirm('¿Seguro que deseas eliminar este lugar?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
