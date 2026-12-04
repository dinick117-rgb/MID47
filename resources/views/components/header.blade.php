<header class="topbar">

    <a href="{{ route('inicio') }}" class="brand-wrapper">
        <div class="brand-mark"></div>
        <div class="brand-name">MID 47</div>
    </a>

    <button
        class="menu-toggle"
        type="button"
        aria-label="Abrir menú"
        aria-expanded="false">
        <span></span>
        <span></span>
        <span></span>
    </button>

    <div class="main-nav">
        <a href="{{ route('inicio') }}" class="color1">Inicio</a>
        <a href="{{ route('restaurantes') }}" class="color1">Restaurantes</a>
        <a href="{{ route('sobre') }}" class="color1">Sobre Mid</a>
    </div>

    <nav class="top-actions">

        @if (session()->has('usuario_id'))

            <details class="user-menu">

                <summary class="user-info">
                    <span class="user-avatar">
                        {{ strtoupper(substr(session('usuario_nombre'), 0, 1)) }}
                    </span>

                    <span class="user-name">
                        {{ session('usuario_nombre') }}
                    </span>
                </summary>

                <div class="user-dropdown">

                    <p>¡Hola, {{ session('usuario_nombre') }}!</p>

                    @if (session('usuario_tipo') === 'admin')

                        <a href="{{ route('admin.index') }}" class="admin-link">
                            Administrar solicitudes
                        </a>

                    @elseif (session('usuario_tipo') === 'dueno')

                        <a href="{{ route('mis-restaurantes') }}" class="admin-link">
                            Mis restaurantes
                        </a>

                    @endif

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="logout-button">
                            Cerrar sesión
                        </button>
                    </form>

                </div>

            </details>

            <a href="{{ route('publicar') }}" class="btn btn-green">
                Publicar restaurante
            </a>

        @else

            <a href="{{ route('acceso', ['tab' => 'login']) }}"
               class="access-button">
                Iniciar sesión
            </a>

            <a href="{{ route('acceso', ['tab' => 'register']) }}"
               class="access-button">
                Registrarse
            </a>

        @endif

    </nav>

</header>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const topbar = document.querySelector('.topbar');
    const menuToggle = document.querySelector('.menu-toggle');

    if (!topbar || !menuToggle) return;

    menuToggle.addEventListener('click', function () {
        const abierto = topbar.classList.toggle('menu-open');
        menuToggle.setAttribute('aria-expanded', abierto);
    });

    topbar.querySelectorAll('.main-nav a, .top-actions a')
        .forEach(function (link) {
            link.addEventListener('click', function () {
                topbar.classList.remove('menu-open');
                menuToggle.setAttribute('aria-expanded', 'false');
            });
        });

    document.addEventListener('click', function (event) {
        document.querySelectorAll('.user-menu[open]').forEach(function (menu) {
            if (!menu.contains(event.target)) {
                menu.removeAttribute('open');
            }
        });
    });

});
</script>
