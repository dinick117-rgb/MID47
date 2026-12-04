
<x-header />

<link rel="stylesheet" href="{{ asset('css/styles.css') }}?v=6">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

<main class="my-restaurants-page">

    <section class="my-restaurants-heading">
        <span class="my-restaurants-tag">PANEL DE PROPIETARIO</span>
        <h1>Configurar restaurante</h1>
        <p>Actualiza la información de tu establecimiento en MID 47.</p>
    </section>

    <section class="restaurant-edit-form">

        <form method="POST"
              action="{{ route('mis-restaurantes.actualizar', $restaurante->id_restaurante) }}"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="my-restaurants-alert">
                    <strong>Revisa los siguientes campos:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <h2>Información general</h2>

            <div class="edit-form-group">
                <label for="nombre">Nombre del restaurante</label>
                <input type="text" id="nombre" name="nombre"
                       value="{{ old('nombre', $restaurante->nombre) }}" required>
            </div>

            <div class="edit-form-group">
                <label for="id_seccion">Sección</label>
                <select id="id_seccion" name="id_seccion" required>
                    @foreach ($secciones as $seccion)
                        <option value="{{ $seccion->id_seccion }}"
                            {{ old('id_seccion', $restaurante->id_seccion) == $seccion->id_seccion ? 'selected' : '' }}>
                            {{ $seccion->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="edit-form-group">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion" rows="5">{{ old('descripcion', $restaurante->descripcion) }}</textarea>
            </div>

            <div class="edit-form-group">
                <label for="direccion">Dirección</label>
                <input type="text" id="direccion" name="direccion"
                       value="{{ old('direccion', $restaurante->direccion) }}" required>
            </div>

            <div class="edit-form-group">
                <label for="rango_precios">Rango de precios</label>
                <select id="rango_precios" name="rango_precios">
                    <option value="">Selecciona un rango</option>
                    @foreach (['$', '$$', '$$$', '$$$$'] as $rango)
                        <option value="{{ $rango }}"
                            {{ old('rango_precios', $restaurante->rango_precios) === $rango ? 'selected' : '' }}>
                            {{ $rango }}
                        </option>
                    @endforeach
                </select>
            </div>

            <h2>Contacto y redes sociales</h2>

            <div class="edit-form-group">
                <label for="telefono">Teléfono</label>
                <input type="text" id="telefono" name="telefono"
                       value="{{ old('telefono', $restaurante->telefono) }}">
            </div>

            <div class="edit-form-group">
                <label for="instagram">Instagram</label>
                <input type="text" id="instagram" name="instagram"
                       value="{{ old('instagram', $restaurante->instagram) }}">
            </div>

            <div class="edit-form-group">
                <label for="facebook">Facebook</label>
                <input type="text" id="facebook" name="facebook"
                       value="{{ old('facebook', $restaurante->facebook) }}">
            </div>

            <div class="edit-form-group">
                <label for="tiktok">TikTok</label>
                <input type="text" id="tiktok" name="tiktok"
                       value="{{ old('tiktok', $restaurante->tiktok) }}">
            </div>

            <!-- FOTOGRAFÍAS -->
            <h2>Fotografías del restaurante</h2>

            <p class="edit-map-description">
                Administra las fotografías que aparecen en tu establecimiento.
                Puedes conservarlas, seleccionar algunas para eliminarlas o agregar nuevas.
            </p>

            <div class="edit-photos-grid">

                @forelse ($restaurante->imagenes as $imagen)

                    <div class="edit-photo-item">

                        <img src="{{ $imagen->url }}"
                             alt="{{ $imagen->texto_alternativo ?? $restaurante->nombre }}">

                        <label>
                            <input type="checkbox"
                                   name="remove_photos[]"
                                   value="{{ $imagen->id_imagen }}">
                            Eliminar fotografía
                        </label>

                    </div>

                @empty

                    <p>Aún no hay fotografías registradas.</p>

                @endforelse

            </div>

            <div class="edit-form-group">
                <label for="photos">Agregar fotografías nuevas</label>

                <input type="file"
                       id="photos"
                       name="photos[]"
                       accept="image/jpeg,image/png,image/webp"
                       multiple>

                <small>Puedes tener hasta 10 fotografías en total.</small>
            </div>

            <!-- HORARIOS -->
            <h2>Horarios de atención</h2>

            <p class="edit-map-description">
                Actualiza los horarios de cada día o marca los días en los que tu establecimiento permanece cerrado.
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

                    @php
                        $horario = $restaurante->horarios->firstWhere('dia_semana', $clave);

                        $cerradoActual = old(
                            'horarios.'.$clave.'.cerrado',
                            $horario?->cerrado
                        );

                        $aperturaActual = old(
                            'horarios.'.$clave.'.hora_apertura',
                            $horario?->hora_apertura
                        );

                        $cierreActual = old(
                            'horarios.'.$clave.'.hora_cierre',
                            $horario?->hora_cierre
                        );
                    @endphp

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
                                    value="{{ $aperturaActual ? substr($aperturaActual, 0, 5) : '' }}"
                                    class="schedule-time">
                            </div>

                            <div class="publish-field">
                                <label for="cierre-{{ $clave }}">Cierre</label>
                                <input
                                    type="time"
                                    id="cierre-{{ $clave }}"
                                    name="horarios[{{ $clave }}][hora_cierre]"
                                    value="{{ $cierreActual ? substr($cierreActual, 0, 5) : '' }}"
                                    class="schedule-time">
                            </div>

                        </div>

                        <label class="schedule-closed">
                            <input
                                type="checkbox"
                                name="horarios[{{ $clave }}][cerrado]"
                                value="1"
                                class="schedule-closed-checkbox"
                                {{ $cerradoActual ? 'checked' : '' }}>
                            Cerrado
                        </label>

                    </div>

                @endforeach

            </div>

            <!-- UBICACIÓN -->
            <h2>Ubicación del restaurante</h2>

            <p class="edit-map-description">
                Arrastra el marcador o selecciona un punto en el mapa para actualizar la ubicación de tu restaurante.
            </p>

            <div id="business-location-map"></div>

            <input
                type="hidden"
                id="business-latitude"
                name="latitud"
                value="{{ old('latitud', $restaurante->latitud ?? '20.977') }}">

            <input
                type="hidden"
                id="business-longitude"
                name="longitud"
                value="{{ old('longitud', $restaurante->longitud ?? '-89.6155') }}">

            <div class="edit-form-actions">

                <a href="{{ route('mis-restaurantes') }}" class="my-restaurant-view">
                    Cancelar
                </a>

                <button type="submit" class="my-restaurant-config">
                    Guardar cambios
                </button>

            </div>

        </form>

    </section>

</main>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // MAPA
    const latInput = document.getElementById('business-latitude');
    const lngInput = document.getElementById('business-longitude');

    const latInicial = parseFloat(latInput.value);
    const lngInicial = parseFloat(lngInput.value);

    const limites = L.latLngBounds(
        [20.9725, -89.6225],
        [20.9815, -89.6085]
    );

    const mapa = L.map('business-location-map', {
        maxBounds: limites,
        maxBoundsViscosity: 1,
        minZoom: 15,
        maxZoom: 19
    }).setView([20.977, -89.6155], 16);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(mapa);

    const ubicacionInicial = limites.contains([latInicial, lngInicial])
        ? [latInicial, lngInicial]
        : [20.977, -89.6155];

    const marcador = L.marker(ubicacionInicial, {
        draggable: true
    }).addTo(mapa);

    function actualizarCoordenadas(posicion) {
        latInput.value = posicion.lat.toFixed(7);
        lngInput.value = posicion.lng.toFixed(7);
    }

    actualizarCoordenadas(marcador.getLatLng());

    mapa.on('click', function (evento) {
        marcador.setLatLng(evento.latlng);
        actualizarCoordenadas(evento.latlng);
    });

    marcador.on('dragend', function () {
        actualizarCoordenadas(marcador.getLatLng());
    });

    setTimeout(function () {
        mapa.invalidateSize();
    }, 200);


    // HORARIOS
    document.querySelectorAll('.schedule-day').forEach(function (dia) {

        const cerrado = dia.querySelector('.schedule-closed-checkbox');
        const horarios = dia.querySelectorAll('.schedule-time');

        function actualizarHorario() {
            horarios.forEach(function (campo) {
                campo.disabled = cerrado.checked;
                campo.required = !cerrado.checked;
            });
        }

        cerrado.addEventListener('change', actualizarHorario);
        actualizarHorario();

    });

});
</script>

<x-footer />
