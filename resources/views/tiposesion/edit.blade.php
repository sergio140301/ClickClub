@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="text-white">Editar Tipo de Sesión</h1>

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
               <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('tiposesion.update', $tiposesion) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="NombreSesion" class="form-label text-white">Nombre</label>
            <input type="text" name="NombreSesion" id="NombreSesion" class="form-control bg-dark text-white border-secondary" value="{{ old('NombreSesion', $tiposesion->NombreSesion) }}" required>
        </div>

        <div class="mb-3">
            <label for="Descripcion" class="form-label text-white">Descripción (opcional)</label>
            <textarea name="Descripcion" id="Descripcion" class="form-control bg-dark text-white border-secondary">{{ old('Descripcion', $tiposesion->Descripcion) }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">Actualizar</button>
        <a href="{{ route('tiposesion.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
