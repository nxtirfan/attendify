@php
  $user = Auth::user();
  $isGuru = $user && $user->role === 'Guru';
  $displayName = $user ? $user->displayName() : 'Pengguna';
  $initials = $user ? $user->initials() : 'AD';
  $roleLabel = $isGuru ? 'Guru' : 'Administrator';
@endphp
<header class="navbar navbar-expand-md navbar-light d-none d-lg-flex d-print-none">
  <div class="container-xl">
    <div class="d-flex align-items-center gap-2 text-muted small">
      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
        fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"
        stroke-linejoin="round" class="icon flex-shrink-0" aria-hidden="true">
        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
        <path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z" />
        <path d="M16 3v4" />
        <path d="M8 3v4" />
        <path d="M4 11h16" />
      </svg>
      <span>{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
    </div>
    <div class="navbar-nav flex-row order-md-last">
      <div class="nav-item dropdown">
        <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-label="Menu pengguna">
          <span class="avatar avatar-sm attendify-admin-avatar">{{ $initials }}</span>
          <div class="d-none d-md-block ps-2">
            <div class="fw-semibold">{{ $displayName }}</div>
            <div class="attendify-user-meta mt-1 small text-muted">
              <span>{{ $roleLabel }}</span>
              <span class="attendify-user-meta__handle">{{ '@' . ($user?->username ?? '') }}</span>
            </div>
          </div>
        </a>
        <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow attendify-admin-user-menu">
          @include('layouts.panel.theme-menu-item')
          <a href="/proseslogout" class="dropdown-item text-danger fw-semibold">Keluar</a>
        </div>
      </div>
    </div>
  </div>
</header>
