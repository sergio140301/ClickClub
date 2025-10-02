    @extends('layouts.app')

    @section('content')
        @vite(['resources/js/app.js'])

        <!-- SweetAlert2 CDN -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <style>
            body {
                background-color: #ebebeb;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            }

            .time-box.ocupada {
                background-color: #dc3545 !important;
                /* rojo */
                color: white !important;
                border-color: #b02a37 !important;
                cursor: not-allowed !important;
            }


            .time-box.disponible {
                background-color: #28a745 !important;
                /* verde */
                color: white !important;
                border-color: #06651c !important;
            }

            .time-box.disponible:hover {
                background-color: #1e7e34 !important;
                /* Verde oscuro */
                border-color: #145214 !important;
                color: white !important;
                cursor: pointer !important;
            }


            .time-box.ocupada {
                background-color: #dc3545 !important;
                /* rojo */
                color: white !important;
                border-color: #b02a37 !important;
                cursor: not-allowed !important;
            }

            .carousel-item {
                transition: transform 2s ease;
            }

            .container-box {
                border: 2px solid #343a40;
                border-radius: 0.5rem;
                padding: 2rem;
                max-width: 600px;
                background-color: #fff;
                margin: 2rem auto;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
            }

            .time-box.disabled {
                background-color: #ccc !important;
                color: #666 !important;
                border-color: #aaa !important;
                cursor: not-allowed !important;
            }

            .title {
                font-weight: 700;
                font-size: 2rem;
                margin-bottom: 0.5rem;
                color: #343a40;
            }

            .subtitle {
                font-size: 1.1rem;
                margin-bottom: 1.5rem;
            }

            .section-label {
                font-size: 1.25rem;
                margin-top: 1.5rem;
                margin-bottom: 0.5rem;
                font-weight: 600;
            }

            .time-box,
            .day-box {
                border: 2px solid #343a40;
                border-radius: 0.25rem;
                padding: 0.5rem 1rem;
                font-size: 1rem;
                margin-right: 0.5rem;
                margin-bottom: 0.5rem;
                display: inline-block;
                user-select: none;
                cursor: pointer;
            }

            .day-box.selected,
            .time-box.selected {
                background-color: #0d6efd;
                color: white;
                border-width: 3px;
            }

            .note-container {
                margin-top: 1.5rem;
                font-size: 1rem;
                text-align: center;
                color: #212529;
            }

            footer {
                background-color: #333;
                color: white;
                text-align: center;
                padding: 10px 0;
            }
        </style>

        @php
            use Carbon\Carbon;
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

            $sesiones = collect([
                [
                    'img' => 'img/img/foto-sesioncumpleanios.jpg',
                    'titulo' => 'SESIÓN INDIVIDUAL',
                    'precio' => 'DESDE $599 A $699',
                ],
                [
                    'img' => 'img/img/foto-sesionpareja.png',
                    'titulo' => 'SESIÓN DE PAREJA',
                    'precio' => 'DESDE $799 A $999',
                ],
                [
                    'img' => 'img/img-eventos/foto1-eventos.jpg',
                    'titulo' => 'SESIÓN DE FIESTA',
                    'precio' => 'DESDE $799 A $999',
                ],
                ['img' => 'img/img/fotoxv.jpg', 'titulo' => 'SESIÓN DE XV AÑOS', 'precio' => 'DESDE $999 A $1,199'],
                [
                    'img' => 'img/img/foto-sesiondebodas.jpg',
                    'titulo' => 'SESIÓN DE BODAS',
                    'precio' => 'DESDE $799 A $1,199',
                ],
                [
                    'img' => 'img/img/foto-sesionevento.png',
                    'titulo' => 'SESIÓN DE GRADUACIÓN',
                    'precio' => 'DESDE $799 A $999',
                ],
            ]);
        @endphp

        <div class="container py-4 text-center">
            <h2 class="fw-bold text-white">Compra tu sesión fotográfica</h2>

            <p class="lead text-white">Elige el día y la hora para continuar</p>
        </div>
        <div class="container">
            <div class="row justify-content-center">
                <!-- Formulario de compra -->
                <div class="col-md-8">
                    <div class="container-box">
                        <div class="title">Tipo de Sesión</div>

                        <!-- Botón modal -->
                        <button type="button" class="btn btn-info mb-3" data-bs-toggle="modal"
                            data-bs-target="#infoSesionModal">
                            Información de sesiones
                        </button>
                        <!-- Modal de Información de Sesiones -->
                        <div class="modal fade" id="infoSesionModal" tabindex="-1" aria-labelledby="infoSesionModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="infoSesionModalLabel">Información de las Sesiones</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Cerrar"></button>
                                    </div>
                                    <div class="modal-body">
                                        <ul>
                                            <li><strong>Sesión Individual:</strong> Fotos para una sola persona, incluye 10
                                                fotos digitales.</li>
                                            <li><strong>Sesión de Pareja:</strong> Fotos románticas para parejas, incluye 15
                                                fotos digitales.</li>
                                            <li><strong>Fiesta:</strong> Cobertura de eventos, incluye 30 fotos digitales.
                                            </li>
                                            <li><strong>XV Años:</strong> Sesión formal, incluye 20 fotos digitales.</li>
                                            <li><strong>Bodas:</strong> Cobertura profesional, incluye 40 fotos digitales.
                                            </li>
                                            <li><strong>Graduación:</strong> Fotos en toga y birrete, incluye 12 fotos
                                                digitales.</li>
                                        </ul>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Cerrar</button>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <!-- Select de sesión -->
                        <div class="mb-3">
                            <label for="tipoSesionSelect" class="form-label">Selecciona una sesión</label>
                            <select id="tipoSesionSelect" class="form-select">
                                <option value="" selected disabled>-- Selecciona sesión --</option>
                                @foreach ($tiposSesion as $tipo)
                                    <option value="{{ $tipo->id }}" data-precio="{{ $tipo->precio }}">
                                        {{ $tipo->NombreSesion }} - {{ $tipo->Descripcion }} -
                                        ${{ number_format($tipo->precio, 2) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Select de lugar -->
                        <div class="mb-3">
                            <label for="lugarSelect" class="form-label">Lugar</label>
                            <select id="lugarSelect" class="form-select">
                                <option value="" selected disabled>-- Selecciona lugar --</option>
                                @foreach ($lugares as $lugar)
                                    <option value="{{ $lugar->id }}" data-precio="{{ $lugar->precio }}">
                                        {{ $lugar->nombre }} - ${{ number_format($lugar->precio, 2) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>


                        <!-- Días -->
                        <div class="section-label">Días disponibles</div>
                        <div class="mb-3">
                            @foreach ($diasDisponibles as $index => $dia)
                                <span class="day-box {{ $index === 0 ? 'selected' : '' }}"
                                    data-fecha="{{ $dia['fecha'] }}">
                                    {{ $dia['label'] }}
                                </span>
                            @endforeach
                        </div>

                        <!-- Horas -->
                        <div class="section-label">Horarios Disponibles</div>
                        <div class="mb-3">
                            @foreach ($horariosDisponibles as $horario)
                                <span class="time-box {{ $horario['disponible'] ? 'disponible' : 'ocupada' }}"
                                    style="{{ $horario['disponible'] ? '' : 'pointer-events:none;' }}">
                                    {{ $horario['hora'] }}
                                </span>
                            @endforeach
                        </div>


                        <!-- Confirmar -->
                        <div class="text-center mt-4">
                            <a href="{{ route('lugares.index') }}" class="btn btn-primary" id="confirmarBtn">
                                CONFIRMAR
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Resumen de precios -->
                <div class="col-md-4">
                    <div class="card border-primary shadow mb-4 sticky-top" style="top: 80px;">
                        <div class="card-header bg-primary text-white text-center">
                            <h5 class="mb-0">Resumen de precios</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span>📸 Sesión:</span>
                                <span id="precioSesion" class="fw-bold text-primary">$0.00</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>📍 Lugar:</span>
                                <span id="precioLugar" class="fw-bold text-primary">$0.00</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <strong>💵 Total:</strong>
                                <strong id="precioTotal" class="text-success fs-5">$0.00</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div
            style="background-image:url('{{ asset('img/img/fondo4-portafolio.jpg') }}'); background-size:cover; padding:60px 0;">
            <section class="text-center text-white mb-5">
                <h2 class="fw-bold">PAQUETES DE FOTOS</h2>
                <p class="lead">PAQUETES DESTACADOS DE FOTOGRAFÍA AV</p>
            </section>

            <div id="portfolioCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="10000">
                <div class="carousel-inner">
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
                                                    <a href="{{ route('compras.index') }}"
                                                        class="btn btn-success mt-auto">Comprar</a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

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

        <script>
            let diaSeleccionado = document.querySelector('.day-box.selected')?.dataset.fecha || null;
            let horaSeleccionada = null;

            const tipoSesionSelect = document.getElementById('tipoSesionSelect');
            const lugarSelect = document.getElementById('lugarSelect');

            const precioSesionSpan = document.getElementById('precioSesion');
            const precioLugarSpan = document.getElementById('precioLugar');
            const precioTotalSpan = document.getElementById('precioTotal');


            const citasOcupadas = @json($citasOcupadas);

            function convertirHoraA24(hora12) {
                const [horaStr, minMeridiano] = hora12.split(':');
                const minuto = minMeridiano.slice(0, 2);
                const meridiano = minMeridiano.slice(2).toLowerCase();

                let hora = parseInt(horaStr, 10);
                if (meridiano === 'pm' && hora !== 12) hora += 12;
                else if (meridiano === 'am' && hora === 12) hora = 0;

                return hora.toString().padStart(2, '0') + ':' + minuto;
            }


            function actualizarPrecios() {
                const sesionSeleccionada = tipoSesionSelect.selectedOptions[0];
                const lugarSeleccionado = lugarSelect.selectedOptions[0];

                const precioSesion = sesionSeleccionada ? parseFloat(sesionSeleccionada.dataset.precio) : 0;
                const precioLugar = lugarSeleccionado ? parseFloat(lugarSeleccionado.dataset.precio) : 0;

                precioSesionSpan.textContent = `$${precioSesion.toFixed(2)}`;
                precioLugarSpan.textContent = `$${precioLugar.toFixed(2)}`;
                precioTotalSpan.textContent = `$${(precioSesion + precioLugar).toFixed(2)}`;
            }

            tipoSesionSelect.addEventListener('change', actualizarPrecios);
            lugarSelect.addEventListener('change', () => {
                actualizarPrecios();
                deshabilitarHorasOcupadas();

            });

            window.addEventListener('DOMContentLoaded', () => {
                actualizarPrecios();
                deshabilitarHorasOcupadas();
            });

           function deshabilitarHorasOcupadas() {
    // Ya no necesitas el lugarId
    if (!diaSeleccionado) return;

    document.querySelectorAll('.time-box').forEach(hourEl => {
        const horaTexto = hourEl.innerText.trim();
        const hora24 = convertirHoraA24(horaTexto);

        // Verificar si esta hora ya está ocupada SOLO por fecha y hora
        const yaOcupada = citasOcupadas.some(cita =>
            cita.fecha === diaSeleccionado &&
            cita.hora === hora24
            // Quitamos la validación por lugar_id
        );

        hourEl.classList.remove('ocupada', 'disponible', 'selected');
        hourEl.style.pointerEvents = 'auto';

        if (yaOcupada) {
            hourEl.classList.add('ocupada');
            hourEl.style.pointerEvents = 'none';
        } else {
            hourEl.classList.add('disponible');
        }
    });
}





            // Selección de día
            document.querySelectorAll('.day-box').forEach(day => {
                day.addEventListener('click', () => {
                    document.querySelectorAll('.day-box').forEach(d => d.classList.remove('selected'));
                    day.classList.add('selected');
                    diaSeleccionado = day.dataset.fecha;
                    deshabilitarHorasOcupadas();
                });
            });

            // Selección de hora
            document.querySelectorAll('.time-box').forEach(hour => {
                hour.addEventListener('click', () => {
                    if (hour.classList.contains('disabled') || hour.classList.contains('ocupada')) return;

                    document.querySelectorAll('.time-box').forEach(h => h.classList.remove('selected'));
                    hour.classList.add('selected');
                    horaSeleccionada = hour.innerText.trim();
                });
            });


            tipoSesionSelect.addEventListener('change', actualizarPrecios);
            lugarSelect.addEventListener('change', () => {
                actualizarPrecios();
                deshabilitarHorasOcupadas();

                // Guardar lugar seleccionado en sesión
                fetch('{{ route('lugares.seleccionar') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        },
                        body: JSON.stringify({
                            lugar_id: lugarSelect.value
                        }),
                    }).then(res => res.json())
                    .then(data => console.log('Lugar guardado en sesión:', data));
            });

            // Botón principal confirmar
            document.getElementById('confirmarBtn').addEventListener('click', function(e) {
                e.preventDefault();

                if (!tipoSesionSelect.value || !lugarSelect.value || !diaSeleccionado || !horaSeleccionada) {
                    Swal.fire('Faltan datos', 'Debes seleccionar sesión, lugar, día y hora.', 'warning');
                    return;
                }

                function formatearFechaCompleta(fechaString) {
                    const meses = [
                        'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio',
                        'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'
                    ];
                    const dias = ['domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado'];

                    const [anio, mes, dia] = fechaString.split('-');
                    const fecha = new Date(anio, mes - 1, dia); // <-- 👈 Corrección clave

                    const diaSemana = dias[fecha.getDay()];
                    const mesTexto = meses[fecha.getMonth()];
                    const anioTexto = fecha.getFullYear();

                    return `${diaSemana} ${fecha.getDate()} de ${mesTexto} de ${anioTexto}`;
                }


                Swal.fire({
                    title: '¿Confirmar cita?',
                    html: `
                <p>Tipo de sesión: <strong>${tipoSesionSelect.selectedOptions[0].text}</strong></p>
               <p>Día: <strong>${formatearFechaCompleta(diaSeleccionado)} </strong></p>

                <p>Hora: <strong>${horaSeleccionada}</strong></p>
                <p>Lugar: <strong>${lugarSelect.selectedOptions[0].text}</strong></p>
                <p>Total: <strong>$${precioTotalSpan.textContent}</strong></p>
            `,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#198754',
                    cancelButtonColor: '#dc3545',
                    confirmButtonText: 'Sí, continuar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        guardarCita(tipoSesionSelect.value);
                    }
                });
            });

            function guardarCita(tipoSesionId) {
                const hora24 = convertirHoraA24(horaSeleccionada);

                fetch('{{ route('citas.store') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            dia: diaSeleccionado,
                            hora: hora24,
                            tipo_sesion_id: tipoSesionId,
                            lugar_id: lugarSelect.value
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire('¡Guardado!', data.message, 'success').then(() => {
                                window.location.href = '/pagos/create/' + data.cita_id;
                            });
                        } else {
                            Swal.fire('Error', data.message, 'error');
                        }
                    })
                    .catch(error => {
                        Swal.fire('Error', 'Error al guardar la cita. Intenta más tarde.', 'error');
                        console.error('Error al guardar:', error);
                    });
            }

            // Inicializar precios y deshabilitar horas en carga
            window.addEventListener('DOMContentLoaded', () => {
                actualizarPrecios();
                deshabilitarHorasOcupadas();
            });
        </script>
    @endsection
