<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>MID 47</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:wght@400;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}?v=2">
</head>

<body>
    <div class="page-shell">
        <x-header />

        <main class="main-content">
            <x-navegacion />

            <x-hero
                :imagen-principal="$imagenPrincipal"
                :total-restaurantes="$restaurantes->count()"
                :info-corredor="$infoCorredor"
            />


            <section class="filters">
                <x-filtros :secciones="$secciones" />
            </section>

            <section class="section-block">
                <h2>Restaurantes</h2>

                @if ($restaurantes->isEmpty())
                    <p>Aún no hay restaurantes activos para mostrar.</p>
                @else
                    <div class="card-grid three-up">
                        @foreach ($restaurantes as $restaurante)
                            <x-restaurantCard :restaurante="$restaurante" />
                        @endforeach
                    </div>
                @endif
            </section>
        </main>

        <x-footer />
    </div>

    <button id="scroll-to-top" class="scroll-to-top" type="button" aria-label="Subir hasta arriba" title="Subir hasta arriba">
        ↑
    </button>

    <script>
        document.querySelectorAll('.filtros .chip').forEach((chip) => {
            chip.addEventListener('click', () => {
                const filter = chip.dataset.filter;

                document.querySelectorAll('.filtros .chip').forEach((item) => {
                    item.classList.toggle('active', item === chip);
                });

                document.querySelectorAll('.restaurant-card').forEach((card) => {
                    card.hidden = filter !== 'todos' && card.dataset.category !== filter;
                });
            });
        });

        const scrollToTopButton = document.getElementById('scroll-to-top');

        window.addEventListener('scroll', () => {
            scrollToTopButton.classList.toggle('visible', window.scrollY > 300);
        });

        scrollToTopButton.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    </script>
</body>
</html>