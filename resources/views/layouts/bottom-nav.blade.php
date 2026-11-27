<nav class="attendify-nav" aria-label="Navigasi utama">
    <a href="/dashboard" class="attendify-nav__item {{ request()->is('dashboard') ? 'is-active' : '' }}"
        @if(request()->is('dashboard')) aria-current="page" @endif>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M3 10.5L12 3l9 7.5" />
            <path d="M5 9.5V20a1 1 0 0 0 1 1h4v-6h4v6h4a1 1 0 0 0 1-1V9.5" />
        </svg>
        <span>Beranda</span>
    </a>

    <a href="/presensi/histori" class="attendify-nav__item {{ request()->is('presensi/histori') ? 'is-active' : '' }}"
        @if(request()->is('presensi/histori')) aria-current="page" @endif>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M14 3v4a1 1 0 0 0 1 1h4" />
            <path d="M17 21H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7l5 5v11a2 2 0 0 1-2 2z" />
            <path d="M9 13h6" />
            <path d="M9 17h4" />
        </svg>
        <span>Histori</span>
    </a>

    <a href="/presensi/create" class="attendify-nav__item attendify-nav__item--camera {{ request()->is('presensi/create') ? 'is-active' : '' }}"
        @if(request()->is('presensi/create')) aria-current="page" @endif>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M5 7h2l1.5-2h7L17 7h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2z" />
            <circle cx="12" cy="13" r="3.5" />
        </svg>
        <span>Presensi</span>
    </a>

    <a href="/presensi/izin" class="attendify-nav__item {{ request()->is('presensi/izin*') || request()->is('presensi/buatizin') ? 'is-active' : '' }}"
        @if(request()->is('presensi/izin*') || request()->is('presensi/buatizin')) aria-current="page" @endif>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="4" y="5" width="16" height="16" rx="2" />
            <path d="M16 3v4" />
            <path d="M8 3v4" />
            <path d="M4 11h16" />
            <path d="M9 15h6" />
        </svg>
        <span>Izin</span>
    </a>

    <a href="/editprofile" class="attendify-nav__item {{ request()->is('editprofile') ? 'is-active' : '' }}"
        @if(request()->is('editprofile')) aria-current="page" @endif>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="8" r="4" />
            <path d="M5 20a7 7 0 0 1 14 0" />
        </svg>
        <span>Profil</span>
    </a>
</nav>
