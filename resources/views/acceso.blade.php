@php
    $activeTab = request()->query('tab', 'login') === 'register'
        ? 'register'
        : 'login';
@endphp

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Acceso | MID 47</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:wght@400;700&family=Manrope:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/styles.css') }}?v=6">

    <script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}"></script>
</head>

<body class="access-page">

    <div class="page-shell">

        <x-header />

        <main class="main-content page-content">

            <section class="access-container">

                <div class="access-heading">
                    <h1>Bienvenido a MID 47</h1>
                    <p>Descubre los sabores que Mérida tiene para ti.</p>
                </div>

                <div class="access-card">

                    <!-- MENSAJES DE ERROR Y ÉXITO -->
                    @if(session('error'))
                        <div class="alert alert-error">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- ERRORES DE VALIDACIÓN -->
                    @if($errors->any())
                        <div class="alert alert-error">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif


                    <!-- FORMULARIO DE INICIO DE SESIÓN -->
                    <form
                        id="loginForm"
                        class="access-form"
                        method="POST"
                        action="{{ route('login') }}"
                        {{ $activeTab !== 'login' ? 'hidden' : '' }}>

                        @csrf

                        <input type="hidden" name="recaptcha_token" id="loginRecaptchaToken">

                        <h2>¡Qué gusto verte!</h2>
                        <p>Ingresa a tu cuenta para continuar.</p>

                        <label for="loginEmail">
                            Correo electrónico
                        </label>

                        <input
                            type="email"
                            id="loginEmail"
                            name="email"
                            placeholder="ejemplo@correo.com"
                            value="{{ old('email') }}"
                            required>

                        <label for="loginPassword">
                            Contraseña
                        </label>

                        <input
                            type="password"
                            id="loginPassword"
                            name="password"
                            placeholder="Ingresa tu contraseña"
                            required>

                        <p class="register-link">
                            ¿No cuentas con una cuenta?
                            <a href="{{ route('acceso', ['tab' => 'register']) }}">
                                Regístrate
                            </a>
                        </p>

                        <button type="submit" class="access-submit">
                            Iniciar sesión
                        </button>

                    </form>


                    <!-- FORMULARIO DE REGISTRO -->
                    <form
                        id="registerForm"
                        class="access-form"
                        method="POST"
                        action="{{ route('registro') }}"
                        {{ $activeTab !== 'register' ? 'hidden' : '' }}>

                        @csrf

                        <input type="hidden" name="recaptcha_token" id="registerRecaptchaToken">

                        <h2>Crea tu cuenta</h2>
                        <p>Únete a la comunidad de MID 47.</p>

                        <label for="registerName">
                            Nombre completo
                        </label>

                        <input
                            type="text"
                            id="registerName"
                            name="name"
                            placeholder="Tu nombre"
                            value="{{ old('name') }}"
                            required>

                        <label for="registerEmail">
                            Correo electrónico
                        </label>

                        <input
                            type="email"
                            id="registerEmail"
                            name="email"
                            placeholder="ejemplo@correo.com"
                            value="{{ old('email') }}"
                            required>

                        <label for="registerPassword">
                            Contraseña
                        </label>

                        <input
                            type="password"
                            id="registerPassword"
                            name="password"
                            placeholder="Crea una contraseña"
                            required>

                        <label for="confirmPassword">
                            Confirmar contraseña
                        </label>

                        <input
                            type="password"
                            id="confirmPassword"
                            name="password_confirmation"
                            placeholder="Repite tu contraseña"
                            required>

                        <p class="register-link">
                            ¿Ya tienes una cuenta?
                            <a href="{{ route('acceso', ['tab' => 'login']) }}">
                                Inicia sesión
                            </a>
                        </p>

                        <button type="submit" class="access-submit">
                            Crear cuenta
                        </button>

                    </form>

                </div>

            </section>

        </main>

        <x-footer />

    </div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const siteKey = @json(config('services.recaptcha.site_key'));

    function protegerFormulario(formulario, campoToken, accion) {

        formulario.addEventListener('submit', function (event) {

            event.preventDefault();

            grecaptcha.ready(function () {

                grecaptcha.execute(siteKey, { action: accion })
                    .then(function (token) {

                        campoToken.value = token;

                        formulario.submit();

                    });

            });

        });

    }

    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');

    protegerFormulario(
        loginForm,
        document.getElementById('loginRecaptchaToken'),
        'login'
    );

    protegerFormulario(
        registerForm,
        document.getElementById('registerRecaptchaToken'),
        'register'
    );

});
</script>

</body>
</html>
