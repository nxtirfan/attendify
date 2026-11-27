<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta name="color-scheme" content="light dark" />
    <script>
        try {
            const s = localStorage.getItem('color-scheme');
            if (s === 'light' || s === 'dark') {
                document.querySelector('meta[name="color-scheme"]').content = s;
            }
        } catch (_) {}
    </script>
    <meta name="theme-color" content="#2446c8" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#0b0f17" media="(prefers-color-scheme: dark)" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent" />
    <title>Attendify · Masuk</title>
    <meta name="description" content="Attendify: Sistem Presensi Berbasis GPS dan Selfie" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/img/logo-attendify-icon.svg') }}" />
    <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}" sizes="192x192" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/img/icon/192x192.png') }}" />
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}" />
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    <link rel="stylesheet" href="{{ asset('assets/css/attendify.css') }}" />
</head>

<body class="attendify-login-body">
    <main class="attendify-login-shell">
        <div class="attendify-login-brand">
            <img src="{{ asset('assets/img/logo-attendify-white.svg') }}" alt="Attendify" class="attendify-login-logo">
            <p class="attendify-login-tagline">Presensi Berbasis GPS &amp; Selfie</p>
        </div>

        <section class="attendify-login-card" aria-labelledby="login-heading">
            <header class="attendify-login-header">
                <h1 id="login-heading">Masuk ke akunmu</h1>
                <p>Gunakan NIS atau username terdaftar untuk melanjutkan.</p>
            </header>

            @if ($errors->any())
                <div class="attendify-alert attendify-alert--error" role="alert">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 8v5" />
                        <path d="M12 16h.01" />
                    </svg>
                    <div>
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            <form action="/proseslogin" method="POST" class="attendify-form" id="login-form">
                @csrf
                <div class="attendify-field">
                    <label class="attendify-field__label" for="nis">NIS / Username</label>
                    <input
                        type="text"
                        name="nis"
                        id="nis"
                        class="attendify-input"
                        value="{{ old('nis') }}"
                        placeholder="Masukkan NIS atau Username"
                        autocomplete="username"
                        autocapitalize="none"
                        autocorrect="off"
                        spellcheck="false"
                        required
                        autofocus>
                </div>

                <div class="attendify-field">
                    <label class="attendify-field__label" for="password">Kata Sandi</label>
                    <div class="attendify-password-wrap">
                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="attendify-input"
                            placeholder="Masukkan Kata Sandi"
                            autocomplete="current-password"
                            required>
                        <button
                            type="button"
                            class="attendify-pw-toggle"
                            id="toggle-password"
                            aria-label="Tampilkan kata sandi"
                            aria-controls="password"
                            aria-pressed="false">
                            <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <svg class="icon-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" hidden>
                                <path d="M10.585 10.587a2 2 0 0 0 2.829 2.828" />
                                <path d="M16.681 16.673A8.717 8.717 0 0 1 12 18c-5.5 0-9.5-5-10-6 .618-1.158 1.908-2.88 3.806-4.191m2.976-1.366A9.858 9.858 0 0 1 12 6c5.5 0 9.5 5 10 6a14.482 14.482 0 0 1-2.502 3.218" />
                                <path d="M3 3l18 18" />
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="attendify-btn attendify-btn--primary attendify-btn--block" id="login-submit">
                    Masuk ke Attendify
                </button>
            </form>

            @if (config('app.demo_mode'))
                <details class="attendify-demo-disclosure">
                    <summary class="attendify-demo-trigger">
                        <svg class="attendify-demo-chevron" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                        <span>Akses Demo</span>
                    </summary>
                    <div class="attendify-demo-panel">
                        <div class="attendify-demo-panel__head">
                            <span class="attendify-demo-badge">Data direset berkala</span>
                        </div>
                        <div class="attendify-demo-grid">
                            <form action="{{ route('demo.login', ['role' => 'siswa']) }}" method="POST">
                                @csrf
                                <button type="submit" class="attendify-demo-btn" data-demo-role="siswa">Siswa</button>
                            </form>
                            <form action="{{ route('demo.login', ['role' => 'guru']) }}" method="POST">
                                @csrf
                                <button type="submit" class="attendify-demo-btn" data-demo-role="guru">Guru</button>
                            </form>
                            <form action="{{ route('demo.login', ['role' => 'admin']) }}" method="POST">
                                @csrf
                                <button type="submit" class="attendify-demo-btn" data-demo-role="admin">Admin</button>
                            </form>
                        </div>
                        <p class="attendify-demo-box__note">Gunakan akun demo untuk mencoba fitur Attendify. Perubahan data selama pengujian akan dihapus saat reset berkala dan data dikembalikan ke kondisi awal.</p>
                    </div>
                </details>
            @endif
        </section>
    </main>

    <script>
        (() => {
            const pwInput = document.getElementById('password');
            const toggleBtn = document.getElementById('toggle-password');
            const loginForm = document.getElementById('login-form');
            const submitBtn = document.getElementById('login-submit');

            if (toggleBtn && pwInput) {
                const eyeOpen = toggleBtn.querySelector('.icon-eye');
                const eyeOff = toggleBtn.querySelector('.icon-eye-off');
                toggleBtn.addEventListener('click', () => {
                    const isVisible = pwInput.type === 'text';
                    pwInput.type = isVisible ? 'password' : 'text';
                    toggleBtn.setAttribute('aria-pressed', String(!isVisible));
                    toggleBtn.setAttribute('aria-label', isVisible ? 'Tampilkan kata sandi' : 'Sembunyikan kata sandi');
                    if (eyeOpen && eyeOff) {
                        eyeOpen.hidden = !isVisible;
                        eyeOff.hidden = isVisible;
                    }
                });
            }

            if (loginForm && submitBtn) {
                loginForm.addEventListener('submit', () => {
                    if (loginForm.checkValidity()) {
                        submitBtn.textContent = 'Memproses masuk…';
                        submitBtn.setAttribute('aria-disabled', 'true');
                    }
                });
            }
        })();
    </script>
</body>

</html>
