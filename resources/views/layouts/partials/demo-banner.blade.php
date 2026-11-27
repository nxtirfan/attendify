@if (config('app.demo_mode') && session('is_demo_session') && Auth::check())
    @php
        $demoRole = Auth::user()->role;
        $isPanel = ($variant ?? 'student') === 'panel';
    @endphp
    <div class="{{ $isPanel ? 'alert alert-dismissible attendify-admin-demo-alert mb-3' : 'attendify-alert attendify-alert--info' }}" role="status">
        <svg class="{{ $isPanel ? 'attendify-admin-demo-alert__icon' : '' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="9" />
            <path d="M12 16v-4" />
            <path d="M12 8h.01" />
        </svg>
        <div class="{{ $isPanel ? 'attendify-admin-demo-alert__body' : 'attendify-alert__body' }}">
            <strong class="attendify-demo-alert__title">Mode Demo Aktif</strong>
            <p class="attendify-demo-alert__desc">
                Anda sedang menggunakan akun demo {{ $demoRole }}. Perubahan data dapat direset otomatis setiap hari pukul 02.00 WIB. Data demo akan dikembalikan ke kondisi awal.
            </p>
        </div>
        @if ($isPanel)
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup pemberitahuan"></button>
        @else
            <button type="button" class="attendify-alert__close" aria-label="Tutup pemberitahuan" onclick="this.closest('.attendify-alert').remove()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 6L6 18M6 6l12 12" />
                </svg>
            </button>
        @endif
    </div>
@endif
