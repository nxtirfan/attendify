@extends('layouts.presensi')
@section('title', 'Attendify · Ambil Presensi')
@section('subpage_back', '/dashboard')
@section('subpage_title', $cek > 0 ? 'Presensi Pulang' : 'Presensi Masuk')

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
        crossorigin="" />
@endpush

@section('content')
    <div class="attendify-subpage attendify-page-stack">
        <!-- Kartu Kamera Selfie -->
        <section class="attendify-card" aria-labelledby="camera-heading">
            <div class="attendify-camera-meta">
                <div>
                    <span class="attendify-badge {{ $cek > 0 ? 'attendify-badge--izin' : 'attendify-badge--hadir' }}">
                        {{ $cek > 0 ? 'Mode Presensi Pulang' : 'Mode Presensi Masuk' }}
                    </span>
                    <h2 id="camera-heading" class="attendify-camera-date">
                        {{ \Carbon\Carbon::parse($hariini)->translatedFormat('l, d F Y') }}
                    </h2>
                </div>
                <div id="gps-distance-badge" class="gps-status" data-state="locating" role="status" aria-live="polite">
                    <span class="gps-status__icon" aria-hidden="true">…</span>
                    <span class="gps-status__text">Mendeteksi lokasi GPS…</span>
                </div>
            </div>

            <input type="hidden" id="lokasi" value="">

            <div class="attendify-camera-stage">
                <video id="camera-preview" class="attendify-camera-video is-mirrored" autoplay playsinline muted></video>
                <img id="camera-snapshot" class="attendify-camera-snapshot" alt="Hasil foto selfie presensi" hidden>
                <canvas id="camera-canvas" hidden></canvas>

                <div id="camera-error" class="attendify-camera-error" role="alert" hidden>
                    <p id="camera-error-msg">Kamera tidak dapat diakses. Izinkan akses kamera pada browser lalu coba muat ulang.</p>
                    <button type="button" id="btn-retry-camera" class="attendify-btn attendify-btn--secondary">Aktifkan Ulang Kamera</button>
                </div>
            </div>

            <div class="attendify-camera-actions">
                <button type="button" id="btn-capture" class="attendify-btn attendify-btn--primary attendify-btn--block">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 7h2l1.5-2h7L17 7h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2z" />
                        <circle cx="12" cy="13" r="3.5" />
                    </svg>
                    Ambil Foto Selfie
                </button>

                <div id="captured-controls" class="attendify-camera-confirm-group" hidden>
                    <button type="button" id="btn-retake" class="attendify-btn attendify-btn--secondary">
                        Ambil Ulang
                    </button>
                    <button type="button" id="takeabsen" class="attendify-btn attendify-btn--primary">
                        {{ $cek > 0 ? 'Kirim Presensi Pulang' : 'Kirim Presensi Masuk' }}
                    </button>
                </div>
            </div>
        </section>

        <!-- Kartu Peta Lokasi & Radius -->
        <section class="attendify-card" aria-labelledby="map-heading">
            <div class="attendify-map-header">
                <h2 id="map-heading" class="attendify-map-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 21s-6-5.33-6-10a6 6 0 1 1 12 0c0 4.67-6 10-6 10Z" />
                        <circle cx="12" cy="11" r="2.2" />
                    </svg>
                    Titik Koordinat &amp; Radius
                </h2>
                <span class="attendify-badge attendify-badge--izin">Maks. {{ $radius_m }}m</span>
            </div>
            <p id="gps-detail-text" class="attendify-gps-sub">Menunggu sinyal koordinat lokasi perangkat…</p>
            <div id="map" class="attendify-map-canvas"></div>
        </section>
    </div>

    <dialog id="dialog-presensi-status" class="attendify-dialog attendify-dialog--status" tabindex="-1" closedby="any" aria-labelledby="dialog-status-title">
        <form method="dialog" class="attendify-dialog__close-form">
            <button type="submit" value="close" class="attendify-dialog__close" aria-label="Tutup dialog">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 6L6 18" />
                    <path d="M6 6l12 12" />
                </svg>
            </button>
        </form>
        <div class="attendify-dialog__body">
            <div id="dialog-status-icon" class="attendify-dialog__status-icon" aria-hidden="true"></div>
            <h2 id="dialog-status-title" class="attendify-dialog__status-title">Status Presensi</h2>
            <p id="dialog-status-message" class="attendify-dialog__message"></p>
            <p id="dialog-status-hint" class="attendify-dialog__hint" hidden>Anda akan diarahkan ke beranda secara otomatis.</p>
            <div class="attendify-dialog__actions" id="dialog-status-actions"></div>
        </div>
    </dialog>

    <audio id="notifikasi_in" src="{{ asset('assets/sounds/success.mp3') }}" preload="auto"></audio>
    <audio id="notifikasi_out" src="{{ asset('assets/sounds/success.mp3') }}" preload="auto"></audio>
    <audio id="radius_sound" src="{{ asset('assets/sounds/error2.mp3') }}" preload="auto"></audio>
@endsection

@push('myscript')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
        crossorigin=""></script>
    <script>
        (() => {
            const sekolahLat = {{ $sekolah_lat }};
            const sekolahLng = {{ $sekolah_lng }};
            const radiusMax = {{ $radius_m }};
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || "{{ csrf_token() }}";

            const videoEl = document.getElementById('camera-preview');
            const canvasEl = document.getElementById('camera-canvas');
            const snapshotEl = document.getElementById('camera-snapshot');
            const cameraErrorEl = document.getElementById('camera-error');
            const cameraErrorMsgEl = document.getElementById('camera-error-msg');
            const btnRetryCamera = document.getElementById('btn-retry-camera');
            const btnCapture = document.getElementById('btn-capture');
            const capturedControls = document.getElementById('captured-controls');
            const btnRetake = document.getElementById('btn-retake');
            const btnSubmit = document.getElementById('takeabsen');
            const submitDefaultText = btnSubmit.textContent.trim();

            const lokasiInput = document.getElementById('lokasi');
            const distanceBadge = document.getElementById('gps-distance-badge');
            const gpsDetailText = document.getElementById('gps-detail-text');
            const statusDialog = document.getElementById('dialog-presensi-status');
            const statusIconEl = document.getElementById('dialog-status-icon');
            const statusTitleEl = document.getElementById('dialog-status-title');
            const statusMsgEl = document.getElementById('dialog-status-message');
            const statusHintEl = document.getElementById('dialog-status-hint');
            const statusActionsEl = document.getElementById('dialog-status-actions');

            const soundIn = document.getElementById('notifikasi_in');
            const soundOut = document.getElementById('notifikasi_out');
            const soundRadius = document.getElementById('radius_sound');

            let stream = null;
            let capturedImageData = '';
            let isSubmitting = false;
            let presensiCompleted = false;
            let redirectTimer = null;
            let map = null;
            let userMarker = null;

            function playAudio(audio) {
                try {
                    audio?.play()?.catch(() => {});
                } catch (_) {}
            }

            const statusSuccessIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5" /></svg>';
            const statusErrorIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 8v5" /><path d="M12 17h.01" /><circle cx="12" cy="12" r="9" /></svg>';

            function showStatusDialog(title, message, isSuccess) {
                if (redirectTimer) {
                    clearTimeout(redirectTimer);
                    redirectTimer = null;
                }

                statusDialog.classList.toggle('is-success', isSuccess);
                statusDialog.classList.toggle('is-error', !isSuccess);
                statusIconEl.innerHTML = isSuccess ? statusSuccessIcon : statusErrorIcon;
                statusTitleEl.textContent = title;
                statusMsgEl.textContent = message;
                statusHintEl.hidden = !isSuccess;

                statusActionsEl.replaceChildren();
                if (isSuccess) {
                    const link = document.createElement('a');
                    link.href = '/dashboard';
                    link.className = 'attendify-btn attendify-btn--primary attendify-btn--block';
                    link.textContent = 'Kembali ke Beranda';
                    statusActionsEl.append(link);
                } else {
                    const form = document.createElement('form');
                    form.method = 'dialog';
                    const btn = document.createElement('button');
                    btn.type = 'submit';
                    btn.value = 'close';
                    btn.className = 'attendify-btn attendify-btn--primary attendify-btn--block';
                    btn.textContent = 'Mengerti';
                    form.append(btn);
                    statusActionsEl.append(form);
                }
                if (!statusDialog.open) {
                    statusDialog.showModal();
                }
            }

            async function startCamera() {
                cameraErrorEl.hidden = true;
                videoEl.hidden = false;
                snapshotEl.hidden = true;
                btnCapture.hidden = false;
                capturedControls.hidden = true;
                capturedImageData = '';

                if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                    videoEl.hidden = true;
                    cameraErrorMsgEl.textContent = 'Peramban ini tidak mendukung akses kamera native (getUserMedia).';
                    cameraErrorEl.hidden = false;
                    btnCapture.disabled = true;
                    return;
                }

                try {
                    if (stream) {
                        stream.getTracks().forEach((t) => t.stop());
                    }
                    stream = await navigator.mediaDevices.getUserMedia({
                        video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } },
                        audio: false,
                    });
                    videoEl.srcObject = stream;
                    btnCapture.disabled = false;
                } catch (err) {
                    videoEl.hidden = true;
                    cameraErrorMsgEl.textContent = err.name === 'NotAllowedError'
                        ? 'Akses kamera ditolak. Izinkan kamera untuk Attendify agar dapat mengambil selfie presensi.'
                        : 'Kamera tidak tersedia (' + (err.message || err.name) + ').';
                    cameraErrorEl.hidden = false;
                    btnCapture.disabled = true;
                }
            }

            btnCapture.addEventListener('click', () => {
                if (!videoEl.videoWidth || !videoEl.videoHeight) {
                    showStatusDialog('Kamera Belum Siap', 'Tunggu hingga gambar kamera muncul sebelum mengambil foto.', false);
                    return;
                }
                const width = videoEl.videoWidth || 640;
                const height = videoEl.videoHeight || 480;
                canvasEl.width = width;
                canvasEl.height = height;
                const ctx = canvasEl.getContext('2d');
                // Simpan selfie mirror sesuai pratinjau layar
                ctx.save();
                ctx.translate(width, 0);
                ctx.scale(-1, 1);
                ctx.drawImage(videoEl, 0, 0, width, height);
                ctx.restore();

                capturedImageData = canvasEl.toDataURL('image/png');
                snapshotEl.src = capturedImageData;
                snapshotEl.hidden = false;
                videoEl.hidden = true;
                btnCapture.hidden = true;
                capturedControls.hidden = false;
            });

            btnRetake.addEventListener('click', () => {
                capturedImageData = '';
                snapshotEl.hidden = true;
                videoEl.hidden = false;
                btnCapture.hidden = false;
                capturedControls.hidden = true;
            });

            btnRetryCamera.addEventListener('click', startCamera);

            function haversineMeters(lat1, lng1, lat2, lng2) {
                const R = 6371000;
                const toRad = (deg) => (deg * Math.PI) / 180;
                const dLat = toRad(lat2 - lat1);
                const dLng = toRad(lng2 - lng1);
                const a = Math.sin(dLat / 2) ** 2
                    + Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.sin(dLng / 2) ** 2;
                return Math.round(R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)));
            }

            function initMap(lat, lng) {
                if (typeof L === 'undefined') return;
                if (!map) {
                    map = L.map('map').setView([lat, lng], 18);
                    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '&copy; OpenStreetMap'
                    }).addTo(map);
                    L.circle([sekolahLat, sekolahLng], {
                        color: '#2446c8',
                        fillColor: '#2446c8',
                        fillOpacity: 0.16,
                        radius: radiusMax
                    }).addTo(map);
                    userMarker = L.marker([lat, lng]).addTo(map).bindPopup('Lokasi Anda').openPopup();
                } else {
                    userMarker.setLatLng([lat, lng]);
                    map.panTo([lat, lng]);
                }
            }

            const distanceIcon = distanceBadge.querySelector('.gps-status__icon');
            const distanceText = distanceBadge.querySelector('.gps-status__text');

            function updateDistanceUi(state, iconChar, labelHtml, detailMsg) {
                distanceBadge.dataset.state = state;
                if (distanceIcon) distanceIcon.textContent = iconChar;
                if (distanceText) distanceText.innerHTML = labelHtml;
                gpsDetailText.textContent = detailMsg;
            }

            function onPosition(pos) {
                const lat = pos.coords.latitude;
                const lng = pos.coords.longitude;
                lokasiInput.value = lat + ',' + lng;
                const distance = haversineMeters(sekolahLat, sekolahLng, lat, lng);
                const inRange = distance <= radiusMax;

                updateDistanceUi(
                    inRange ? 'ready' : 'far',
                    inRange ? '✓' : '!',
                    'Jarak <strong class="tabular-nums">' + distance + ' m</strong> / maks ' + radiusMax + ' m' + (inRange ? ' · Siap' : ' · Terlalu jauh'),
                    inRange
                        ? 'Jarak Anda ' + distance + ' m dari titik sekolah (batas ' + radiusMax + ' m). Siap presensi.'
                        : 'Jarak Anda ' + distance + ' m dari titik sekolah (maksimal ' + radiusMax + ' m). Dekati area sekolah.'
                );

                initMap(lat, lng);
            }

            function onGeoError(err) {
                lokasiInput.value = '';
                updateDistanceUi(
                    'far',
                    '!',
                    'GPS tidak aktif',
                    err.code === err.PERMISSION_DENIED
                        ? 'Izin lokasi ditolak. Aktifkan izin lokasi di browser lalu muat ulang halaman.'
                        : 'Gagal membaca sinyal GPS. Pastikan GPS aktif dan coba lagi.'
                );
            }

            if ('geolocation' in navigator) {
                navigator.geolocation.getCurrentPosition(onPosition, onGeoError, { enableHighAccuracy: true, timeout: 10000 });
                navigator.geolocation.watchPosition(onPosition, onGeoError, { enableHighAccuracy: true, maximumAge: 5000 });
            } else {
                onGeoError({ code: 0 });
            }

            btnSubmit.addEventListener('click', async () => {
                if (isSubmitting || presensiCompleted) return;
                if (!lokasiInput.value) {
                    showStatusDialog('Lokasi Belum Siap', 'Aktifkan izin lokasi dan tunggu koordinat terdeteksi sebelum mengirim presensi.', false);
                    return;
                }
                if (!capturedImageData) {
                    showStatusDialog('Foto Belum Diambil', 'Silakan ambil foto selfie terlebih dahulu.', false);
                    return;
                }

                isSubmitting = true;
                btnSubmit.textContent = 'Mengirim presensi…';
                btnSubmit.setAttribute('aria-disabled', 'true');
                btnRetake.disabled = true;

                try {
                    const res = await fetch('/presensi/store', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: new URLSearchParams({
                            image: capturedImageData,
                            lokasi: lokasiInput.value,
                        }),
                    });

                    const rawText = (await res.text()).trim();
                    const [status, message, kind] = rawText.split('|');

                    if (status === 'success') {
                        presensiCompleted = true;
                        playAudio(kind === 'out' ? soundOut : soundIn);
                        showStatusDialog('Presensi Berhasil', message || 'Presensi berhasil dicatat.', true);
                        redirectTimer = setTimeout(() => { window.location.href = '/dashboard'; }, 1800);
                    } else {
                        if (kind === 'radius') playAudio(soundRadius);
                        showStatusDialog('Presensi Gagal', message || 'Presensi tidak dapat disimpan.', false);
                    }
                } catch (err) {
                    showStatusDialog('Koneksi Bermasalah', 'Gagal terhubung ke server. Periksa koneksi internet Anda lalu coba lagi.', false);
                } finally {
                    isSubmitting = false;
                    if (!presensiCompleted) {
                        btnSubmit.textContent = submitDefaultText;
                        btnSubmit.removeAttribute('aria-disabled');
                        btnRetake.disabled = false;
                    }
                }
            });

            window.addEventListener('pagehide', () => {
                if (stream) {
                    stream.getTracks().forEach((t) => t.stop());
                }
            });

            startCamera();
        })();
    </script>
@endpush
