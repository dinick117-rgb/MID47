
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Administración | MID 47</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />

    <link
        href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:wght@400;700&family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    />

    <link rel="stylesheet" href="{{ asset('css/styles.css') }}?v=3">
</head>

<body>

    <div class="page-shell">

        <x-header />

        <main class="main-content">

            <!-- Encabezado del panel -->
            <section class="admin-heading">

                <div>
                    <span class="admin-heading-label">MID 47 · Administración</span>

                    <h1>Panel de administración</h1>

                    <p>
                        Gestiona las solicitudes de restaurantes de MID 47.
                    </p>
                </div>

            </section>

            <!-- Estadísticas -->
            <section class="section-block admin-dashboard">

                <div class="admin-stats">

                    <article class="admin-stat-card admin-stat-pending">
                        <h3>Solicitudes pendientes</h3>
                        <p>{{ $pendientes }}</p>
                    </article>

                    <article class="admin-stat-card admin-stat-approved">
                        <h3>Restaurantes aprobados</h3>
                        <p>{{ $aprobadas }}</p>
                    </article>

                    <article class="admin-stat-card admin-stat-rejected">
                        <h3>Restaurantes rechazados</h3>
                        <p>{{ $rechazadas }}</p>
                    </article>

                </div>

            </section>

            <!-- Solicitudes -->
            <section class="admin-solicitudes">

                <div class="admin-section-heading">

                    <div>
                        <h2>Solicitudes por revisar</h2>

                        <p>
                            Revisa la información de los establecimientos
                            que desean formar parte del corredor.
                        </p>
                    </div>

                    <span class="admin-total">
                        {{ $solicitudes->count() }} pendientes
                    </span>

                </div>

                @forelse ($solicitudes as $solicitud)

                    <article class="solicitud-card">

                        <!-- Encabezado de la tarjeta -->
                        <div class="solicitud-header">

                            <div>
                                <span class="solicitud-etiqueta">
                                    Nueva solicitud
                                </span>

                                <h3>{{ $solicitud->nombre }}</h3>

                                <p class="solicitud-seccion">
                                    {{ $solicitud->seccion }}
                                </p>
                            </div>

                            <span class="solicitud-estado">
                                Pendiente
                            </span>

                        </div>

                        <!-- Información del restaurante -->
                        <div class="solicitud-contenido">

                            <div class="solicitud-datos">

                                <div class="solicitud-dato">
                                    <span>Solicitante</span>

                                    <strong>
                                        {{ $solicitud->solicitante }}
                                    </strong>
                                </div>

                                <div class="solicitud-dato">
                                    <span>Correo electrónico</span>

                                    <strong>
                                        {{ $solicitud->correo }}
                                    </strong>
                                </div>

                                <div class="solicitud-dato">
                                    <span>Dirección</span>

                                    <strong>
                                        {{ $solicitud->direccion }}
                                    </strong>
                                </div>

                                <div class="solicitud-dato">
                                    <span>Rango de precios</span>

                                    <strong>
                                        {{ $solicitud->rango_precios ?: 'No especificado' }}
                                    </strong>
                                </div>

                            </div>

                            <!-- Descripción -->
                            <div class="solicitud-descripcion">

                                <span>Descripción del restaurante</span>

                                <p>
                                    {{ $solicitud->descripcion ?: 'No se proporcionó una descripción.' }}
                                </p>

                            </div>

                        </div>

                        <!-- Acciones -->
                        <div class="solicitud-footer">

                            <span class="solicitud-fecha">
                                Fecha de registro:
                                {{ $solicitud->fecha_registro }}
                            </span>

                            <div class="admin-actions">

                                <form
                                    action="{{ route('admin.aprobar', $solicitud->id_restaurante) }}"
                                    method="POST"
                                >
                                    @csrf

                                    <button
                                        type="submit"
                                        class="admin-btn-approve"
                                    >
                                        Aprobar restaurante
                                    </button>
                                </form>

                                <form
                                    action="{{ route('admin.rechazar', $solicitud->id_restaurante) }}"
                                    method="POST"
                                >
                                    @csrf

                                    <button
                                        type="submit"
                                        class="admin-btn-reject"
                                    >
                                        Rechazar solicitud
                                    </button>
                                </form>

                            </div>

                        </div>

                    </article>

                @empty

                    <div class="admin-vacio">

                        <h3>¡Todo al día!</h3>

                        <p>
                            No hay solicitudes pendientes por el momento.
                        </p>

                    </div>

                @endforelse

            </section>

        </main>

        <x-footer />

    </div>

</body>
</html>
