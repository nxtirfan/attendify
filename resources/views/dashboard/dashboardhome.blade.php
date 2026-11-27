@extends('layouts.presensi')
@section('title', 'Attendify · Beranda Siswa')

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
        crossorigin="" />
@endpush

@section('content')
    @php
        $siswa = Auth::user()->siswa;
        $fotoProfil = !empty($siswa->foto) ? Storage::url('public/uploads/siswa/' . $siswa->foto) : null;
        $sudahMasuk = $presensitoday !== null && !empty($presensitoday->jam_in);
        $sudahPulang = $presensitoday !== null && !empty($presensitoday->jam_out);
    @endphp

    <!-- Hero Siswa -->
    <section class="attendify-hero" aria-label="Profil ringkas siswa">
        <div class="attendify-hero__inner">
            @include('layouts.partials.avatar', [
                'src' => $fotoProfil,
                'name' => $siswa->nama_lengkap,
                'initials' => Auth::user()->initials(),
                'size' => 'lg',
                'variant' => 'hero',
            ])
            <div class="attendify-hero__meta">
                <h1 class="attendify-hero__name">{{ $siswa->nama_lengkap }}</h1>
                <div class="attendify-hero__tags">
                    <span class="attendify-chip">{{ $siswa->nis }}</span>
                    @if (!empty($siswa->kelas))
                        <span class="attendify-chip">Kelas {{ $siswa->kelas }}</span>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <div class="attendify-page-stack">
        @include('layouts.partials.demo-banner', ['variant' => 'student'])

        <!-- Kartu Tunggal Status Hari Ini -->
        <section class="attendify-card attendify-today-card" aria-labelledby="today-heading">
            <div class="attendify-today-card__head">
                <div>
                    <span class="attendify-eyebrow">Hari Ini</span>
                    <h2 id="today-heading" class="attendify-today-card__date">{{ \Carbon\Carbon::parse($hariini)->translatedFormat('l, d F Y') }}</h2>
                </div>
                @if ($sudahPulang)
                    <span class="attendify-badge attendify-badge--hadir">Lengkap</span>
                @elseif ($sudahMasuk)
                    <span class="attendify-badge attendify-badge--izin">Sudah Masuk</span>
                @else
                    <span class="attendify-badge attendify-badge--pending">Belum Absen</span>
                @endif
            </div>

            <div class="attendify-today-card__slots">
                <div class="attendify-today-slot {{ $sudahMasuk ? 'is-filled' : '' }}">
                    <div class="attendify-today-slot__media">
                        @if ($presensitoday && !empty($presensitoday->foto_in))
                            <img src="{{ Storage::url('public/uploads/absensi/' . $presensitoday->foto_in) }}" alt="Selfie masuk">
                        @else
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 7h2l1.5-2h7L17 7h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2z" />
                                <circle cx="12" cy="13" r="3.5" />
                            </svg>
                        @endif
                    </div>
                    <div>
                        <span class="attendify-today-slot__label">Masuk</span>
                        <strong class="attendify-today-slot__time tabular-nums">{{ $sudahMasuk ? $presensitoday->jam_in : '—' }}</strong>
                        @if ($sudahMasuk)
                            <span class="attendify-today-slot__status attendify-today-slot__status--{{ $presensitoday->status }}">
                                {{ $presensitoday->status === 'hadir' ? 'Tepat waktu' : ucfirst($presensitoday->status) }}
                            </span>
                        @endif
                    </div>
                </div>

                <div class="attendify-today-slot {{ $sudahPulang ? 'is-filled' : '' }}">
                    <div class="attendify-today-slot__media">
                        @if ($presensitoday && !empty($presensitoday->foto_out))
                            <img src="{{ Storage::url('public/uploads/absensi/' . $presensitoday->foto_out) }}" alt="Selfie pulang">
                        @else
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 7h2l1.5-2h7L17 7h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2z" />
                                <circle cx="12" cy="13" r="3.5" />
                            </svg>
                        @endif
                    </div>
                    <div>
                        <span class="attendify-today-slot__label">Pulang</span>
                        <strong class="attendify-today-slot__time tabular-nums">{{ $sudahPulang ? $presensitoday->jam_out : '—' }}</strong>
                        @if ($sudahMasuk && !$sudahPulang)
                            <span class="attendify-today-slot__status attendify-today-slot__status--muted">Belum pulang</span>
                        @endif
                    </div>
                </div>
            </div>

            @if (!$sudahMasuk)
                <a href="/presensi/create" class="attendify-cta-presensi">
                    <span class="attendify-cta-presensi__left">
                        <span class="attendify-cta-presensi__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 7h2l1.5-2h7L17 7h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2z" />
                                <circle cx="12" cy="13" r="3.5" />
                            </svg>
                        </span>
                        <span>
                            <strong class="attendify-cta-presensi__title">Ambil Presensi Masuk</strong>
                            <span class="attendify-cta-presensi__sub">Verifikasi GPS &amp; selfie di area sekolah</span>
                        </span>
                    </span>
                    <svg class="attendify-cta-presensi__arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 6l6 6-6 6" />
                    </svg>
                </a>
            @elseif (!$sudahPulang)
                <a href="/presensi/create" class="attendify-cta-presensi attendify-cta-presensi--out">
                    <span class="attendify-cta-presensi__left">
                        <span class="attendify-cta-presensi__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                <path d="M16 17l5-5-5-5" />
                                <path d="M21 12H9" />
                            </svg>
                        </span>
                        <span>
                            <strong class="attendify-cta-presensi__title">Ambil Presensi Pulang</strong>
                            <span class="attendify-cta-presensi__sub">Masuk tercatat {{ $presensitoday->jam_in }}</span>
                        </span>
                    </span>
                    <svg class="attendify-cta-presensi__arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 6l6 6-6 6" />
                    </svg>
                </a>
            @endif
        </section>

        <!-- Rekap Bulanan -->
        <section class="attendify-rekap-section" aria-labelledby="rekap-heading">
            <h2 id="rekap-heading" class="attendify-section-heading">
                Rekap Bulan {{ $namabulan[$bulanini] }} {{ $tahunini }}
            </h2>
            <div class="attendify-stat-grid">
                <article class="attendify-stat-card">
                    <span class="attendify-stat-badge attendify-stat-badge--hadir" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12l5 5L20 7" />
                        </svg>
                    </span>
                    <div>
                        <h3 class="attendify-stat-card__label">Hadir</h3>
                        <p class="attendify-stat-card__value">{{ $rekappresensi->jmlhadir ?? 0 }} hari</p>
                    </div>
                </article>

                <article class="attendify-stat-card">
                    <span class="attendify-stat-badge attendify-stat-badge--izin" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="4" y="4" width="16" height="16" rx="2" />
                            <path d="M8 9h8" />
                            <path d="M8 13h6" />
                        </svg>
                    </span>
                    <div>
                        <h3 class="attendify-stat-card__label">Izin</h3>
                        <p class="attendify-stat-card__value">{{ $rekapizin->jmlizin ?? 0 }} hari</p>
                    </div>
                </article>

                <article class="attendify-stat-card">
                    <span class="attendify-stat-badge attendify-stat-badge--sakit" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="6" width="18" height="14" rx="2" />
                            <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                            <path d="M12 10v6" />
                            <path d="M9 13h6" />
                        </svg>
                    </span>
                    <div>
                        <h3 class="attendify-stat-card__label">Sakit</h3>
                        <p class="attendify-stat-card__value">{{ $rekapizin->jmlsakit ?? 0 }} hari</p>
                    </div>
                </article>

                <article class="attendify-stat-card">
                    <span class="attendify-stat-badge attendify-stat-badge--terlambat" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="13" r="8" />
                            <path d="M12 9v4l2 2" />
                            <path d="M5 3L2 6" />
                            <path d="M22 6l-3-3" />
                        </svg>
                    </span>
                    <div>
                        <h3 class="attendify-stat-card__label">Terlambat</h3>
                        <p class="attendify-stat-card__value">{{ $rekappresensi->jmlterlambat ?? 0 }} hari</p>
                    </div>
                </article>
            </div>
        </section>

        <!-- Riwayat & Leaderboard -->
        <section class="attendify-tabs-section" aria-label="Riwayat dan peringkat kehadiran">
            <div class="attendify-tablist" role="tablist" aria-label="Pilih tampilan">
                <button type="button" role="tab" id="tab-riwayat" aria-controls="panel-riwayat" aria-selected="true" class="attendify-tab is-active">
                    30 Hari Terakhir
                </button>
                <button type="button" role="tab" id="tab-leaderboard" aria-controls="panel-leaderboard" aria-selected="false" tabindex="-1" class="attendify-tab">
                    Leaderboard
                </button>
            </div>

            <div id="panel-riwayat" role="tabpanel" aria-labelledby="tab-riwayat" class="attendify-tabpanel">
                @if ($historibulanini->isEmpty())
                    <div class="attendify-empty-state">
                        <p class="attendify-empty-state__title">Belum ada riwayat di bulan ini</p>
                        <p class="attendify-empty-state__desc">Catatan presensi Anda selama bulan {{ $namabulan[$bulanini] }} {{ $tahunini }} akan tampil di sini.</p>
                    </div>
                @else
                    <ul class="attendify-list" id="riwayat-list">
                        @foreach ($historibulanini as $d)
                            @php
                                $tglFormatted = \Carbon\Carbon::parse($d->tgl_presensi)->translatedFormat('l, d F Y');
                                $fotoInUrl = !empty($d->foto_in) ? Storage::url('public/uploads/absensi/' . $d->foto_in) : '';
                                $fotoOutUrl = !empty($d->foto_out) ? Storage::url('public/uploads/absensi/' . $d->foto_out) : '';
                            @endphp
                            <li>
                                <button
                                    type="button"
                                    class="attendify-list-btn attendify-history-trigger"
                                    data-tanggal="{{ $tglFormatted }}"
                                    data-status="{{ ucfirst($d->status) }}"
                                    data-status-raw="{{ $d->status }}"
                                    data-jam-in="{{ $d->jam_in ?? '' }}"
                                    data-jam-out="{{ $d->jam_out ?? '' }}"
                                    data-foto-in="{{ $fotoInUrl }}"
                                    data-foto-out="{{ $fotoOutUrl }}"
                                    data-lokasi-in="{{ $d->lokasi_in ?? '' }}"
                                    data-lokasi-out="{{ $d->lokasi_out ?? '' }}">
                                    <span class="attendify-list-thumb">
                                        @if ($fotoInUrl)
                                            <img src="{{ $fotoInUrl }}" alt="" loading="lazy">
                                        @else
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <rect x="4" y="5" width="16" height="16" rx="2" />
                                                <path d="M4 10h16" />
                                            </svg>
                                        @endif
                                    </span>
                                    <span class="attendify-list-body">
                                        <strong class="attendify-list-title">{{ $tglFormatted }}</strong>
                                        <span class="attendify-badge-row">
                                            @if ($d->jam_in != null)
                                                <span class="attendify-badge attendify-badge--hadir">Masuk {{ $d->jam_in }}</span>
                                                <span class="attendify-badge {{ $d->jam_out != null ? 'attendify-badge--izin' : 'attendify-badge--alpha' }}">
                                                    {{ $d->jam_out != null ? 'Pulang ' . $d->jam_out : 'Belum Pulang' }}
                                                </span>
                                            @endif
                                            <span class="attendify-badge attendify-badge--{{ $d->status }}">{{ ucfirst($d->status) }}</span>
                                        </span>
                                    </span>
                                    <svg class="attendify-list-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M9 6l6 6-6 6" />
                                    </svg>
                                </button>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div id="panel-leaderboard" role="tabpanel" aria-labelledby="tab-leaderboard" class="attendify-tabpanel" hidden>
                @if ($leaderboard->isEmpty())
                    <div class="attendify-empty-state">
                        <p class="attendify-empty-state__title">Leaderboard belum tersedia</p>
                        <p class="attendify-empty-state__desc">Daftar siswa yang hadir paling awal hari ini akan muncul di sini.</p>
                    </div>
                @else
                    <ul class="attendify-list">
                        @foreach ($leaderboard as $d)
                            @php
                                $fotoSiswaUrl = !empty($d->foto) ? Storage::url('public/uploads/siswa/' . $d->foto) : null;
                            @endphp
                            <li class="attendify-leaderboard-item">
                                @include('layouts.partials.avatar', [
                                    'src' => $fotoSiswaUrl,
                                    'name' => $d->nama_lengkap,
                                    'size' => 'sm',
                                    'lazy' => true,
                                ])
                                <span class="attendify-list-body">
                                    <strong class="attendify-list-title">{{ $d->nama_lengkap }}</strong>
                                    <span class="attendify-list-sub">
                                        @if ($d->jam_in)
                                            Masuk {{ $d->jam_in }} &bull; Kelas {{ $d->kelas }}
                                        @else
                                            {{ $d->status ? ucfirst($d->status) : 'Belum absen' }} &bull; Kelas {{ $d->kelas }}
                                        @endif
                                    </span>
                                </span>
                                <span class="attendify-rank-pill {{ $loop->iteration == 1 ? 'is-top' : '' }}">
                                    #{{ $loop->iteration }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </section>
    </div>

    <!-- Modal Native Detail Presensi -->
    <dialog id="dialog-detail-presensi" class="attendify-dialog" closedby="any" aria-labelledby="dialog-detail-title">
        <div class="attendify-dialog__head">
            <h1 id="dialog-detail-title" class="attendify-dialog__title">Detail Presensi</h1>
            <form method="dialog">
                <button type="submit" value="close" class="attendify-dialog__close" autofocus aria-label="Tutup dialog">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6L6 18" />
                        <path d="M6 6l12 12" />
                    </svg>
                </button>
            </form>
        </div>

        <div class="attendify-dialog__body">
            <div class="attendify-dialog__meta" id="detail-meta"></div>
            <div class="attendify-dialog__photos" id="detail-photos"></div>
            <div class="attendify-dialog__map-wrap" id="detail-map-wrap" hidden>
                <div class="attendify-dialog__map-label" id="detail-coords"></div>
                <div id="detail-map" class="attendify-dialog__map"></div>
            </div>
        </div>
    </dialog>
@endsection

@push('myscript')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
        crossorigin=""></script>
    <script>
        (() => {
            // 1. Accessible Tabs
            const tabs = Array.from(document.querySelectorAll('[role="tab"]'));
            const activateTab = (tab) => {
                for (const t of tabs) {
                    const selected = t === tab;
                    t.setAttribute('aria-selected', String(selected));
                    t.setAttribute('tabindex', selected ? '0' : '-1');
                    t.classList.toggle('is-active', selected);
                    const panel = document.getElementById(t.getAttribute('aria-controls'));
                    if (panel) panel.hidden = !selected;
                }
            };

            tabs.forEach((tab, idx) => {
                tab.addEventListener('click', () => activateTab(tab));
                tab.addEventListener('keydown', (e) => {
                    if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {
                        const dir = e.key === 'ArrowRight' ? 1 : -1;
                        const next = tabs[(idx + dir + tabs.length) % tabs.length];
                        next.focus();
                        activateTab(next);
                    }
                });
            });

            // 2. Native <dialog> Detail Riwayat + Peta
            const dialog = document.getElementById('dialog-detail-presensi');
            const titleEl = document.getElementById('dialog-detail-title');
            const metaEl = document.getElementById('detail-meta');
            const photosEl = document.getElementById('detail-photos');
            const mapWrapEl = document.getElementById('detail-map-wrap');
            const coordsEl = document.getElementById('detail-coords');
            const mapContainer = document.getElementById('detail-map');
            const sekolahLat = {{ $sekolah_lat }};
            const sekolahLng = {{ $sekolah_lng }};
            const radiusM = {{ $radius_m }};
            let detailMap = null;

            const buildBadge = (text, modifier) => {
                const span = document.createElement('span');
                span.className = 'attendify-badge ' + modifier;
                span.textContent = text;
                return span;
            };

            const buildPhotoCard = (label, src, time) => {
                const card = document.createElement('figure');
                card.className = 'attendify-dialog__photo-card';
                const cap = document.createElement('figcaption');
                cap.textContent = label + (time ? ' • ' + time : '');
                const img = document.createElement('img');
                img.src = src;
                img.alt = 'Foto presensi ' + label.toLowerCase();
                card.append(img, cap);
                return card;
            };

            document.getElementById('riwayat-list')?.addEventListener('click', (event) => {
                const trigger = event.target.closest('.attendify-history-trigger');
                if (!trigger || !dialog) return;

                titleEl.textContent = trigger.dataset.tanggal || 'Detail Presensi';
                metaEl.replaceChildren();
                metaEl.append(buildBadge(trigger.dataset.status || '-', 'attendify-badge--' + (trigger.dataset.statusRaw || 'hadir')));
                if (trigger.dataset.jamIn) {
                    metaEl.append(buildBadge('Masuk ' + trigger.dataset.jamIn, 'attendify-badge--hadir'));
                    metaEl.append(buildBadge(trigger.dataset.jamOut ? 'Pulang ' + trigger.dataset.jamOut : 'Belum Pulang', trigger.dataset.jamOut ? 'attendify-badge--izin' : 'attendify-badge--alpha'));
                }

                photosEl.replaceChildren();
                if (trigger.dataset.fotoIn) {
                    photosEl.append(buildPhotoCard('Masuk', trigger.dataset.fotoIn, trigger.dataset.jamIn));
                }
                if (trigger.dataset.fotoOut) {
                    photosEl.append(buildPhotoCard('Pulang', trigger.dataset.fotoOut, trigger.dataset.jamOut));
                }
                photosEl.hidden = photosEl.childElementCount === 0;

                const lokasiIn = (trigger.dataset.lokasiIn || '').split(',').map((v) => parseFloat(v.trim()));
                const hasCoords = lokasiIn.length === 2 && !Number.isNaN(lokasiIn[0]) && !Number.isNaN(lokasiIn[1]);
                mapWrapEl.hidden = !hasCoords;

                if (detailMap) {
                    detailMap.remove();
                    detailMap = null;
                }

                dialog.showModal();

                if (hasCoords && typeof L !== 'undefined') {
                    coordsEl.textContent = 'Koordinat Masuk: ' + lokasiIn[0].toFixed(6) + ', ' + lokasiIn[1].toFixed(6);
                    requestAnimationFrame(() => {
                        detailMap = L.map(mapContainer).setView([lokasiIn[0], lokasiIn[1]], 17);
                        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            maxZoom: 19,
                            attribution: '&copy; OpenStreetMap'
                        }).addTo(detailMap);
                        L.marker([lokasiIn[0], lokasiIn[1]]).addTo(detailMap).bindPopup('Titik Presensi Masuk');
                        L.circle([sekolahLat, sekolahLng], {
                            color: '#2446c8',
                            fillColor: '#2446c8',
                            fillOpacity: 0.16,
                            radius: radiusM
                        }).addTo(detailMap);
                        detailMap.invalidateSize();
                    });
                }
            });

            dialog?.addEventListener('close', () => {
                dialog.returnValue = '';
                if (detailMap) {
                    detailMap.remove();
                    detailMap = null;
                }
            });
        })();
    </script>
@endpush
