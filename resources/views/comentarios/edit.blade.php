@extends('layouts.app')
<style>
    .star-rating {
        display: flex;
        flex-direction: row-reverse;
        gap: 0.25rem;
        user-select: none;
    }

    .star-rating input[type="radio"] {
        display: none;
    }

    .star-rating label {
        color: #ccc;
        cursor: pointer;
        transition: color 0.2s;
        font-size: 2rem;
    }

    .star-rating label:hover,
    .star-rating label:hover ~ label {
        color: #ffc107;
    }

    .star-rating input[type="radio"]:checked ~ label,
    .star-rating input[type="radio"]:checked ~ label ~ label {
        color: #ffc107;
    }
</style>

@section('content')
    <div class="container py-4">
        <h2 class="text-center mb-4 text-white">Editar Comentario</h2>

        <a href="{{ route('comentarios.index', ['mine' => 1]) }}" class="btn btn-secondary mb-3">
            ← Volver a mis comentarios
        </a>

        <div class="card border-0 shadow-sm">
            <div class="card-header">
                Editar Comentario
            </div>
            <form method="POST" action="{{ route('comentarios.update', ['comentario' => $comentario->comentario_id]) }}">
                @csrf
                @method('PUT')

                <div class="card-body">
                    <label for="comentario" class="form-label">Comentario</label>
                    <textarea name="comentario" rows="3" class="form-control" required>{{ old('comentario', $comentario->comentario) }}</textarea>
                    @error('comentario')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                    <label class="mt-3 d-block">Valoración:</label>
                    <div class="star-rating d-flex justify-content-start gap-1" style="font-size: 2rem;">
                        @for ($i = 5; $i >= 1; $i--)
                            <input type="radio" 
                                   id="valoracion{{ $i }}" 
                                   name="valoracion" 
                                   value="{{ $i }}" 
                                   {{ old('valoracion', $comentario->valoracion) == $i ? 'checked' : '' }} />
                            <label for="valoracion{{ $i }}" style="cursor:pointer;">★</label>
                        @endfor
                    </div>
                    @error('valoracion')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="card-footer d-flex justify-content-end">
                    <button class="btn btn-primary">Actualizar</button>
                </div>
            </form>
        </div>
    </div>
@endsection
