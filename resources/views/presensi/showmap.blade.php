@php
  $coords = explode(',', (string) ($presensi->lokasi_in ?? ''));
  $lat = trim($coords[0] ?? '');
  $lng = trim($coords[1] ?? '');
@endphp

@if ($presensi && $lat !== '' && $lng !== '')
  <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
    <span class="fw-semibold">{{ $presensi->nama_lengkap }}</span>
    <span class="badge bg-primary-lt text-primary">{{ $lat }}, {{ $lng }}</span>
  </div>
  <div id="map"
    style="height: 400px; border-radius: 12px; border: 1px solid rgba(46, 58, 199, 0.16);"
    data-lat="{{ $lat }}"
    data-lng="{{ $lng }}"
    data-nama="{{ $presensi->nama_lengkap }}"
    data-sekolah-lat="{{ $sekolah_lat ?? $lat }}"
    data-sekolah-lng="{{ $sekolah_lng ?? $lng }}"
    data-radius="{{ $radius_m ?? 20 }}">
  </div>
@else
  <div class="alert alert-warning mb-0">Koordinat lokasi presensi tidak tersedia.</div>
@endif
