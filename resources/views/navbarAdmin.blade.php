<!DOCTYPE html>
<html>
 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fotografía AV</title>
 
    <link rel="stylesheet" href="Boostrap 5/css/bootstrap.min.css">
</head>
 
<header>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ url('/') }}">
            <img src="{{ asset('img/img/marca-av-sin fondo.png') }}" alt="Logo AV" style="width:100px;">
        </a>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('preguntas.index') }}">Preguntas Frecuentes</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('comentarios.index') }}">Comentarios</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="">USUARIOS</a>
                </li>
            </ul>
            
            @auth
                
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-outline-danger btn-lg">Cerrar Sesión</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-light me-2">Inicia sesión</a>
                <a href="{{ route('register') }}" class="btn btn-outline-light">Regístrate</a>
            @endauth
        </div>
    </div>
</nav>

 
</header>
 