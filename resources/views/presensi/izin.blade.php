@extends('layouts.presensi')
@section('title', 'Attendify · Data Izin / Sakit')
@section('subpage_back', '/dashboard')
@section('subpage_title', 'Data Izin / Sakit')

@section('content')
    <div class="attendify-subpage attendify-page-stack">
        @if (Session::get('success'))
            <div class="attendify-alert attendify-alert--success" role="status">
                <div>{{ Session::get('success') }}</div>
            </div>
        @endif
        @if (Session::get('error'))
            <div class="attendify-alert attendify-alert--error" role="alert">
                <div>{{ Session::get('error') }}</div>
            </div>
        @endif

        <div class="attendify-section-top">
            <p class="attendify-muted-note">Riwayat pengajuan izin &amp; sakit Anda</p>
            <a href="/presensi/buatizin" class="attendify-btn attendify-btn--primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14" />
                    <path d="M5 12h14" />
                </svg>
                Ajukan Izin
            </a>
        </div>

        @if ($dataizin->isEmpty())
            <div class="attendify-empty-state">
                <p class="attendify-empty-state__title">Belum ada pengajuan izin / sakit</p>
                <p class="attendify-empty-state__desc">Ketuk tombol <strong>Ajukan Izin</strong> di atas untuk mengajukan izin atau keterangan sakit.</p>
            </div>
        @else
            <ul class="attendify-list">
                @foreach ($dataizin as $d)
                    <li class="attendify-izin-card">
                        <span class="attendify-stat-badge {{ $d->status == 'izin' ? 'attendify-stat-badge--izin' : 'attendify-stat-badge--sakit' }}" aria-hidden="true">
                            @if ($d->status == 'izin')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="4" y="5" width="16" height="16" rx="2" />
                                    <path d="M16 3v4M8 3v4M4 11h16" />
                                </svg>
                            @else
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="6" width="18" height="14" rx="2" />
                                    <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M12 10v6M9 13h6" />
                                </svg>
                            @endif
                        </span>
                        <div class="attendify-list-body">
                            <div class="attendify-izin-card__top">
                                <strong class="attendify-list-title">{{ \Carbon\Carbon::parse($d->tgl_izin)->translatedFormat('l, d F Y') }}</strong>
                                <span class="attendify-badge {{ $d->status == 'izin' ? 'attendify-badge--izin' : 'attendify-badge--sakit' }}">
                                    {{ ucfirst($d->status) }}
                                </span>
                            </div>
                            <p class="attendify-list-sub">{{ $d->keterangan }}</p>
                        </div>
                        <div>
                            @if ($d->status_approved == 'pending')
                                <span class="attendify-badge attendify-badge--pending">Menunggu</span>
                            @elseif ($d->status_approved == 'disetujui')
                                <span class="attendify-badge attendify-badge--hadir">Disetujui</span>
                            @else
                                <span class="attendify-badge attendify-badge--alpha">Ditolak</span>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection
