@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="text-white">Tipos de Sesión</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('tiposesion.create') }}" class="btn btn-primary mb-3">Agregar Nuevo Tipo de Sesión</a>

    <table class="table table-bordered table-dark text-white">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Precio</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tipos as $tipo)
            <tr>
                <td>{{ $tipo->id }}</td>
                <td>{{ $tipo->NombreSesion }}</td>
                <td>{{ $tipo->Descripcion }}</td>
                <td>${{ number_format($tipo->precio, 2) }}</td>

                <td>
                    <a href="{{ route('tiposesion.edit', $tipo) }}" class="btn btn-sm btn-warning">Editar</a>

                    <form action="{{ route('tiposesion.destroy', $tipo) }}" method="POST" style="display:inline-block" onsubmit="return confirm('¿Seguro que quieres eliminar este tipo?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" type="submit">Borrar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
