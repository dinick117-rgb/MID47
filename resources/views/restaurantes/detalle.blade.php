<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $restaurante->nombre }} | MID 47</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:wght@400;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/styles.css') }}?v=6">
</head>

<body>

    <div class="page-shell">

        <x-header />

        <main class="main-content">

            @php
                $imagenPrincipal = $restaurante->imagenes->first();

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

            <!-- INFORMACIÓN PRINCIPAL -->
            <section class="restaurant-detail">

                <div
                    class="detail-image"
                    @if ($imagenPrincipal)
                        role="img"
                        aria-label="{{ $imagenPrincipal->texto_alternativo ?? $restaurante->nombre }}"
                        style="background-image: url('{{ $imagenPrincipal->url }}')"
                    @endif
                ></div>

                <div class="detail-info">

                    @if ($restaurante->seccion)
                        <span class="detail-category">
                            {{ $restaurante->seccion->nombre }}
                        </span>
                    @endif

                    <h1>{{ $restaurante->nombre }}</h1>

                    <p>
                        {{ $restaurante->direccion }}
                    </p>

                    <p>
                        {{ $restaurante->rango_precios }}
                    </p>

                </div>

            </section>


            <!-- DESCRIPCIÓN -->
            <section class="detail-section">

                <h2>Acerca del restaurante</h2>

                <p>
                    {{ $restaurante->descripcion ?: 'Este establecimiento aún no cuenta con una descripción.' }}
                </p>

            </section>

            <!-- UBICACIÓN Y CONTACTO -->
            <section class="detail-section">

                <h2>Ubicación y contacto</h2>

                <!-- Dirección -->
                <div class="detail-contact-item">

                    <h3>Dirección</h3>

                    <p>
                        {{ $restaurante->direccion ?: 'Dirección no disponible.' }}
                    </p>

                </div>


                <!-- Ubicación -->
                @if ($restaurante->ubicacion_url)

                    <div class="detail-contact-item">

                        <h3>Ubicación en el mapa</h3>

                        <a
                            href="{{ $restaurante->ubicacion_url }}"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            Ver ubicación
                        </a>

                    </div>

                @elseif ($restaurante->latitud && $restaurante->longitud)

                    <div class="detail-contact-item">

                        <h3>Ubicación en el mapa</h3>

                        <a
                            href="https://www.google.com/maps?q={{ $restaurante->latitud }},{{ $restaurante->longitud }}"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            Ver ubicación
                        </a>

                    </div>

                @endif


                <!-- TELÉFONO -->
                @if ($restaurante->telefono)

                    <div class="detail-contact-item">

                        <h3>Teléfono</h3>

                        <a href="tel:{{ $restaurante->telefono }}">
                            {{ $restaurante->telefono }}
                        </a>

                    </div>

                @endif


                <!-- REDES SOCIALES -->
                @if ($restaurante->instagram || $restaurante->facebook || $restaurante->tiktok)

                    <div class="detail-contact-item">

                        <h3>Redes sociales</h3>

                        @if ($restaurante->instagram)
                            <p>
                                Instagram: {{ $restaurante->instagram }}
                            </p>
                        @endif

                        @if ($restaurante->facebook)
                            <p>
                                Facebook: {{ $restaurante->facebook }}
                            </p>
                        @endif

                        @if ($restaurante->tiktok)
                            <p>
                                TikTok: {{ $restaurante->tiktok }}
                            </p>
                        @endif

                    </div>

                @endif


                <!-- HORARIOS -->
                <div class="detail-contact-item">

                    <h3>Horario de atención</h3>

                    @foreach ($diasSemana as $clave => $dia)

                        @php
                            $horario = $restaurante->horarios->firstWhere(
                                'dia_semana',
                                $clave
                            );
                        @endphp

                        <p>

                            <strong>{{ $dia }}:</strong>

                            @if (!$horario)

                                Sin horario registrado.

                            @elseif ($horario->cerrado)

                                Cerrado

                            @else

                                {{ substr($horario->hora_apertura, 0, 5) }}
                                -
                                {{ substr($horario->hora_cierre, 0, 5) }}

                            @endif

                        </p>

                    @endforeach

                </div>

            </section>

            <!-- GALERÍA -->
            <section class="detail-section">

                <h2>Galería</h2>

                <div class="detail-gallery">

                    @forelse ($restaurante->imagenes as $imagen)

                        <div
                            class="detail-gallery-image"
                            role="img"
                            aria-label="{{ $imagen->texto_alternativo ?? $restaurante->nombre }}"
                            style="background-image: url('{{ $imagen->url }}')"
                        ></div>

                    @empty

                        <p>
                            Aún no hay fotografías para este restaurante.
                        </p>

                    @endforelse

                </div>

            </section>


<section class="detail-section" id="resenas">

    <details class="review-accordion">
        <summary class="review-accordion-title">
            <h2><span>Dejar una reseña</span></h2>
        </summary>

        <div class="review-accordion-content">

            @if (session('success'))
                <p class="success-message">{{ session('success') }}</p>
            @endif

            @if (session('usuario_id'))
                <form action="{{ route('resenas.guardar') }}" method="POST" class="review-form">
                    @csrf

                    <input type="hidden" name="id_restaurante"
                        value="{{ $restaurante->id_restaurante }}">

                    @if (session('error'))
                    <p class="error-message">{{ session('error') }}</p>
                    @endif

                    <div class="form-group">
                        <label for="titulo">Título de tu reseña</label>
                        <input type="text" id="titulo" name="titulo"
                            maxlength="100" value="{{ old('titulo') }}"
                            placeholder="Ej. ¡Una experiencia deliciosa!" required>
                        @error('titulo')
                            <small>{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="comentario">Cuéntanos tu experiencia</label>
                        <textarea id="comentario" name="comentario" rows="4"
                            placeholder="¿Qué te pareció el restaurante?"
                            required>{{ old('comentario') }}</textarea>
                        @error('comentario')
                            <small>{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="calificacion">Tu calificación</label>
                        <select name="calificacion" id="calificacion" required>
                            <option value="">Selecciona una calificación</option>
                            <option value="5">★★★★★ - Excelente</option>
                            <option value="4">★★★★ - Muy bueno</option>
                            <option value="3">★★★ - Bueno</option>
                            <option value="2">★★ - Regular</option>
                            <option value="1">★ - Malo</option>
                        </select>
                        @error('calificacion')
                            <small>{{ $message }}</small>
                        @enderror
                    </div>

                    <button type="submit" class="btn-primary">
                        Publicar reseña
                    </button>
                </form>
            @else
                <p>
                    ¿Ya visitaste este restaurante?
                    <a href="{{ route('acceso', ['tab' => 'login']) }}">
                        Inicia sesión
                    </a>
                    para compartir tu experiencia.
                </p>
            @endif

        </div>
    </details>

</section>

{{-- SECCIÓN PARA MOSTRAR LAS RESEÑAS --}}
<section class="detail-section" id="opiniones">
    <div class="reviews-list">

        <h3>Lo que opinan nuestros visitantes</h3>

        @forelse ($resenas as $resena)
            <article class="review-card">

                <div class="review-card-header">
                    <div>
                        <h4>{{ $resena->titulo }}</h4>
                        <span class="review-author">
                            Por {{ $resena->usuario->nombre ?? 'Usuario' }}
                        </span>
                    </div>

                    <span class="review-stars">
                        {{ str_repeat('★', $resena->calificacion) }}{{ str_repeat('☆', 5 - $resena->calificacion) }}
                    </span>
                </div>

                <p class="review-comment">
                    {{ $resena->comentario }}
                </p>

                <span class="review-date">
                    {{ $resena->fecha_registro->format('d/m/Y') }}
                </span>

            </article>
        @empty
            <p class="no-reviews">
                Todavía no hay reseñas. ¡Sé el primero en compartir tu experiencia!
            </p>
        @endforelse

    </div>
</section>



        </main>

        <x-footer />

    </div>

</body>
</html>
