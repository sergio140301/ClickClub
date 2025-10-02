@extends('layouts.app')

@section('content')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- SweetAlert2 -->
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@php
    use \Carbon\Carbon;

    $diasDisponibles = collect();
    $hoy = Carbon::now('America/Mexico_City');
    for ($i = 0; $i < 5; $i++) {
        $fecha = $hoy->copy()->addDays($i);
        $label = match ($i) {
            0 => 'Hoy',
            1 => 'Mañana',
            default => $fecha->translatedFormat('D d M'),
        };
        $diasDisponibles->push([
            'label' => $label,
            'fecha' => $fecha->format('Y-m-d'),
        ]);
    }
@endphp

    <style>
        .voucher-box {
            max-width: 700px;
            margin: 40px auto;
            border: 2px solid #343a40;
            border-radius: 10px;
            padding: 30px 40px;
            background: #fff;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.15);
        }

        .section-header {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 25px;
            color: #212529;
            border-bottom: 2px solid #343a40;
            padding-bottom: 8px;
            text-align: center;
        }

        .summary-box {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 25px 30px;
            border-radius: 8px;
            font-size: 1.1rem;
            margin-bottom: 20px;
        }

        .summary-label {
            font-weight: 600;
            color: #495057;
            width: 140px;
            display: inline-block;
        }

        .summary-value {
            color: #212529;
            font-weight: 500;
        }

        .image-preview {
            width: 160px;
            height: 120px;
            border: 1px solid #ccc;
            object-fit: cover;
            margin-top: 15px;
            border-radius: 6px;
            box-shadow: 0 0 6px rgba(0, 0, 0, 0.1);
        }

        #paypal-button-container {
            margin-top: 15px;
        }

        .btn-cancel {
            margin-top: 20px;
            display: block;
            width: 100%;
        }
    </style>

    <div class="voucher-box">
        <div class="section-header">Resumen y Pago de tu Sesión</div>

        <div class="summary-box">
            <div><span class="summary-label">Sesión:</span><span
                    class="summary-value">{{ $cita->tipoSesion->NombreSesion }}</span></div>
            <div><span class="summary-label">Precio Sesión:</span><span
                    class="summary-value">${{ number_format($precioSesion, 2) }} MXN</span></div>

            <div><span class="summary-label">Lugar:</span><span class="summary-value">{{ $cita->lugar->nombre }}</span></div>
            <div><span class="summary-label">Precio Lugar:</span><span
                    class="summary-value">${{ number_format($precioLugar, 2) }} MXN</span></div>
            {{ Carbon::createFromFormat('Y-m-d', $cita->fecha)->locale('es')->isoFormat('dddd D [de] MMMM [de] YYYY') }}
            {{ Carbon::createFromFormat('Y-m-d', $cita->fecha)->format('d \d\e F \d\e Y') }}
            {{ date('d/m/Y', strtotime($cita->fecha)) }}


            <hr>

            <div><span class="summary-label">Total a pagar:</span><span
                    class="summary-value fs-4 fw-bold text-success">${{ number_format($precioTotal, 2) }} MXN</span></div>

            @if ($cita->lugar && $cita->lugar->foto)
                <div class="mt-3 text-center">
                    <img src="{{ asset('storage/' . $cita->lugar->foto) }}" alt="Foto Lugar" class="image-preview">
                </div>
            @endif
        </div>
        <!-- MÉTODO DE PAGO -->
        <div class="text-center mt-4">
            <h5 class="mb-3">Selecciona tu método de pago</h5>
            <div class="d-flex justify-content-center gap-3">
                <button type="button" class="btn btn-outline-primary" onclick="mostrarPaypal()">PayPal</button>
                {{-- <button type="button" class="btn btn-outline-secondary" onclick="mostrarTarjeta()">Tarjeta Débito</button> --}}
            </div>
        </div>

        <!-- PayPal Button Container -->
        <div id="paypal-button-container" style="display: none;"></div>

        {{-- <!-- Futuro: contenedor para tarjeta (si decides implementarlo) -->
<div id="tarjeta-container" class="text-center text-muted mt-3" style="display: none;">
    <p><i class="bi bi-credit-card"></i> Módulo de tarjeta en construcción</p>
</div> --}}


        <div id="paypal-button-container"></div>

        <a href="{{ route('compras.index') }}" class="btn btn-secondary btn-cancel">Cancelar</a>
    </div>

    <script
        src="https://www.paypal.com/sdk/js?client-id=AVtlHPhXotmZqFjmSmR0u7NGfHhnOUaojWQCkfVm4ohf1cFIiZ9Qi8fhPoJyrA0IfCGITkgnUteV4wPH&currency=MXN">
    </script>
    <script>
        function mostrarPaypal() {
            document.getElementById('paypal-button-container').style.display = 'block';
            document.getElementById('tarjeta-container').style.display = 'none';
        }

        function mostrarTarjeta() {
            document.getElementById('tarjeta-container').style.display = 'block';
            document.getElementById('paypal-button-container').style.display = 'none';
        }
    </script>

    <script>
        paypal.Buttons({
            style: {
                layout: 'vertical',
                color: 'blue',
                shape: 'rect',
                label: 'paypal'
            },
            createOrder: function(data, actions) {
                return actions.order.create({
                    purchase_units: [{
                        amount: {
                            value: '{{ $precioTotal }}'
                        }
                    }]
                });
            },
            onApprove: function(data, actions) {
                return actions.order.capture().then(function(details) {
                    fetch("{{ route('pagos.store') }}", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "X-CSRF-TOKEN": "{{ csrf_token() }}"
                            },
                            body: JSON.stringify({
                                cita_id: "{{ $cita->id }}",
                                metodo_pago: "paypal",
                                monto: "{{ $precioTotal }}",
                                tipo_sesion_id: "{{ $cita->tipoSesion->id }}",
                                lugar_id: "{{ $cita->lugar->id }}"
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire('Pago exitoso', 'Tu pago fue registrado correctamente',
                                        'success')
                                    .then(() => {
                                        window.location.href =
                                            "{{ route('voucherpagos.index') }}";
                                    });
                            } else {
                                Swal.fire('Error', 'Hubo un problema al guardar el pago: ' + (data
                                    .message || ''), 'error');
                            }
                        })
                        .catch(() => {
                            Swal.fire('Error', 'Error en la conexión. Intenta de nuevo.', 'error');
                        });
                });
            }
        }).render('#paypal-button-container');
    </script>
@endsection
