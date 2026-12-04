@props(['secciones'])

<section class="filtros">

    <button class="chip active" data-filter="todos">Todos</button>
    @foreach ($secciones as $seccion)
        <button class="chip" data-filter="{{ $seccion->slug }}">{{ $seccion->nombre }}</button>
    @endforeach

</section>