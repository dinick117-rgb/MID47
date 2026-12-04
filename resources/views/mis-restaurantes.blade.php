<x-header />
<link rel="stylesheet" href="{{ asset('css/styles.css') }}?v=4">

<main class="my-restaurants-page">

    <section class="my-restaurants-heading">
        <span class="my-restaurants-tag">PANEL DE PROPIETARIO</span>

        <h1>Mis restaurantes</h1>

        <p>
            Administra la información y mantén actualizados
            los establecimientos que forman parte de MID 47.
        </p>
    </section>

    @if (session('success'))
        <div class="my-restaurants-alert">
            {{ session('success') }}
        </div>
    @endif

    @if ($restaurantes->isEmpty())

        <section class="my-restaurants-empty">
            <div class="empty-icon">⌂</div>
            <h2>Aún no tienes restaurantes publicados</h2>
            <p>
                Cuando una solicitud sea aprobada, tu restaurante
                aparecerá aquí para que puedas administrarlo.
            </p>

            <a href="{{ route('publicar') }}" class="my-restaurants-publish">
                Publicar restaurante
            </a>
        </section>

    @else

        <section class="my-restaurants-list">

            <div class="my-restaurants-list-heading">
                <h2>Tus establecimientos</h2>
                <span>{{ $restaurantes->count() }}
                    {{ $restaurantes->count() === 1 ? 'restaurante' : 'restaurantes' }}
                </span>
            </div>

            <div class="my-restaurants-grid">

                @foreach ($restaurantes as $restaurante)

                    <article class="my-restaurant-card">

                        <div class="my-restaurant-image">
                            @if ($restaurante->imagenes->isNotEmpty())
                                <img
                                    src="{{ $restaurante->imagenes->first()->url }}"
                                    alt="Fotografía de {{ $restaurante->nombre }}"
                                >
                            @else
                                <div class="my-restaurant-no-image">
                                    Sin fotografía
                                </div>
                            @endif

                            <span class="my-restaurant-status">
                                Publicado
                            </span>
                        </div>

                        <div class="my-restaurant-content">

                            <span class="my-restaurant-section">
                                {{ $restaurante->seccion->nombre ?? 'Sin sección' }}
                            </span>

                            <h3>{{ $restaurante->nombre }}</h3>

                            <p>{{ $restaurante->direccion }}</p>

                            <div class="my-restaurant-actions">
                                <a href="{{ route('restaurantes.detalle', $restaurante->id_restaurante) }}"
                                   class="my-restaurant-view">
                                    Ver restaurante
                                </a>

                                <a href="{{ route('mis-restaurantes.editar', $restaurante->id_restaurante) }}"
                                    class="my-restaurant-config">
                                    Configurar
                                </a>
                            </div>

                        </div>

                    </article>

                @endforeach

            </div>

        </section>

    @endif

</main>

<x-footer />
