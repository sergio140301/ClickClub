@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <a href="{{ route('preguntas.index', ['mine' => 1]) }}" class="btn btn-secondary mb-3">← Volver a Mis Preguntas</a>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card shadow-sm">
            <div class="card-header">
                Editar Pregunta
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('preguntas.update', $preguntaf) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="pregunta" class="form-label">Pregunta</label>
                        <textarea name="pregunta" id="pregunta" rows="3" class="form-control" required>{{ old('pregunta', $preguntaf->pregunta) }}</textarea>
                        @error('pregunta')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <button class="btn btn-primary">Actualizar Pregunta</button>
                </form>
            </div>
        </div>
    </div>
@endsection
