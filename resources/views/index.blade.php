@vite(['resources/js/app.js'])
@include('navbar')

<style>
    body {
        background-color: #ebebeb;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }
    .carousel-item {
        transition: transform 2s ease;
    }

    .hero-section {
        background-size: cover;
        background-position: center;
        padding: 50px;
        color: white;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        flex: 1;
    }

    .hero-title {
        font-size: 2.5rem;
        font-weight: bold;
    }

    .hero-subtitle {
        font-size: 1.5rem;
        margin-bottom: 20px;
    }

    .hero-text {
        font-size: 1rem;
        max-width: 600px;
        margin: auto;
    }

    footer {
        background-color: #333;
        color: white;
        text-align: center;
        padding: 10px 0;
    }
</style>
@php
    $imagenes = [
        'fotocarrusel-INDIVIDUAL.png',
        'fotocarrusel-PAREJAS.png',
        'fotocarrusel-GRAD.png',
        'fotocarrusel-FINEART.png',
        'fotocarrusel-xvanios.png',
        'fotocarrusel-alimentos.png',
        'fotocarrusel-bodas.png',
    ];

    $sesiones = collect([
        [
            'img' => 'img/img/foto-sesioncumpleanios.jpg',
            'titulo' => 'SESIÓN INDIVIDUAL',
            'precio' => 'DESDE $599 A $699',
        ],
        ['img' => 'img/img/foto-sesionpareja.png', 'titulo' => 'SESIÓN DE PAREJA', 'precio' => 'DESDE $799 A $999'],
        ['img' => 'img/img-eventos/foto1-eventos.jpg', 'titulo' => 'SESIÓN DE FIESTA', 'precio' => 'DESDE $799 A $999'],
        ['img' => 'img/img/fotoxv.jpg', 'titulo' => 'SESIÓN DE XV AÑOS', 'precio' => 'DESDE $999 A $1,199'],
        ['img' => 'img/img/foto-sesiondebodas.jpg', 'titulo' => 'SESIÓN DE BODAS', 'precio' => 'DESDE $799 A $1,199'],
        ['img' => 'img/img/foto-sesionevento.png', 'titulo' => 'SESIÓN DE GRADUACIÓN', 'precio' => 'DESDE $799 A $999'],
    ]);
@endphp



<body>
    {{-- PORTAFOLIO DE FOTOS --}}
    <div
        style="background-image:url('./img/img/fondo4-portafolio.jpg');background-size:cover;background-position:center;padding:60px 0">
        <section class="text-center text-white mb-5">
            <h2 class="fw-bold">PAQUETES DE FOTOS</h2>
            <p class="lead">PAQUETES DESTACADOS DE FOTOGRAFÍA AV</p>
        </section>

        <div id="portfolioCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="10000">
            <div class="carousel-inner">

                {{-- Agrupa en bloques de 3 --}}
                @foreach ($sesiones->chunk(3) as $chunkIndex => $chunk)
                    <div class="carousel-item {{ $chunkIndex == 0 ? 'active' : '' }}">
                        <div class="container">
                            <div class="row g-4 justify-content-center">
                                @foreach ($chunk as $sesion)
                                    <div class="col-sm-6 col-md-4 col-lg-3">
                                        <div class="card h-100 d-flex flex-column shadow">
                                            <img src="{{ asset($sesion['img']) }}" class="card-img-top"
                                                alt="{{ $sesion['titulo'] }}">
                                            <div class="card-body d-flex flex-column text-center">
                                                <h5 class="card-title">{{ $sesion['titulo'] }}</h5>
                                                <p class="card-text">{{ $sesion['precio'] }}</p>
                                                <a href="{{ route('compras.index') }}" class="btn btn-primary mt-auto">Comprar</a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>

            {{-- Flechas de navegación --}}
            <button class="carousel-control-prev" type="button" data-bs-target="#portfolioCarousel"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Anterior</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#portfolioCarousel"
                data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Siguiente</span>
            </button>
        </div>
    </div>
</body>



    {{-- CARRUSEL --}}
    <div style="background-image: url('./img/img/fondo1-v3.jpg'); background-size: cover;" class="mt-2">
        <div id="carouselExample" class="carousel slide mt-2" data-bs-ride="carousel">

            <div class="carousel-inner">

                @foreach ($imagenes as $index => $img)
                    <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                        <img src="{{ asset('img/img-carrusel/' . $img) }}" class="d-block w-100"
                            alt="Imagen {{ $index + 1 }}">
                    </div>
                @endforeach

            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Anterior</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Siguiente</span>
            </button>
        </div>



        <div>
            <section class="d-flex justify-content-center align-items-center"
                style="background-image: url('./img/img/fondo2.jpg'); background-size: cover; background-position: center; padding: 50px; color: white;">
                <div class="text-center">
                    <img src="img\img\marca-av-sin fondo.png" width="250px">
                    <article>
                        <h2>BIENVENIDOS <br>
                            A FOTOGRAFÍA AV
                        </h2>
                        <p> Nuestra visión es que los momentos de nuestros clientes <strong>sean</strong> <br>
                            <strong>inolvidables</strong> y que nuestros servicios cuenten esas grandes <br>
                            historias de sus vidas.
                        </p>

                        <p>Somos fotógrafos mexicanos que quieren hacer recordar <br>
                            y <strong>revivir algunos de sus mejores momentos del año.</strong></p>

                        <p>En tres años de servicio en la fotografía profesional <br>
                            nos complace seguir siendo su fotógrafo de confianza <br>
                            <strong>ofreciendo calidad,confianza, rapidez.</strong>
                        </p>
                    </article>
                </div>
            </section>
        </div>



        <div style="background-image: url('img/img/fondo3-ubicacion.jpg'); background-size: cover; padding: 5%;">
            <section>
                <article style="color: white;">
                    <h2 style="text-align: center;">PIEDRAS NEGRAS: EL CÉNIT<br>
                        DE FOTOGRAFÍA AV
                    </h2>
                    <p style="text-align: center;">UNA NUEVA EXPERIENCIA EN FOTOGRAFÍA <strong>CARGADA DE
                            NOVEDADES</strong> Y CONTENIDO,<br>
                        QUE EMPIEZA A SER TENDENCIA EN LA CIUDAD, CON DINÁMICAS, COLABORACIONES,<br>
                        <strong>PRECIOS INCREIBLES Y MUCHO MÁS</strong> EN LO QUE SERÁ UNA EXPERIENCIA ÚNICA A LA <br>
                        <strong>CREACIÓN</strong> DE NUEVOS RECUERDOS.
                    </p>
                </article>
            </section>
        </div>

        <div style="background-image: url('./img/fondo-info-vacio-v2.jpg'); background-size: cover; padding: 5%;">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6">
                        <section>
                            <article style="color: white;">
                                <h2>DISFRUTA DE LAS MEJORES <br>
                                    FOTOGRAFÍAS DE LA CIUDAD</h2>
                                <p>ESTE AÑO 2024 FORMA PARTE DE NUESTRA <br>
                                    <strong>COMUNIDAD</strong> LLEVA A TU HOGAR LOS MEJORES <br>
                                    RECUERDOS Y COMPARTE <strong>TU EXPERIENCIA CON <br>
                                        NOSOTROS</strong> HAS ALGUNA RECOMENDACION <br>
                                    PARA MEJORAR EN NUESTRO SERVICIOS.
                                </p>

                            </article>
                        </section>
                    </div>
                    <div class="col-md-6">
                        <section>
                            <h2 class="text-white">Director de Fotografía AV</h2>
                            <div class="card text-white bg-light mb-3">
                                <div class="card-body">
                                    <h5 class="card-title text-dark"> Abraham Valdés</h5>
                                    <strong>
                                        <p class="card-text" style="color: cornflowerblue;"></p>
                                    </strong>
                                    <p class="card-text text-dark"><small class="text-muted">Desde 2020/01/21</small>
                                    </p>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>


</body>

