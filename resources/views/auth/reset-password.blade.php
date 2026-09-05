<!DOCTYPE html>
<html lang="en">

<head>
    <title>{{ config('app.name') }} | Set New Password</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>document.documentElement.classList.toggle('dark-mode', localStorage.getItem('dashboard-theme') === 'dark');</script>
    
    <link rel="shortcut icon" href="{{ asset('backend/media/logos/new/favicon.ico') }}" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:400,500,600,700">
    <link href="{{ asset('backend/plugins/global/plugins.bundle.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/css/auth-pages.css') }}" rel="stylesheet">
</head>

<body class="auth-page auth-page--reset-password">
    <main class="auth-shell">
        @include('auth.partials.property-brand')
        <section class="auth-main">
            <div class="auth-card">
                <a class="auth-back" href="{{ route('login') }}"><i class="bi bi-arrow-left" aria-hidden="true"></i> Back to login</a>
                <h2>Set your new password</h2>
                <p class="auth-card__subtitle">Choose a new password to securely access your {{ config('app.name') }} account.</p>
                @if (session('status'))
                    <div class="auth-alert auth-alert--success" role="status">{{ session('status') }}</div>
                @endif
                @error('token')<span class="auth-error" role="alert">{{ $message }}</span>@enderror
                <form action="{{ route('password.update') }}" method="POST" data-auth-form>
                    @csrf
                    <input type="hidden" name="token" value="{{ $request->route('token') }}">
                    <input type="hidden" name="email" value="{{ old('email', $request->email) }}">
                    @error('email')<span class="auth-error" role="alert">{{ $message }}</span>@enderror
                    <div class="auth-field">
                        <label for="password">{{ __('default.password') }}</label>
                        <div class="auth-input-wrap"><i class="bi bi-lock" aria-hidden="true"></i>
                            <input id="password" type="password" class="auth-input @error('password') is-invalid @enderror"
                                name="password" placeholder="Enter your new password" autocomplete="new-password" required>
                            <button class="auth-password-toggle" type="button" aria-label="Show new password"
                                aria-controls="password" aria-pressed="false" data-password-toggle="password" data-password-label="new password">
                                <i class="bi bi-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                        @error('password')<span class="auth-error" role="alert">{{ $message }}</span>@enderror
                    </div>
                    <div class="auth-field">
                        <label for="password_confirmation">{{ __('default.confirm_password') }}</label>
                        <div class="auth-input-wrap"><i class="bi bi-lock" aria-hidden="true"></i>
                            <input id="password_confirmation" type="password"
                                class="auth-input @error('password_confirmation') is-invalid @enderror"
                                name="password_confirmation" placeholder="Confirm your new password" autocomplete="new-password" required>
                            <button class="auth-password-toggle" type="button" aria-label="Show password confirmation"
                                aria-controls="password_confirmation" aria-pressed="false" data-password-toggle="password_confirmation" data-password-label="password confirmation">
                                <i class="bi bi-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                        @error('password_confirmation')<span class="auth-error" role="alert">{{ $message }}</span>@enderror
                    </div>
                    <button class="auth-submit" type="submit"><i class="bi bi-shield-check" aria-hidden="true"></i><span>Reset password</span></button>
                </form>
                <p class="auth-footer-link">Already reset your password? <a class="auth-link" href="{{ route('login') }}">Sign in</a></p>
            </div>
        </section>
    </main>
    <script>
        document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
            button.addEventListener('click', function () {
                const input = document.getElementById(this.dataset.passwordToggle);
                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                this.setAttribute('aria-label', (show ? 'Hide ' : 'Show ') + this.dataset.passwordLabel);
                this.setAttribute('aria-pressed', String(show));
                this.querySelector('i').className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
            });
        });
        document.querySelector('[data-auth-form]').addEventListener('submit', function () {
            const button = this.querySelector('[type="submit"]');
            button.disabled = true;
            button.querySelector('span').textContent = 'Resetting password...';
        });
    </script>
</body>

</html>
