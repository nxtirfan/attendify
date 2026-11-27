@if ($histori->isEmpty())
    <div class="attendify-empty-state">
        <p class="attendify-empty-state__title">Belum ada data presensi</p>
        <p class="attendify-empty-state__desc">Tidak ditemukan catatan kehadiran pada bulan dan tahun yang dipilih.</p>
    </div>
@else
    <ul class="attendify-list">
        @foreach ($histori as $d)
            @php
                $fotoInUrl = !empty($d->foto_in) ? Storage::url('public/uploads/absensi/' . $d->foto_in) : null;
            @endphp
            <li class="attendify-history-card">
                <span class="attendify-list-thumb">
                    @if ($fotoInUrl)
                        <img src="{{ $fotoInUrl }}" alt="Selfie masuk" loading="lazy">
                    @else
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="4" y="5" width="16" height="16" rx="2" />
                            <path d="M4 10h16" />
                        </svg>
                    @endif
                </span>
                <div class="attendify-list-body">
                    <strong class="attendify-list-title">{{ \Carbon\Carbon::parse($d->tgl_presensi)->translatedFormat('l, d F Y') }}</strong>
                    <div class="attendify-badge-row">
                        @if ($d->jam_in != null)
                            <span class="attendify-badge attendify-badge--hadir">Masuk {{ $d->jam_in }}</span>
                            <span class="attendify-badge {{ $d->jam_out != null ? 'attendify-badge--izin' : 'attendify-badge--alpha' }}">
                                {{ $d->jam_out != null ? 'Pulang ' . $d->jam_out : 'Belum Pulang' }}
                            </span>
                        @endif
                        <span class="attendify-badge attendify-badge--{{ $d->status }}">{{ ucfirst($d->status) }}</span>
                    </div>
                </div>
            </li>
        @endforeach
    </ul>
@endif
