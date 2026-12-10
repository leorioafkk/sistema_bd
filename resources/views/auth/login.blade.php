<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Iniciar sesión — biblio.</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
    <main class="login-layout">
        <section class="welcome-panel" aria-labelledby="welcome-title">
            <a class="brand" href="{{ route('home') }}" aria-label="biblio., inicio">biblio.</a>

            <div class="welcome-copy">
                <p class="eyebrow">Tu biblioteca digital</p>
                <h1 id="welcome-title">La próxima historia te espera.</h1>
                <p class="welcome-description">Encuentra libros, solicita préstamos y sigue tus lecturas.</p>
            </div>

            <p class="panel-footer">biblio. <span aria-hidden="true">/</span> Biblioteca digital</p>
        </section>

        <section class="form-panel" aria-labelledby="login-title">
            <div class="login-card">
                <p class="eyebrow form-eyebrow">Acceso a la cuenta</p>
                <h2 id="login-title">Iniciar sesión</h2>
                <p class="form-intro">Introduce tus datos para acceder a la biblioteca.</p>

                @if (session('status'))
                    <p class="notice notice-success" role="status">{{ session('status') }}</p>
                @endif

                @if ($errors->any())
                    <p class="notice notice-error" role="alert">{{ $errors->first() }}</p>
                @endif

                <form class="login-form" method="POST" action="{{ route('login.store') }}">
                    @csrf

                    <div class="form-group">
                        <label for="email">Correo electrónico</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            placeholder="nombre@ejemplo.com"
                            autocomplete="username"
                            required
                            autofocus
                            @if ($errors->has('email')) aria-invalid="true" aria-describedby="email-error" @endif
                        >
                        @error('email')
                            <span class="field-error" id="email-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">Contraseña</label>
                        <div class="password-field">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                placeholder="Introduce tu contraseña"
                                autocomplete="current-password"
                                required
                                @if ($errors->has('password')) aria-invalid="true" aria-describedby="password-error" @endif
                            >
                            <button
                                class="password-toggle"
                                type="button"
                                id="toggle-password"
                                aria-controls="password"
                                aria-label="Mostrar contraseña"
                            >Mostrar</button>
                        </div>
                        @error('password')
                            <span class="field-error" id="password-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <button class="submit-button" type="submit">Entrar a la biblioteca</button>
                </form>

                <p class="help-note">¿No puedes acceder? Pide ayuda en el mostrador de la biblioteca.</p>
            </div>
        </section>
    </main>

    <script>
        const passwordInput = document.getElementById('password');
        const passwordToggle = document.getElementById('toggle-password');

        passwordToggle.addEventListener('click', () => {
            const shouldShowPassword = passwordInput.type === 'password';
            passwordInput.type = shouldShowPassword ? 'text' : 'password';
            passwordToggle.textContent = shouldShowPassword ? 'Ocultar' : 'Mostrar';
            passwordToggle.setAttribute(
                'aria-label',
                shouldShowPassword ? 'Ocultar contraseña' : 'Mostrar contraseña',
            );
        });
    </script>
</body>
</html>
