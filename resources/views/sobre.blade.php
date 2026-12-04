<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre MID 47</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:wght@400;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}?v=3">
</head>
<body>
    <div class="page-shell">
        <x-header />
        <main class="main-content page-content">
            <div class="about-container">

                <div class="about-header">
                    @if ($sobreNosotros)
                        <h1>{{ $sobreNosotros->titulo }}</h1>
                        <p>{{ $sobreNosotros->contenido }}</p>
                    @else
                        <h1>Sobre MID 47</h1>
                        <p>MID 47 reúne los sabores, restaurantes y puestos de Mérida alrededor del corredor gastronómico, conectando la tradición con nuevas experiencias culinarias.</p>
                    @endif
                </div>

                <div class="about-grid">

                    <div class="about-card">
                        <div class="about-icon">🏛️</div>
                        <h3>Gastronomía Tradicional</h3>
                        <p>
                            Una fusión única entre la herencia ancestral maya y la época colonial. Disfruta los clásicos inconfundibles como la <strong>Cochinita Pibil</strong>, la <strong>Sopa de Lima</strong>, los <strong>Panuchos, Salbutes, Queso Relleno</strong> y los <strong>Papadzules</strong>.
                        </p>
                    </div>

                    <div class="about-card">
                        <div class="about-icon">🌍</div>
                        <h3>Otras Gastronomías</h3>
                        <p>
                            Mérida es hoy una ciudad cosmopolita. Explora desde auténticos antojitos de otras regiones de México hasta propuestas internacionales de cocina europea, latinoamericana y asiática (sushi, ramen y más).
                        </p>
                    </div>

                    <div class="about-card">
                        <div class="about-icon">📍</div>
                        <h3>El Corredor Gastronómico</h3>
                        <p>
                            El epicentro del movimiento culinario actual en zonas clave como la <strong>Calle 47</strong> y el Centro Histórico, un espacio que conecta cantinas tradicionales, cocina de autor y cafeterías de especialidad.
                        </p>
                    </div>

                </div>

                <div class="about-banner">
                    <h3>¿Listo para explorar los sabores?</h3>
                    <p>Descubre todas las opciones disponibles en el corredor y encuentra tu próximo lugar favorito.</p>
                </div>

            </div>
        </main>
        <x-footer />
    </div>
</body>
</html>