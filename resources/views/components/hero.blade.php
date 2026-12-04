@props(['imagenPrincipal', 'totalRestaurantes', 'infoCorredor'])

<section class="hero">

    <div class="hero-copy">

        <div class="hero-heading">
            <h1>Los sabores de Mérida en un corredor</h1>

            <p class="hero-subtitle">
                Descubre los mejores restaurantes del corredor
                y sus alrededores.
            </p>
        </div>

        <div class="hero-info">
            <h2>{{ $infoCorredor->titulo ?? 'Corredor Gastronómico' }}</h2>

            <p>{{ $infoCorredor ? $infoCorredor->contenido : '' }}</p>
        </div>

    </div>

    <div
        class="hero-image"
        @if ($imagenPrincipal)
            style="background-image: linear-gradient(180deg, rgba(254, 79, 118, 0.08), rgba(47, 137, 249, 0.15)), url('{{ $imagenPrincipal->url }}')"
        @endif
    >
        <div class="hero-overlay">
            <span>{{ $totalRestaurantes }} opciones</span>
        </div>
    </div>

</section>
