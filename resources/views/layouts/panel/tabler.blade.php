<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <meta http-equiv="X-UA-Compatible" content="ie=edge" />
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
  @php
    $isGuruPanel = Auth::check() && Auth::user()->role === 'Guru';
  @endphp
  <title>Attendify · Dashboard {{ $isGuruPanel ? 'Guru' : 'Admin' }}</title>
  <link rel="icon" type="image/svg+xml" href="{{ asset('assets/img/logo-attendify-icon.svg') }}">
  <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}" sizes="192x192">
  <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
  <!-- CSS files -->
  <link href="{{ asset('tabler/dist/css/tabler.min.css?1674944402') }}" rel="stylesheet" />
  <link href="{{ asset('tabler/dist/css/tabler-flags.min.css?1674944402') }}" rel="stylesheet" />
  <link href="{{ asset('tabler/dist/css/tabler-payments.min.css?1674944402') }}" rel="stylesheet" />
  <link href="{{ asset('tabler/dist/css/tabler-vendors.min.css?1674944402') }}" rel="stylesheet" />
  <link href="{{ asset('tabler/dist/css/demo.min.css?1674944402') }}" rel="stylesheet" />
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
    crossorigin="" />
  <style>
    @import url('https://rsms.me/inter/inter.css');

    :root {
      --tblr-font-sans-serif: 'Inter Var', -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif;
    }

    body {
      font-feature-settings: "cv03", "cv04", "cv11";
    }
  </style>
  <link rel="stylesheet" href="{{ asset('assets/css/attendify-admin.css') }}">
</head>

<body>
  <div class="page">
    <!-- Sidebar -->
    @include('layouts.panel.sidebar')
    <!-- Navbar -->
    @include('layouts.panel.header')

    <main class="page-wrapper">
      @yield('content')
      @include('layouts.panel.footer')
    </main>
  </div>

  <!-- Tabler Core & Helpers -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
  <script src="{{ asset('tabler/dist/js/tabler.min.js?1674944402') }}" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
    integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
    crossorigin=""></script>

  <script src="{{ asset('assets/js/theme-switch.js') }}" defer></script>
  @stack('myscript')
</body>

</html>
