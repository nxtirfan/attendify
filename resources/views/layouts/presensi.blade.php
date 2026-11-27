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
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent" />
    <title>@yield('title', 'Attendify')</title>
    <meta name="description" content="Attendify: Sistem Presensi Berbasis GPS dan Selfie" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/img/logo-attendify-icon.svg') }}" />
    <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}" sizes="192x192" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/img/icon/192x192.png') }}" />
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}" />
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    <link rel="stylesheet" href="{{ asset('assets/css/attendify.css') }}" />
    @stack('head')
</head>

@php
    $hasSubpage = View::hasSection('subpage_title');
    $hasBackNav = View::hasSection('subpage_back');
    $user = Auth::user();
    $siswa = $user?->siswa;
    $fotoUrl = !empty($siswa?->foto) ? Storage::url('public/uploads/siswa/' . $siswa->foto) : null;
    $initials = $user ? $user->initials() : 'SW';
@endphp

<body class="attendify-student-body {{ $hasSubpage ? 'has-subpage' : '' }}">
    <a class="attendify-skip-link" href="#main-content">Lewati ke konten utama</a>

    <header class="attendify-topbar">
        <div class="attendify-topbar__inner">
            <a href="/dashboard" class="attendify-topbar__brand" aria-label="Beranda Attendify">
                <img src="{{ asset('assets/img/logo-attendify-indigo.svg') }}" alt="Attendify" class="attendify-topbar__logo attendify-logo--light">
                <img src="{{ asset('assets/img/logo-attendify-white.svg') }}" alt="Attendify" class="attendify-topbar__logo attendify-logo--dark">
            </a>

            @if ($hasSubpage)
                <div class="attendify-mobile-subbar">
                    @if ($hasBackNav)
                        <a href="@yield('subpage_back', '/dashboard')" class="attendify-page-head__back" aria-label="Kembali">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M15 18l-6-6 6-6" />
                            </svg>
                        </a>
                    @endif
                    <span class="attendify-mobile-subbar__title" aria-hidden="true">@yield('subpage_title')</span>
                </div>
            @endif

            @include('layouts.bottom-nav')

            <div class="attendify-topbar__actions">
                <button type="button" class="attendify-avatar-btn" popovertarget="attendify-user-menu" aria-label="Menu akun siswa">
                    @include('layouts.partials.avatar', [
                        'src' => $fotoUrl,
                        'name' => $siswa?->nama_lengkap ?? ($user?->displayName() ?? 'Siswa'),
                        'initials' => $initials,
                        'size' => 'md',
                    ])
                </button>

                <ul id="attendify-user-menu" popover class="attendify-user-menu">
                    <li class="attendify-user-menu__header">
                        <strong>{{ $siswa?->nama_lengkap ?? $user?->displayName() }}</strong>
                        <span>{{ $siswa?->nis ? 'NIS ' . $siswa->nis : 'Siswa' }}</span>
                    </li>
                    <li>
                        <a href="/editprofile" class="attendify-user-menu__item">Ubah Profil</a>
                    </li>
                    <li class="attendify-user-menu__theme" data-theme-control>
                        <div class="attendify-theme-head">
                            <span>Tema</span>
                            <small class="attendify-theme-hint" data-theme-hint>Sistem</small>
                        </div>
                        <div class="attendify-theme-group" role="group" aria-label="Pilih tema tampilan">
                            @include('layouts.partials.theme-buttons', ['btnClass' => 'attendify-theme-btn'])
                        </div>
                    </li>
                    <li>
                        <a href="/proseslogout" class="attendify-user-menu__item attendify-user-menu__item--danger">Keluar</a>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <main id="main-content" class="attendify-main">
        @if ($hasSubpage)
            <div class="attendify-page-head">
                <h1 class="attendify-page-head__title">@yield('subpage_title')</h1>
            </div>
        @endif

        @yield('content')
    </main>

    @include('layouts.script')
</body>

</html>
