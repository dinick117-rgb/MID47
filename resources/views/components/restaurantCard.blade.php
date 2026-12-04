@props(['restaurante'])

@php
    $imagen = $restaurante->imagenes->first();
    $tipo = $restaurante->seccion?->nombre ?? 'Restaurante';
@endphp

<article
    class="restaurant-card"
    data-id="{{ $restaurante->id_restaurante }}"
    data-category="{{ $restaurante->seccion?->slug }}"
>
    <div
        class="card-image"
        @if ($imagen) role="img" aria-label="{{ $imagen->texto_alternativo ?? $restaurante->nombre }}" style="background-image: url('{{ $imagen->url }}')" @endif
    ></div>

    <div class="card-body">
        <div class="card-title-row">
            <h3>{{ $restaurante->nombre }}</h3>
        </div>

        <p class="food-type">
            <span>{{ $tipo }}</span>
        </p>

        @if ($restaurante->resena)
            <p class="restaurant-reviews">{{ $restaurante->resena }}</p>
        @endif

        <div class="meta-row location-row">
            <span>◎</span>
            <span>{{ $restaurante->direccion }}</span>
        </div>

        <div class="price-row">
            <span>{{ $restaurante->rango_precios }}</span>
        </div>

        <a href="{{ route('restaurantes.detalle', ['id' => $restaurante->id_restaurante]) }}" class="card-button">
            Ver más
        </a>
    </div>
</article>
