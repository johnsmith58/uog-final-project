<!DOCTYPE html>
<html lang="en">

<head>
    <title>{{ config('app.name') }} | Login</title>
    <meta charset="utf-8">
    <link rel="shortcut icon" href="{{ asset('backend/media/logos/new/favicon.ico') }}" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>document.documentElement.classList.toggle('dark-mode', localStorage.getItem('dashboard-theme') === 'dark');</script>
    
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:400,500,600,700">
    <link href="{{ asset('backend/plugins/global/plugins.bundle.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/css/auth-pages.css') }}" rel="stylesheet">
</head>

<body class="auth-page">
    <main class="auth-shell">
        @include('auth.partials.property-brand')
        <section class="auth-main">
            <div class="auth-card">
                <h2>Welcome back</h2>
                <p class="auth-card__subtitle">Sign in to your {{ config('app.name') }} account</p>
                <form action="{{ route('login') }}" method="POST" data-auth-form>
                    @csrf
                    <div class="auth-field">
                        <label for="username">{{ __('default.username') }}</label>
                        <div class="auth-input-wrap"><i class="bi bi-person" aria-hidden="true"></i>
                            <input id="username" type="text" class="auth-input @error('username') is-invalid @enderror"
                                name="username" value="{{ old('username') }}" placeholder="Enter your username"
                                autocomplete="username" autofocus required>
                        </div>
                        @error('username')<span class="auth-error" role="alert">{{ $message }}</span>@enderror
                    </div>
                    <div class="auth-field">
                        <label for="password">{{ __('default.password') }}</label>
                        <div class="auth-input-wrap"><i class="bi bi-lock" aria-hidden="true"></i>
                            <input id="password" type="password"
                                class="auth-input @error('password') is-invalid @enderror" name="password"
                                placeholder="Enter your password" autocomplete="current-password" required>
                            <button class="auth-password-toggle" type="button" aria-label="Show password"
                                data-password-toggle><i class="bi bi-eye" aria-hidden="true"></i></button>
                        </div>
                        @error('password')<span class="auth-error" role="alert">{{ $message }}</span>@enderror
                    </div>
                    <div class="auth-options">
                        <label class="auth-check" for="remember"><input id="remember" type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}><span>{{ __('default.remember_me') }}</span></label>
                        @if (Route::has('password.request'))<a class="auth-link"
                        href="{{ route('password.request') }}">{{ __('default.forget_password') }}</a>@endif
                    </div>
                    <button class="auth-submit" type="submit"><i class="bi bi-box-arrow-in-right"
                            aria-hidden="true"></i><span>{{ __('default.login') }}</span></button>
                </form>
            </div>
        </section>
    </main>
    <script>
        document.querySelector('[data-password-toggle]')?.addEventListener('click', function () { const input = document.getElementById('password'); const show = input.type === 'password'; input.type = show ? 'text' : 'password'; this.setAttribute('aria-label', show ? 'Hide password' : 'Show password'); this.querySelector('i').className = show ? 'bi bi-eye-slash' : 'bi bi-eye' });
        document.querySelector('[data-auth-form]')?.addEventListener('submit', function () { const button = this.querySelector('[type="submit"]'); button.disabled = true; button.querySelector('span').textContent = 'Signing in...' });
    </script>
</body>

</html>
