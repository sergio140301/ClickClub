@extends('layouts.app')

@section('content')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .voucher-card {
            border: 1px solid #ced4da;
            border-radius: 10px;
            padding: 15px;
            background-color: #fff;
            box-shadow: 0 0 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            transition: box-shadow 0.3s ease;
        }

        .voucher-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .voucher-image {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .voucher-label {
            font-weight: 600;
        }

        .voucher-value {
            font-weight: 500;
            color: #212529;
        }

        .status-pendiente {
            background-color: #ffc107;
            color: #000;
            padding: 3px 8px;
            border-radius: 5px;
            font-size: 0.8rem;
        }

        .status-confirmado {
            background-color: #198754;
            color: white;
            padding: 3px 8px;
            border-radius: 5px;
            font-size: 0.8rem;
        }
    </style>

    <div class="container mt-4">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        @endif

        <h2 class="mb-4 text-white text-center bg-dark py-3 rounded shadow">
            Mis Vouchers
        </h2>

        @if ($vouchers->isEmpty())
            <div class="alert alert-info text-center">
                No tienes vouchers disponibles.
            </div>
        @else
            <div class="row">
                @foreach ($vouchers as $voucher)
                    <div class="col-md-4">
                        <div class="voucher-card">
                            @if ($voucher->lugar && $voucher->lugar->foto)
                                <img src="{{ asset('storage/' . $voucher->lugar->foto) }}" alt="Lugar"
                                    class="voucher-image">
                            @endif

                            <p><span class="voucher-label">Cliente:</span> {{ $voucher->usuario->name ?? 'N/A' }}</p>
                            <p><span class="voucher-label">Sesión:</span> {{ $voucher->tipoSesion->NombreSesion ?? 'N/A' }}
                            </p>
                            <p><span class="voucher-label">Lugar:</span> {{ $voucher->lugar->nombre ?? 'N/A' }}</p>
                            <p><span class="voucher-label">Fecha:</span>
                                {{ \Carbon\Carbon::parse($voucher->cita->fecha ?? '')->format('Y-m-d') }}</p>
                            <p><span class="voucher-label">Hora:</span> {{ $voucher->cita->hora ?? 'N/A' }}</p>
                            <p><span class="voucher-label">Total:</span> <span
                                    class="text-success fw-bold">${{ number_format($voucher->pago->monto ?? 0, 2) }}
                                    MXN</span></p>

                            <a href="{{ route('voucher.show', $voucher->id) }}"
                                class="btn btn-outline-primary btn-sm w-100">Ver detalle</a>
                            {{-- <p>Estado: {{ $voucher->estado }}</p>
                            <p>Reagendado: {{ $voucher->reagendado ? 'Sí' : 'No' }}</p> --}}

                            <div class="mb-2">
                               @if ($voucher->estado === 'cumplido')
    <span class="badge bg-success">Finalizado</span> {{-- Verde --}}
@elseif ($voucher->reagendado)
    <span class="badge bg-primary">Reagendado</span> {{-- Azul --}}
@else
    <span class="badge bg-warning text-dark">Pendiente</span> {{-- Amarillo --}}
@endif

                            </div>



                        </div>
                    </div>
                @endforeach

            </div>
        @endif

        <div class="text-center mt-4">
            <a href="{{ url('/') }}" class="btn btn-secondary">Regresar al inicio</a>
        </div>
    </div>

@endsection
