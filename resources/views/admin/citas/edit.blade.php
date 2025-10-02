@extends('layouts.admin')

@php
    use Carbon\Carbon;
@endphp
@section('content')
    <div class="container mt-5">
        <div class="card shadow-lg bg-dark text-white">
            <div class="card-header text-center">
                <h1 class="mb-0">📅 Reagendar cita</h1>
                <h3>
                    <small>Usuario: <strong>{{ $voucher->usuario->name }}</strong></small>
                </h3>
            </div>

            <div class="card-body">
                <form action="{{ route('admin.citas.update', $voucher->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Fecha --}}
                    <div class="mb-4">
                        <label for="fecha" class="form-label">Nueva fecha</label>
                        <input type="text" id="fecha" name="fecha"
                            class="form-control @error('fecha') is-invalid @enderror"
                            value="{{ old('fecha', $voucher->cita->fecha ?? '') }}" required>
                        @error('fecha')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Hora disponible --}}
                    <div class="mb-4">
                        <label for="hora" class="form-label">Hora disponible</label>
                        <select name="hora" id="hora" class="form-select @error('hora') is-invalid @enderror"
                            required>
                            {{-- En la vista edit.blade.php --}}
                            @foreach ($horariosDisponibles as $hora => $disponible)
                                @php
                                    // Formato correcto 12h con am/pm
                                    $horaFormatted = Carbon::createFromFormat('h:ia', $hora)->format('h:i A');
                                    $horaActual = Carbon::parse($voucher->cita->hora)->format('h:ia');
                                @endphp
                                <option value="{{ $hora }}" {{ $hora === $horaActual ? 'selected' : '' }}
                                    {{ $disponible ? '' : 'disabled' }}>
                                    {!! $disponible ? '🟢' : '🔴' !!} {{ $horaFormatted }}
                                </option>
                            @endforeach

                        </select>
                        @error('hora')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>


                    {{-- Botones --}}
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.citas.index') }}" class="btn btn-outline-light">
                            ← Cancelar
                        </a>
                        <button type="submit" class="btn btn-success">
                            💾 Guardar cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const inputFecha = document.querySelector('#fecha');
            const selectHora = document.querySelector('#hora');
            const lugarId = {{ $voucher->cita->lugar_id }};
            const citaId = {{ $voucher->cita->id }};

            flatpickr(inputFecha, {
                dateFormat: "Y-m-d",
                disable: [
                    function(date) {
                        const disponibles = @json($fechasDisponibles);
                        return !disponibles.includes(date.toISOString().split('T')[0]);
                    }
                ],
                locale: "es",
                onChange: function(selectedDates, dateStr) {
                    if (!dateStr) return;

                    fetch(
                            `/admin/horarios-disponibles?fecha=${dateStr}&lugar_id=${lugarId}&cita_id=${citaId}`
                        )
                        .then(response => response.json())
                        .then(data => {
                            selectHora.innerHTML = ''; // Limpiar

                            // 💡 Obtener hora actual de la cita
                            const horaActual =
                                "{{ old('hora', substr($voucher->cita->hora, 0, 5)) }}";

                            data.forEach(item => {
                                const option = document.createElement('option');
                                option.value = item.hora;
                                option.disabled = !item.disponible;
                                option.textContent = (item.disponible ? '🟢' : '🔴') + ' ' +
                                    item.hora;

                                // ✅ Marcar la hora actual como seleccionada
                                if (item.hora === horaActual) {
                                    option.selected = true;
                                }

                                selectHora.appendChild(option);
                            });
                        });

                }
            });
            const fechaInicial = inputFecha.value;
            if (fechaInicial) {
                inputFecha._flatpickr.setDate(fechaInicial, true); // El `true` dispara onChange
            }

        });
    </script>
@endpush
