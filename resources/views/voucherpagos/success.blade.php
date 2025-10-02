@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container mt-5 text-center">
    <h2 class="text-success fw-bold">¡Tu voucher fue confirmado con éxito!</h2>
    <p class="lead">Gracias por realizar tu pago. Pronto recibirás más información en tu correo electrónico.</p>

  <a href="{{ route('inicio') }}" class="btn btn-primary mt-4">Volver al inicio<
</div>

<script>
    Swal.fire({
        icon: 'success',
        title: '¡Listo!',
        text: 'El voucher ha sido confirmado correctamente.',
        confirmButtonText: 'OK'
    });
</script>
@endsection
