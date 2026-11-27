@php
  if (!function_exists('attendifySelisihJam')) {
      function attendifySelisihJam(string $jam_masuk, string $jam_keluar): string
      {
          [$h, $m, $s] = array_map('intval', explode(':', $jam_masuk));
          [$h2, $m2, $s2] = array_map('intval', explode(':', $jam_keluar));
          $dtAwal = mktime($h, $m, $s, 1, 1, 2000);
          $dtAkhir = mktime($h2, $m2, $s2, 1, 1, 2000);
          $totalMenit = max(0, (int) floor(($dtAkhir - $dtAwal) / 60));
          $jam = (int) floor($totalMenit / 60);
          $menit = $totalMenit % 60;
          return $jam > 0 ? "{$jam} jam {$menit} menit" : "{$menit} menit";
      }
  }
@endphp

@forelse ($presensi as $d)
  <tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $d->nis }}</td>
    <td>{{ $d->nama_lengkap }}</td>
    <td>{{ $d->nama_angkatan ?? '-' }}</td>
    <td>{{ $d->jam_in ?? '—' }}</td>
    <td>
      @if (!empty($d->foto_in))
        <img src="{{ Storage::url('public/uploads/absensi/' . $d->foto_in) }}" class="avatar" alt="Foto Masuk {{ $d->nama_lengkap }}">
      @else
        <span class="text-muted">—</span>
      @endif
    </td>
    <td>
      @if (!empty($d->jam_out))
        {{ $d->jam_out }}
      @elseif (in_array($d->status, ['hadir', 'terlambat']))
        <span class="badge attendify-badge-pending">Belum Pulang</span>
      @else
        <span class="text-muted">—</span>
      @endif
    </td>
    <td>
      @if (!empty($d->foto_out))
        <img src="{{ Storage::url('public/uploads/absensi/' . $d->foto_out) }}" class="avatar" alt="Foto Keluar {{ $d->nama_lengkap }}">
      @else
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
          stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
          class="icon text-muted" aria-hidden="true">
          <path stroke="none" d="M0 0h24v24H0z" fill="none" />
          <path d="M6.5 7h11" />
          <path d="M6 20v-2a6 6 0 1 1 12 0v2a1 1 0 0 1 -1 1h-10a1 1 0 0 1 -1 -1z" />
          <path d="M6 4v2a6 6 0 1 0 12 0v-2a1 1 0 0 0 -1 -1h-10a1 1 0 0 0 -1 1z" />
        </svg>
      @endif
    </td>
    <td>
      @if ($d->status == 'hadir')
        <span class="badge attendify-badge-hadir">Tepat Waktu</span>
      @elseif ($d->status == 'terlambat')
        @php
          $jamterlambat = !empty($d->jam_in) ? attendifySelisihJam(config('presensi.jam_masuk', '07:00:00'), $d->jam_in) : '';
        @endphp
        <span class="badge attendify-badge-terlambat">Terlambat {{ $jamterlambat }}</span>
      @elseif ($d->status == 'izin')
        <span class="badge attendify-badge-izin">Izin</span>
      @elseif ($d->status == 'sakit')
        <span class="badge attendify-badge-sakit">Sakit</span>
      @elseif ($d->status == 'alpha')
        <span class="badge attendify-badge-alpha">Alpha</span>
      @else
        <span class="badge bg-secondary">Tidak Diketahui</span>
      @endif
    </td>
    <td>
      @if (!empty($d->lokasi_in))
        <button type="button" class="btn btn-sm btn-primary tampilkanpeta" data-presensi-id="{{ $d->presensi_id }}"
          aria-label="Lihat lokasi {{ $d->nama_lengkap }}">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
            class="icon me-0" aria-hidden="true">
            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
            <path d="M12 18.5l-3 -1.5l-6 3v-13l6 -3l6 3l6 -3v7.5" />
            <path d="M9 4v13" />
            <path d="M15 7v5.5" />
            <path d="M21.121 20.121a3 3 0 1 0 -4.242 0c.418 .419 1.125 1.045 2.121 1.879c1.051 -.89 1.759 -1.516 2.121 -1.879z" />
            <path d="M19 18v.01" />
          </svg>
        </button>
      @else
        <span class="text-muted">—</span>
      @endif
    </td>
  </tr>
@empty
  <tr>
    <td colspan="10" class="attendify-empty-cell text-center text-muted py-4">
      Belum ada data presensi pada tanggal ini.
    </td>
  </tr>
@endforelse
