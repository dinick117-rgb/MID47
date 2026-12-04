<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Restaurantes | MID 47</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:wght@400;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/styles.css') }}?v=4">

    <!-- Leaflet: estilos del mapa -->
    <link rel="stylesheet"
          href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
</head>

<body>

    <div class="page-shell">

        <x-header />

        <main class="main-content page-content restaurants-page">

            <section class="restaurants-heading">
                <h1>Restaurantes</h1>
                <p>
                    Explora los restaurantes del corredor gastronómico
                    del 47 y sus alrededores.
                </p>
            </section>

            <!-- Buscador y filtros -->
            <section class="restaurants-tools">

                <div class="restaurants-search">
                    <span>⌕</span>
                    <input
                        type="text"
                        id="restaurant-search"
                        placeholder="Buscar un restaurante..."
                    >
                </div>

                <select id="restaurant-category">
                    <option value="">Todas las categorías</option>

                    @foreach ($secciones as $seccion)
                        <option value="{{ $seccion->slug }}">
                            {{ $seccion->nombre }}
                        </option>
                    @endforeach
                </select>

            </section>

            <!-- Mapa y listado -->
            <section class="restaurants-explorer">

                <!-- Mapa -->
                <div class="restaurants-map-container">

                    <div class="map-heading">
                        <h2>Explora el mapa</h2>
                        <span>Muévete para explorar la zona</span>
                    </div>

                    <div id="restaurants-map"></div>

                    <div class="map-footer">
                        <span>Explora únicamente establecimientos registrados en MID 47.</span>
                    </div>

                </div>

                <!-- Listado -->
                <aside class="restaurants-results">

                    <div class="results-heading">
                        <div>
                            <h2>Restaurantes</h2>
                            <p id="results-description">
                                Explora una zona del mapa para consultar sus establecimientos.
                            </p>
                        </div>

                        <span id="results-count">0</span>
                    </div>

                    <div id="restaurants-list" class="restaurants-list">

                        <div class="restaurants-empty">
                            <span>⌖</span>
                            <h3>Explora el mapa</h3>
                            <p>
                                Aquí aparecerán los restaurantes registrados
                                en MID 47 que se encuentren dentro del área visible.
                            </p>
                        </div>

                    </div>

                </aside>

            </section>

        </main>

        <x-footer />

    </div>

    <!-- Leaflet: funcionamiento del mapa -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <!-- Preparar los datos de restaurantes en Laravel -->
    @php
        $datosRestaurantes = $restaurantes->map(function ($restaurante) {
            return [
                'id' => $restaurante->id_restaurante,
                'url' => route('restaurantes.detalle', $restaurante->id_restaurante),
                'nombre' => $restaurante->nombre,
                'descripcion' => $restaurante->descripcion,
                'direccion' => $restaurante->direccion,
                'categoria' => $restaurante->seccion->nombre,
                'slug' => $restaurante->seccion->slug,
                'latitud' => $restaurante->latitud,
                'longitud' => $restaurante->longitud
            ];
        })->values();
    @endphp

    <script>
        // Obtener los restaurantes enviados desde Laravel
        const restaurantes = @json($datosRestaurantes);

        // Límites geográficos de MID 47
        const limitesZona = L.latLngBounds(
            [20.9725, -89.6225],
            [20.9815, -89.6085]
        );

        // Crear el mapa
        const map = L.map('restaurants-map', {
            scrollWheelZoom: true,
            maxBounds: limitesZona,
            maxBoundsViscosity: 1,
            minZoom: 15,
            maxZoom: 19
        }).setView([20.977, -89.6155], 16);

        // Mapa base de OpenStreetMap
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        // Grupo para los marcadores de restaurantes
        const marcadores = L.layerGroup().addTo(map);

        // Elementos de la página
        const lista = document.getElementById('restaurants-list');
        const contador = document.getElementById('results-count');
        const descripcion = document.getElementById('results-description');
        const buscador = document.getElementById('restaurant-search');
        const categoria = document.getElementById('restaurant-category');

        // Mostrar restaurantes según el mapa y los filtros
        function actualizarRestaurantes() {

            const area = map.getBounds();
            const busqueda = buscador.value.toLowerCase().trim();
            const categoriaSeleccionada = categoria.value;

            marcadores.clearLayers();
            lista.replaceChildren();

            const resultados = restaurantes.filter(restaurante => {

                const lat = Number(restaurante.latitud);
                const lng = Number(restaurante.longitud);

                // Sin coordenadas no podemos ubicarlo en el mapa
                if (!restaurante.latitud || !restaurante.longitud ||
                    !Number.isFinite(lat) || !Number.isFinite(lng)) {
                    return false;
                }

                // Comprobar si está dentro del área visible
                const dentroDelMapa = area.contains([lat, lng]);

                // Aplicar búsqueda
                const coincideBusqueda =
                    restaurante.nombre.toLowerCase().includes(busqueda) ||
                    (restaurante.direccion || '').toLowerCase().includes(busqueda);

                // Aplicar categoría
                const coincideCategoria =
                    !categoriaSeleccionada ||
                    restaurante.slug === categoriaSeleccionada;

                return dentroDelMapa && coincideBusqueda && coincideCategoria;
            });

            // Actualizar contador
            contador.textContent = resultados.length;

            descripcion.textContent =
                'Establecimientos dentro del área visible del mapa.';

            // Mostrar resultados
            if (resultados.length === 0) {
                const mensaje = document.createElement('div');
                mensaje.className = 'restaurants-empty';

                const titulo = document.createElement('h3');
                titulo.textContent = 'No hay restaurantes aquí';

                const texto = document.createElement('p');
                texto.textContent =
                    'Prueba moviendo el mapa o cambiando los filtros.';

                mensaje.append(titulo, texto);
                lista.appendChild(mensaje);
                return;
            }

            resultados.forEach(restaurante => {

                const lat = Number(restaurante.latitud);
                const lng = Number(restaurante.longitud);

                // Crear marcador
                const marcador = L.marker([lat, lng]);

                marcador.bindPopup(
                    `<strong>${restaurante.nombre.replace(/[&<>"']/g, caracter => ({
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#39;'
                    })[caracter])}</strong>`
                );

                marcador.addTo(marcadores);

                // Crear tarjeta del restaurante
                const tarjeta = document.createElement('article');
                tarjeta.className = 'restaurant-card';

                const nombre = document.createElement('h3');
                nombre.textContent = restaurante.nombre;

                const tipo = document.createElement('span');
                tipo.textContent = restaurante.categoria;

                const direccion = document.createElement('p');
                direccion.textContent =
                    restaurante.direccion || 'Dirección no disponible';

                tarjeta.append(nombre, tipo, direccion);

                // Al seleccionar la tarjeta, ir al detalle del restaurante
                tarjeta.addEventListener('click', () => {
                window.location.href = restaurante.url;
                });

                lista.appendChild(tarjeta);
            });
        }

        // Actualizar al mover o acercar el mapa
        map.on('moveend', actualizarRestaurantes);

        // Actualizar al escribir en el buscador
        buscador.addEventListener('input', actualizarRestaurantes);

        // Actualizar al cambiar categoría
        categoria.addEventListener('change', actualizarRestaurantes);

        // Primera carga
        actualizarRestaurantes();
    </script>

</body>
</html>
