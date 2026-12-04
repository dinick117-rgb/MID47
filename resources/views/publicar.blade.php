<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicita publicar tu negocio | MID 47</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:wght@400;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/styles.css') }}?v=4">

    <!-- Leaflet: mapa -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
</head>

<body>
    <div class="page-shell">

        <x-header />

        <main class="main-content page-content publish-page">

            <!-- PRESENTACIÓN -->
            <section class="publish-hero">

                <div class="publish-hero-text">

                    <span class="publish-label">PARA NEGOCIOS</span>

                    <h1>Tu negocio merece ser descubierto.</h1>

                    <p>
                        Envía una solicitud para formar parte de MID 47 y permite que más personas
                        conozcan tu restaurante, cafetería o establecimiento.
                        Nuestro equipo revisará la información antes de aprobar su publicación.
                    </p>

                    <a href="#registro" class="btn btn-green">
                        Solicitar publicación
                    </a>

                </div>

                <div class="publish-hero-image"></div>

            </section>


            <!-- CÓMO FUNCIONA -->
            <section class="publish-process">

                <div class="publish-section-heading">
                    <h2>¿Cómo funciona?</h2>
                    <p>Envía tu solicitud y sigue nuestro proceso de revisión.</p>
                </div>

                <div class="publish-steps">

                    <article class="publish-step">
                        <span class="step-number">01</span>
                        <h3>Registra tu negocio</h3>
                        <p>
                            Completa el formulario con los datos
                            de tu establecimiento.
                        </p>
                    </article>

                    <article class="publish-step">
                        <span class="step-number">02</span>
                        <h3>Comparte tu información</h3>
                        <p>
                            Agrega fotografías, ubicación y los medios
                            para que tus clientes puedan encontrarte.
                        </p>
                    </article>

                    <article class="publish-step">
                        <span class="step-number">03</span>
                        <h3>Espera nuestra aprobación</h3>
                        <p>
                            Nuestro equipo revisará tu solicitud. Si es aprobada,
                            tu establecimiento aparecerá en el directorio gastronómico de MID 47.
                        </p>
                    </article>

                </div>

            </section>


            <!-- FORMULARIO -->
            <section class="publish-form-section" id="registro">

                <div class="publish-section-heading">
                    <h2>Solicita la publicación de tu establecimiento</h2>
                    <p>
                        Cuéntanos un poco sobre tu negocio para que podamos
                        revisar tu solicitud.
                    </p>
                </div>


                <form
                    class="publish-form"
                    action="{{ route('restaurantes.store') }}"
                    method="POST"
                    enctype="multipart/form-data"
                >

                    @csrf

                    @if ($errors->any())
                        <div role="alert" style="margin: 0 0 1rem; padding: 1rem; border: 1px solid #dc2626; border-radius: 8px; color: #991b1b; background: #fef2f2;">
                            <strong>Revisa la información del formulario:</strong>
                            <ul style="margin: 0.5rem 0 0 1.25rem;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- INFORMACIÓN DEL ESTABLECIMIENTO -->
                    <div class="publish-form-group">

                        <h3>Información del establecimiento</h3>

                        <p class="form-description">
                            Estos datos ayudarán a evaluar y presentar tu negocio en MID 47.
                        </p>


                        <div class="publish-fields">

                            <div class="publish-field">
                                <label for="business-name">
                                    Nombre del establecimiento *
                                </label>

                                <input
                                    type="text"
                                    id="business-name"
                                    name="nombre"
                                    value="{{ old('nombre') }}"
                                    placeholder="Ej. Restaurante La Esquina"
                                    required
                                >
                            </div>


                            <div class="publish-field">
                                <label for="business-type">
                                    Tipo de establecimiento *
                                </label>

                                <select id="business-type" name="id_seccion" required>
                                    <option value="">Selecciona una categoría</option>

                                    @foreach ($secciones as $seccion)
                                        <option
                                            value="{{ $seccion->id_seccion }}"
                                            {{ old('id_seccion') == $seccion->id_seccion ? 'selected' : '' }}
                                        >
                                            {{ $seccion->nombre }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>


                            <div class="publish-field publish-field-full">
                                <label for="business-description">
                                    Descripción del negocio *
                                </label>

                                <textarea
                                    id="business-description"
                                    name="descripcion"
                                    rows="4"
                                    placeholder="Cuéntanos qué ofrece tu establecimiento..."
                                    required
                                >{{ old('descripcion') }}</textarea>
                            </div>


                            <div class="publish-field publish-field-full">
                                <label for="business-address">
                                    Dirección completa *
                                </label>

                                <input
                                    type="text"
                                    id="business-address"
                                    name="direccion"
                                    value="{{ old('direccion') }}"
                                    placeholder="Calle, número, colonia y ciudad"
                                    required
                                >
                            </div>


                            <!-- SELECTOR DE UBICACIÓN -->
                            <div class="publish-field publish-field-full location-picker">

                                <label>Ubicación en el mapa *</label>

                                <p class="location-description">
                                    Localiza tu establecimiento y coloca el marcador
                                    en su ubicación exacta.
                                </p>

                                <div id="business-location-map"></div>

                                <div class="location-status" id="location-status">
                                    Selecciona la ubicación de tu establecimiento en el mapa.
                                </div>

                                <!-- Coordenadas -->
                                <input
                                    type="hidden"
                                    id="business-latitude"
                                    name="latitud"
                                >

                                <input
                                    type="hidden"
                                    id="business-longitude"
                                    name="longitud"
                                >

                            </div>


                            <div class="publish-field">
                                <label for="business-phone">
                                    Teléfono del establecimiento
                                </label>

                                <input
                                    type="tel"
                                    id="business-phone"
                                    name="telefono"
                                    value="{{ old('telefono') }}"
                                    placeholder="Ej. 999 123 4567"
                                >
                            </div>


                            <div class="publish-field">
                                <label for="business-price">
                                    Rango de precios *
                                </label>

                                <select
                                    id="business-price"
                                    name="rango_precios"
                                    required
                                >
                                    <option value="">Selecciona un rango</option>
                                    <option value="$" {{ old('rango_precios') == '$' ? 'selected' : '' }}>$</option>
                                    <option value="$$" {{ old('rango_precios') == '$$' ? 'selected' : '' }}>$$</option>
                                    <option value="$$$" {{ old('rango_precios') == '$$$' ? 'selected' : '' }}>$$$</option>
                                    <option value="$$$$" {{ old('rango_precios') == '$$$$' ? 'selected' : '' }}>$$$$</option>
                                </select>
                            </div>


                            <div class="publish-field">
                                <label for="business-instagram">
                                    Instagram (opcional)
                                </label>

                                <input
                                    type="text"
                                    id="business-instagram"
                                    name="instagram"
                                    value="{{ old('instagram') }}"
                                    placeholder="@tunegocio"
                                >
                            </div>


                            <div class="publish-field">
                                <label for="business-facebook">
                                    Facebook (opcional)
                                </label>

                                <input
                                    type="text"
                                    id="business-facebook"
                                    name="facebook"
                                    value="{{ old('facebook') }}"
                                    placeholder="Enlace de tu página"
                                >
                            </div>


                            <div class="publish-field">
                                <label for="business-tiktok">
                                    TikTok (opcional)
                                </label>

                                <input
                                    type="text"
                                    id="business-tiktok"
                                    name="tiktok"
                                    value="{{ old('tiktok') }}"
                                    placeholder="@tunegocio"
                                >
                            </div>


                            <div class="publish-field publish-field-full">
                                <label for="business-photos">
                                    Fotografías del establecimiento (opcional)
                                </label>

                                <input
                                    type="file"
                                    id="business-photos"
                                    name="photos[]"
                                    accept="image/*"
                                    multiple
                                >

                                <small>
                                    Puedes seleccionar varias fotografías.
                                </small>
                            </div>


                            <!-- HORARIOS DE ATENCIÓN -->
                            <div class="publish-field publish-field-full">

                                <label>Horario de atención *</label>

                                <p class="form-description">
                                    Indica los horarios en los que tu establecimiento estará abierto.
                                </p>

                                @php
                                $diasSemana = [
                                    'lunes' => 'Lunes',
                                    'martes' => 'Martes',
                                    'miercoles' => 'Miércoles',
                                    'jueves' => 'Jueves',
                                    'viernes' => 'Viernes',
                                    'sabado' => 'Sábado',
                                    'domingo' => 'Domingo',
                                ];
                                @endphp

                                <div class="business-schedule">

                                    @foreach ($diasSemana as $clave => $dia)

                                        <div class="schedule-day">

                                            <div class="schedule-day-name">
                                                <strong>{{ $dia }}</strong>
                                            </div>

                                            <div class="schedule-hours">

                                                <div class="publish-field">
                                                    <label for="apertura-{{ $clave }}">Apertura</label>

                                                    <input
                                                        type="time"
                                                        id="apertura-{{ $clave }}"
                                                        name="horarios[{{ $clave }}][hora_apertura]"
                                                        value="{{ old('horarios.'.$clave.'.hora_apertura') }}"
                                                        class="schedule-time"
                                                    >
                                                </div>

                                                <div class="publish-field">
                                                    <label for="cierre-{{ $clave }}">Cierre</label>

                                                    <input
                                                        type="time"
                                                        id="cierre-{{ $clave }}"
                                                        name="horarios[{{ $clave }}][hora_cierre]"
                                                        value="{{ old('horarios.'.$clave.'.hora_cierre') }}"
                                                        class="schedule-time"
                                                    >
                                                </div>

                                            </div>

                                            <label class="schedule-closed">
                                                <input
                                                    type="checkbox"
                                                    name="horarios[{{ $clave }}][cerrado]"
                                                    value="1"
                                                    class="schedule-closed-checkbox"
                                                    {{ old('horarios.'.$clave.'.cerrado') ? 'checked' : '' }}
                                                >
                                                Cerrado
                                            </label>

                                        </div>

                                    @endforeach

                                </div>

                            </div>

                        </div>

                    </div>


                    <!-- AVISO -->
                    <div class="publish-notice">

                        <strong>Importante: tu publicación está sujeta a aprobación.</strong>

                        Al enviar este formulario, estarás solicitando que tu establecimiento
                        forme parte de MID 47. Nuestro equipo revisará la información
                        proporcionada y determinará si la solicitud es aprobada.
                        Enviar la solicitud no garantiza que el restaurante sea publicado.

                    </div>


                    <button type="submit" class="btn btn-green publish-submit">
                        Enviar solicitud de publicación
                    </button>

                    <p class="publish-form-note">
                        * Los campos marcados son obligatorios.
                    </p>

                </form>

            </section>

        </main>

        <x-footer />

    </div>


    <!-- LEAFLET -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>


    <!-- FUNCIONALIDAD DEL MAPA -->
    <script>

        // Límites geográficos aproximados de MID 47
        const limitesZona = L.latLngBounds(
            [20.9725, -89.6225],
            [20.9815, -89.6085]
        );


        // Crear mapa
        const locationMap = L.map('business-location-map', {
            maxBounds: limitesZona,
            maxBoundsViscosity: 1,
            minZoom: 15,
            maxZoom: 19
        }).setView([20.977, -89.6155], 16);


        // Mapa base
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(locationMap);


        // Marcador inicial
        const marker = L.marker([20.977, -89.6155], {
            draggable: true
        }).addTo(locationMap);


        // Elementos del formulario
        const latitudeInput = document.getElementById('business-latitude');
        const longitudeInput = document.getElementById('business-longitude');
        const locationStatus = document.getElementById('location-status');


        // Actualizar coordenadas seleccionadas
        function updateLocation(lat, lng) {

            latitudeInput.value = lat.toFixed(7);
            longitudeInput.value = lng.toFixed(7);

            locationStatus.textContent =
                '¡Ubicación seleccionada correctamente! Puedes mover el marcador si necesitas ajustarla.';

        }


        // Seleccionar ubicación haciendo clic en el mapa
        locationMap.on('click', function(event) {

            marker.setLatLng(event.latlng);

            updateLocation(
                event.latlng.lat,
                event.latlng.lng
            );

        });


        // Actualizar ubicación al arrastrar el marcador
        marker.on('dragend', function() {

            const position = marker.getLatLng();

            updateLocation(
                position.lat,
                position.lng
            );

        });


        // Ajustar el tamaño del mapa al cargar
        setTimeout(function() {
            locationMap.invalidateSize();
        }, 200);


        // Activar o desactivar los horarios según el estado del día
        document.querySelectorAll('.schedule-day').forEach(function(dia) {

            const cerrado = dia.querySelector('.schedule-closed-checkbox');
            const horarios = dia.querySelectorAll('.schedule-time');

            function actualizarHorario() {

                horarios.forEach(function(campo) {
                    campo.disabled = cerrado.checked;
                    campo.required = !cerrado.checked;
                });

            }

            cerrado.addEventListener('change', actualizarHorario);

            // Aplicar el estado inicial
            actualizarHorario();

        });

    </script>

</body>
</html>
