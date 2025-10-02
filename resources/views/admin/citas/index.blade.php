@extends('layouts.admin')

@section('content')
    <div class="container mt-5">
        <h2 class="mb-4 text-white text-center bg-dark py-3 rounded shadow">
            Citas agendadas por usuarios
        </h2>
        <a href="{{ url('/') }}" class="btn btn-secondary mb-3">← Regresar al inicio</a>

        {{-- Totales --}}
        <div class="mb-3 text-center">
            <span class="badge bg-warning text-dark me-3" style="font-size: 1.1rem;">
                Pendientes: {{ $totalPendientes }}
            </span>
            <span class="badge bg-success" style="font-size: 1.1rem;">
                Finalizadas: {{ $totalFinalizadas }}
            </span>
        </div>

        {{-- Filtros de estado --}}
        <div class="btn-group mb-3 justify-content-center d-flex">
            <a href="{{ route('admin.citas.index', ['estado' => 'pendiente']) }}"
                class="btn btn-outline-warning {{ $estado === 'pendiente' ? 'active' : '' }}">
                Pendientes
            </a>
            <a href="{{ route('admin.citas.index', ['estado' => 'cumplido']) }}"
                class="btn btn-outline-success {{ $estado === 'cumplido' ? 'active' : '' }}">
                Finalizadas
            </a>
        </div>

        <table class="table table-bordered table-hover align-middle text-center">
            <thead class="table-dark">
                <tr>
                    <th>Usuario</th>
                    <th>Sesión</th>
                    <th>Lugar</th>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Método de Pago</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($vouchers as $voucher)
                    <tr>
                        <td>{{ $voucher->usuario->name ?? 'N/A' }}</td>
                        <td>{{ $voucher->tipoSesion->NombreSesion ?? 'N/A' }}</td>
                        <td>{{ $voucher->lugar->nombre ?? 'N/A' }}</td>
                        <td>{{ $voucher->cita->fecha ?? 'N/A' }}</td>
                        <td>{{ $voucher->cita->hora ?? 'N/A' }}</td>
                        {{-- <td>{{ $voucher->cita->hora_formateada ?? 'N/A' }}</td> --}}
                        <td>{{ $voucher->metodo_pago ?? 'PayPal' }}</td>
                        <td>
                            @if ($voucher->estado === 'pendiente')
                                @if ($voucher->reagendado)
                                    <span class="badge bg-primary">Reagendado</span>
                                @else
                                    <span class="badge bg-warning text-dark">Pendiente</span>
                                @endif

                                {{-- Botón Finalizar --}}
                                <form action="{{ route('admin.voucher.finalizar', $voucher->id) }}" method="POST"
                                    class="d-inline-block mt-1">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-success">Finalizar</button>
                                </form>

                                {{-- Botón Editar --}}
                                <a href="{{ route('admin.voucher.editar', $voucher->id) }}"
                                    class="btn btn-sm btn-outline-warning mt-1">Editar</a>
                            @elseif ($voucher->estado === 'cumplido')
                                <span class="badge bg-success">Finalizado</span>

                                {{-- Botón Revertir --}}
                                <form action="{{ route('admin.voucher.revertir', $voucher->id) }}" method="POST"
                                    class="d-inline-block mt-1">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-warning">Revertir</button>
                                </form>

                                {{-- Botón Editar --}}
                                <a href="{{ route('admin.voucher.editar', $voucher->id) }}"
                                    class="btn btn-sm btn-outline-secondary mt-1">Editar</a>
                            @endif
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">No hay citas para este estado.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>


    {{-- Paginación centrada --}}
    <div class="d-flex justify-content-center mt-4">
        {{ $vouchers->links() }}
    </div>

    </div>
@endsection
