@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    .voucher-box {
        max-width: 700px;
        margin: 40px auto;
        border: 2px solid #343a40;
        border-radius: 10px;
        padding: 30px 40px;
        background: #fff;
        box-shadow: 0 0 15px rgba(0,0,0,0.15);
    }
    .section-header {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 25px;
        color: #212529;
        border-bottom: 3px solid #343a40;
        padding-bottom: 10px;
        text-align: center;
    }
    .summary-box {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        padding: 25px 30px;
        border-radius: 8px;
        font-size: 1.15rem;
        margin-bottom: 30px;
    }
    .summary-label {
        font-weight: 600;
        color: #495057;
        width: 160px;
        display: inline-block;
    }
    .summary-value {
        color: #212529;
        font-weight: 500;
    }
    .image-preview {
        width: 180px;
        height: 140px;
        border: 1px solid #ccc;
        object-fit: cover;
        margin-top: 15px;
        border-radius: 6px;
        box-shadow: 0 0 6px rgba(0,0,0,0.1);
        display: block;
        margin-left: auto;
        margin-right: auto;
    }
    .footer-text {
        font-size: 0.9rem;
        color: #6c757d;
        text-align: center;
        margin-top: 30px;
        font-style: italic;
    }
</style>
@if($voucher)
<div class="voucher-box">
    <div class="section-header">Voucher de Compra</div>

    <div class="summary-box">
        <div><span class="summary-label">Cliente:</span><span class="summary-value">{{ $voucher->usuario->name ?? 'N/A' }}</span></div>
        <div><span class="summary-label">Sesión:</span><span class="summary-value">{{ $voucher->tipoSesion->NombreSesion ?? 'N/A' }}</span></div>
        <div><span class="summary-label">Lugar:</span><span class="summary-value">{{ $voucher->lugar->nombre ?? 'N/A' }}</span></div>
        <div><span class="summary-label">Fecha:</span><span class="summary-value">
  {{ \Carbon\Carbon::parse($voucher->cita->fecha ?? '')->locale('es')->isoFormat('dddd D [de] MMMM [de] YYYY') }}
</span>
</div>
        <div><span class="summary-label">Hora:</span><span class="summary-value">{{ $voucher->cita->hora ?? 'N/A' }}</span></div>
        <div><span class="summary-label">Total pagado:</span><span class="summary-value fw-bold text-success">${{ number_format($voucher->pago->monto ?? 0, 2) }} MXN</span></div>
    </div>

    @if($voucher->lugar && $voucher->lugar->foto)
        <img src="{{ asset('storage/' . $voucher->lugar->foto) }}" alt="Foto Lugar" class="image-preview">
    @endif

    <div class="footer-text">¡Gracias por tu compra! Presenta este voucher en tu cita.</div>

    <div class="text-center mt-4">
        <a href="{{ url('/') }}" class="btn btn-primary">Regresar al inicio</a>
    </div>
</div>
@else
    <div class="alert alert-info text-center">No se encontró ningún voucher.</div>
@endif

   

@endsection
