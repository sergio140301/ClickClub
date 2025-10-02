@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="text-white">Agregar Tipo de Sesión</h1>

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
               <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('tiposesion.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="NombreSesion" class="form-label text-white">Nombre</label>
            <input type="text" name="NombreSesion" id="NombreSesion" class="form-control bg-dark text-white border-secondary" value="{{ old('NombreSesion') }}" required>
        </div>

        <div class="mb-3">
            <label for="Descripcion" class="form-label text-white">Descripción (opcional)</label>
            <textarea name="Descripcion" id="Descripcion" class="form-control bg-dark text-white border-secondary">{{ old('Descripcion') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="precio" class="form-label text-white">Precio</label>
            <input type="number" step="0.01" min="0" name="precio" id="precio" class="form-control bg-dark text-white border-secondary" value="{{ old('precio') }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="{{ route('tiposesion.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
