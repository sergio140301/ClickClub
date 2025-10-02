@extends('layouts.app')

@section('content')
    <div class="container">
        <h1 class="text-white">Editar Lugar</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.lugares.update', $lugar->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nombre" class="form-label text-white">Nombre del lugar</label>
                <input type="text" name="nombre" id="nombre" class="form-control bg-dark text-white border-secondary"
                    value="{{ old('nombre', $lugar->nombre) }}" required>
            </div>

            <div class="mb-3">
                <label for="precio" class="form-label text-white">Precio</label>
                <input type="number" step="0.01" name="precio" id="precio"
                    class="form-control bg-dark text-white border-secondary" value="{{ old('precio', $lugar->precio) }}"
                    required>
            </div>

            {{-- <div class="mb-3 form-check">
            <input type="checkbox" name="seleccionado" id="seleccionado" class="form-check-input"
                {{ old('seleccionado', $lugar->seleccionado) ? 'checked' : '' }}>
            <label for="seleccionado" class="form-check-label text-white">Seleccionado</label>
        </div> --}}

            <button type="submit" class="btn btn-success">Actualizar Lugar</button>
            <a href="{{ route('admin.lugares.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
@endsection
