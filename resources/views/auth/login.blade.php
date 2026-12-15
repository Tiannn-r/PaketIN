
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PaketIN</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/paketin-logo-mark.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="login-page">
    <main class="login-shell">
        <section class="login-intro">
            <div>
                <x-brand-logo variant="dark" size="lg" />

                <div class="login-pillars">
                    <div class="login-pillar">
                        <span class="login-pillar-icon" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
                        </span>
                        <span>Aman &amp; Tepercaya</span>
                    </div>
                    <div class="login-pillar">
                        <span class="login-pillar-icon" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </span>
                        <span>Cepat &amp; Tepat Waktu</span>
                    </div>
                    <div class="login-pillar">
                        <span class="login-pillar-icon" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="14" x="3" y="5" rx="2"/><path d="M3 10h18"/></svg>
                        </span>
                        <span>Digital &amp; Modern</span>
                    </div>
                </div>
            </div>

            <div class="login-intro-footer">
                <span>EKSPEDISI &amp; LOGISTIK</span>
                <span>INTERNAL ACCESS</span>
            </div>
        </section>

        <section class="login-content">
            <div class="login-form-wrap">
                <h2>Masuk</h2>
                <p class="login-caption">Masuk ke akun Anda.</p>

                <form action="{{ route('login') }}" method="POST">
                    @csrf

                    <div class="login-field">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" value="{{ old('username') }}" autocomplete="username"
                        >
                        @error('username')
                            <p class="login-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="login-field">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" autocomplete="current-password"
                        >
                        @error('password')
                            <p class="login-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="login-button">Masuk</button>
                </form>
            </div>
        </section>
    </main>
</body>
</html>