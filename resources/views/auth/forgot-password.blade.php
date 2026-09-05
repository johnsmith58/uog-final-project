<!DOCTYPE html>
<html lang="en">

<head>
    <title>{{ config('app.name') }} | Forgot Password</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="{{ asset('backend/media/logos/new/favicon.ico') }}" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:400,500,600,700">
    <link href="{{ asset('backend/plugins/global/plugins.bundle.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/css/auth-pages.css') }}" rel="stylesheet">
</head>

<body class="auth-page">
    <main class="auth-shell">
        @include('auth.partials.property-brand')
        <section class="auth-main">
            <div class="auth-card">
                <a class="auth-back" href="{{ route('login') }}"><i class="bi bi-arrow-left"></i> Back to login</a>
                <div class="auth-card__icon"><i class="bi bi-lock" aria-hidden="true"></i></div>
                <h2>Reset your password</h2>
                <p class="auth-card__subtitle">Enter the email associated with your account and we'll send you a
                    password reset link.</p>
                @if (session('status'))
                    <div class="auth-alert auth-alert--success" role="status"><i class="bi bi-check-circle me-2" style="margin-right: 10px;"
                            aria-hidden="true"></i>{{ session('status') }}</div>
                @endif
                <form method="POST" action="{{ route('password.email') }}" data-auth-form>
                    @csrf
                    <div class="auth-field">
                        <label for="email">{{ __('default.email') }}</label>
                        <div class="auth-input-wrap"><i class="bi bi-envelope" aria-hidden="true"></i>
                            <input id="email" class="auth-input @error('email') is-invalid @enderror" type="email"
                                name="email" value="{{ old('email') }}" placeholder="you@example.com"
                                autocomplete="email" autofocus required>
                        </div>
                        @error('email')<span class="auth-error" role="alert">{{ $message }}</span>@enderror
                    </div>
                    <div class="auth-note"><i class="bi bi-shield-check" aria-hidden="true"></i><span>For your security,
                            a secure password reset link will be sent to your registered email address.</span></div>
                    <button class="auth-submit" type="submit"><i class="bi bi-envelope"
                            aria-hidden="true"></i><span>Send Password Reset Link</span></button>
                </form>
                <p class="auth-footer-link">Remember your password? <a class="auth-link"
                        href="{{ route('login') }}">Sign in</a></p>
            </div>
        </section>
    </main>
    <script>document.querySelector('[data-auth-form]')?.addEventListener('submit', function () { const button = this.querySelector('[type="submit"]'); button.disabled = true; button.querySelector('span').textContent = 'Sending reset link...' });</script>
</body>

</html>