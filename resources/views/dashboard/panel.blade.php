@extends('layouts.panel.tabler')
@section('content')
  <div class="page-header d-print-none" aria-label="Header halaman">
    <div class="container-xl">
      <div class="row g-2 align-items-center">
        <div class="col">
          <h1 class="page-title">Dashboard {{ $isGuru ? 'Guru' : 'Admin' }}</h1>
          <p class="text-muted small mb-0 mt-1 d-lg-none">{{ \Carbon\Carbon::parse($hariini)->translatedFormat('l, d F Y') }}</p>
        </div>
        <div class="col-auto ms-auto d-print-none">
          <div class="btn-list">
            <a href="{{ $panel['monitoringUrl'] }}" class="btn btn-primary">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="icon" aria-hidden="true">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M3 4m0 1a1 1 0 0 1 1 -1h16a1 1 0 0 1 1 1v10a1 1 0 0 1 -1 1h-16a1 1 0 0 1 -1 -1z" />
                <path d="M7 20h10" />
                <path d="M9 16v4" />
                <path d="M15 16v4" />
                <path d="M7 10h2l2 3l2 -6l1 3h3" />
              </svg>
              Monitoring Hari Ini
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="page-body">
    <div class="container-xl">
      @include('layouts.partials.demo-banner', ['variant' => 'panel'])
      @if (Session::get('success'))
        <div class="alert alert-success alert-dismissible mb-3" role="alert">
          <div>{{ Session::get('success') }}</div>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
      @endif
      @if (Session::get('error'))
        <div class="alert alert-danger alert-dismissible mb-3" role="alert">
          <div>{{ Session::get('error') }}</div>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
      @endif

      @php
        $jumlahHadir = (int) ($rekappresensi->jmlhadir ?? 0);
        $jumlahTerlambat = (int) ($rekappresensi->jmlterlambat ?? 0);
        $jumlahIzin = (int) ($rekapizin->jmlizin ?? 0);
        $jumlahSakit = (int) ($rekapizin->jmlsakit ?? 0);
        $jumlahIzinSakit = $jumlahIzin + $jumlahSakit;
        $jumlahBelumAbsen = $belumAbsen->count();
        $totalTren = collect($trenMingguan)->sum(fn ($d) => $d['tepat_waktu'] + $d['terlambat'] + $d['izinsakit']);
        $middleCardClass = ($totalTren > 0 || $izinPending->isNotEmpty()) ? 'card h-100' : 'card';
      @endphp

      <!-- KPI Cards -->
      <div class="row row-cards g-3 mb-3">
        <div class="col-6 col-lg-3">
          <div class="card card-sm h-100 attendify-stat-card-admin">
            <div class="card-body">
              <div class="row align-items-center">
                <div class="col-auto">
                  <span class="avatar attendify-avatar--hadir">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                      fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                      stroke-linejoin="round" class="icon" aria-hidden="true">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                      <path d="M5 12l5 5l10 -10" />
                    </svg>
                  </span>
                </div>
                <div class="col">
                  <div class="attendify-stat-value font-weight-medium fs-2">{{ $jumlahHadir }} <span class="text-muted fs-4 fw-normal">/ {{ $totalSiswa }}</span></div>
                  <div class="text-secondary">Siswa Hadir</div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-6 col-lg-3">
          <div class="card card-sm h-100 attendify-stat-card-admin {{ $jumlahBelumAbsen > 0 ? 'attendify-stat-card-admin--alert' : '' }}">
            <div class="card-body">
              <div class="row align-items-center">
                <div class="col-auto">
                  <span class="avatar {{ $jumlahBelumAbsen > 0 ? 'attendify-avatar--belum-absen' : 'attendify-avatar--muted' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                      fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                      stroke-linejoin="round" class="icon" aria-hidden="true">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                      <path d="M12 9v4" />
                      <path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z" />
                      <path d="M12 16h.01" />
                    </svg>
                  </span>
                </div>
                <div class="col">
                  <div class="attendify-stat-value font-weight-medium fs-2">{{ $jumlahBelumAbsen }}</div>
                  <div class="text-secondary">Belum Absen</div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-6 col-lg-3">
          <div class="card card-sm h-100 attendify-stat-card-admin">
            <div class="card-body">
              <div class="row align-items-center">
                <div class="col-auto">
                  <span class="avatar {{ $jumlahTerlambat > 0 ? 'attendify-avatar--terlambat' : 'attendify-avatar--muted' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                      fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                      stroke-linejoin="round" class="icon" aria-hidden="true">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                      <path d="M12 13m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" />
                      <path d="M12 10l0 3l2 0" />
                      <path d="M7 4l-2.75 2" />
                      <path d="M17 4l2.75 2" />
                    </svg>
                  </span>
                </div>
                <div class="col">
                  <div class="attendify-stat-value font-weight-medium fs-2">{{ $jumlahTerlambat }}</div>
                  <div class="text-secondary">Terlambat</div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-6 col-lg-3">
          <div class="card card-sm h-100 attendify-stat-card-admin">
            <div class="card-body">
              <div class="row align-items-center">
                <div class="col-auto">
                  <span class="avatar {{ $jumlahIzinSakit > 0 ? 'attendify-avatar--izin' : 'attendify-avatar--muted' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                      fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                      stroke-linejoin="round" class="icon" aria-hidden="true">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                      <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                      <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                      <path d="M9 9l1 0" />
                      <path d="M9 13l6 0" />
                      <path d="M9 17l6 0" />
                    </svg>
                  </span>
                </div>
                <div class="col">
                  <div class="attendify-stat-value font-weight-medium fs-2">{{ $jumlahIzinSakit }}</div>
                  <div class="text-secondary"><span class="text-nowrap">Izin {{ $jumlahIzin }}</span> / <span class="text-nowrap">Sakit {{ $jumlahSakit }}</span></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Tren Mingguan + Antrean Izin Pending -->
      <div class="row row-cards g-3 mb-3">
        <div class="col-12 col-lg-7">
          <div class="{{ $middleCardClass }}">
            <div class="card-header">
              <div>
                <h3 class="card-title">Tren Kehadiran 7 Hari Terakhir</h3>
                <p class="card-subtitle text-muted mb-0">Perbandingan tepat waktu, terlambat, dan izin/sakit disetujui</p>
              </div>
              @if ($totalTren > 0)
                <div class="card-actions d-flex gap-3 small flex-wrap">
                  <span class="d-inline-flex align-items-center gap-1"><span class="attendify-legend-dot attendify-legend-dot--hadir"></span>Tepat Waktu</span>
                  <span class="d-inline-flex align-items-center gap-1"><span class="attendify-legend-dot attendify-legend-dot--terlambat"></span>Terlambat</span>
                  <span class="d-inline-flex align-items-center gap-1"><span class="attendify-legend-dot attendify-legend-dot--izin"></span>Izin/Sakit</span>
                </div>
              @endif
            </div>
            <div class="card-body">
              @if ($totalTren === 0)
                <div class="attendify-empty-state attendify-empty-state--compact">
                  <span class="attendify-empty-state__icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                      fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"
                      stroke-linejoin="round" class="icon">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                      <path d="M3 3v18h18" />
                      <path d="M7 15v-3" />
                      <path d="M11 15v-6" />
                      <path d="M15 15v-4" />
                      <path d="M19 15v-8" />
                    </svg>
                  </span>
                  <div class="attendify-empty-state__title">Belum ada data kehadiran 7 hari terakhir</div>
                  <p class="attendify-empty-state__desc">Grafik akan tampil otomatis setelah presensi siswa atau izin disetujui tercatat.</p>
                </div>
              @else
                @php
                  $maxTotal = max(1, $totalSiswa, collect($trenMingguan)->max(fn ($d) => $d['hadir'] + $d['izinsakit']));
                @endphp
                <div class="attendify-weekly-chart" role="img" aria-label="Grafik batang kehadiran siswa 7 hari terakhir">
                  @foreach ($trenMingguan as $day)
                    @php
                      $dayTotal = $day['tepat_waktu'] + $day['terlambat'] + $day['izinsakit'];
                      $pctTepat = round(($day['tepat_waktu'] / $maxTotal) * 100, 1);
                      $pctTerlambat = round(($day['terlambat'] / $maxTotal) * 100, 1);
                      $pctIzin = round(($day['izinsakit'] / $maxTotal) * 100, 1);
                    @endphp
                    <div class="attendify-weekly-chart__col" title="{{ $day['hari'] }} ({{ $day['tgl_singkat'] }}): {{ $day['tepat_waktu'] }} tepat waktu, {{ $day['terlambat'] }} terlambat, {{ $day['izinsakit'] }} izin/sakit">
                      <span class="attendify-weekly-chart__count">{{ $dayTotal }}</span>
                      <div class="attendify-weekly-chart__track">
                        @if ($pctIzin > 0)
                          <div class="attendify-weekly-chart__seg attendify-weekly-chart__seg--izin" style="height: {{ $pctIzin }}%"></div>
                        @endif
                        @if ($pctTerlambat > 0)
                          <div class="attendify-weekly-chart__seg attendify-weekly-chart__seg--terlambat" style="height: {{ $pctTerlambat }}%"></div>
                        @endif
                        @if ($pctTepat > 0)
                          <div class="attendify-weekly-chart__seg attendify-weekly-chart__seg--hadir" style="height: {{ $pctTepat }}%"></div>
                        @endif
                      </div>
                      <span class="attendify-weekly-chart__day">{{ $day['hari'] }}</span>
                      <span class="attendify-weekly-chart__date">{{ $day['tgl_singkat'] }}</span>
                    </div>
                  @endforeach
                </div>
              @endif
            </div>
          </div>
        </div>

        <div class="col-12 col-lg-5">
          <div class="{{ $middleCardClass }}">
            <div class="card-header">
              <div>
                <h3 class="card-title d-flex align-items-center gap-2">
                  Antrean Izin Pending
                  <span class="badge {{ $totalIzinPending > 0 ? 'attendify-badge-pending' : 'attendify-badge-neutral' }}">{{ $totalIzinPending }}</span>
                </h3>
                <p class="card-subtitle text-muted mb-0">Persetujuan cepat 1-klik</p>
              </div>
              @if ($totalIzinPending > 0)
                <div class="card-actions">
                  <a href="{{ $panel['izinSakitUrl'] }}?status_approved=pending" class="btn btn-sm btn-outline-primary">Semua</a>
                </div>
              @endif
            </div>
            <div class="list-group list-group-flush">
              @forelse ($izinPending as $izin)
                <div class="list-group-item">
                  <div class="d-flex justify-content-between align-items-start gap-2">
                    <div class="min-w-0">
                      <div class="fw-semibold text-truncate">{{ $izin->nama_lengkap }}</div>
                      <div class="attendify-inline-meta small text-muted">
                        <span>{{ $izin->nis }}</span>
                        <span>Kelas {{ $izin->kelas }}</span>
                        <span>{{ date('d M Y', strtotime($izin->tgl_izin)) }}</span>
                      </div>
                      <div class="mt-1 small">
                        <span class="badge {{ $izin->status === 'sakit' ? 'attendify-badge-sakit' : 'attendify-badge-izin' }} me-1">
                          {{ ucfirst($izin->status) }}
                        </span>
                        <span class="text-secondary">{{ \Illuminate\Support\Str::limit($izin->keterangan, 60) }}</span>
                      </div>
                    </div>
                    <div class="d-flex gap-1 flex-shrink-0">
                      <form action="{{ $panel['approveIzinUrl'] }}" method="POST">
                        @csrf
                        <input type="hidden" name="id_izinsakit_form" value="{{ $izin->izin_id }}">
                        <input type="hidden" name="status_approved" value="disetujui">
                        <button type="submit" class="btn btn-sm attendify-btn-approve" title="Setujui pengajuan {{ $izin->nama_lengkap }}">Setujui</button>
                      </form>
                      <form action="{{ $panel['approveIzinUrl'] }}" method="POST">
                        @csrf
                        <input type="hidden" name="id_izinsakit_form" value="{{ $izin->izin_id }}">
                        <input type="hidden" name="status_approved" value="ditolak">
                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Tolak pengajuan {{ $izin->nama_lengkap }}">Tolak</button>
                      </form>
                    </div>
                  </div>
                </div>
              @empty
                <div class="card-body">
                  <div class="attendify-empty-state attendify-empty-state--compact">
                    <span class="attendify-empty-state__icon attendify-empty-state__icon--ok" aria-hidden="true">
                      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="icon">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M5 12l5 5l10 -10" />
                      </svg>
                    </span>
                    <div class="attendify-empty-state__title">Tidak ada izin yang menunggu</div>
                    <p class="attendify-empty-state__desc">Pengajuan izin atau sakit baru dari siswa akan tampil di sini.</p>
                    <a href="{{ $panel['izinSakitUrl'] }}" class="attendify-empty-state__link">Lihat riwayat pengajuan</a>
                  </div>
                </div>
              @endforelse
            </div>
          </div>
        </div>
      </div>

      <!-- Siswa Belum Absen Hari Ini -->
      <div class="card">
        <div class="card-header">
          <div>
            <h3 class="card-title d-flex align-items-center gap-2">
              Siswa Belum Absen Hari Ini
              <span class="badge {{ $jumlahBelumAbsen > 0 ? 'attendify-badge-alpha' : 'attendify-badge-hadir' }}">{{ $jumlahBelumAbsen }}</span>
            </h3>
            <p class="card-subtitle text-muted mb-0">Siswa tanpa presensi masuk maupun izin disetujui pada {{ \Carbon\Carbon::parse($hariini)->translatedFormat('d F Y') }}</p>
          </div>
        </div>
        @if ($belumAbsen->isEmpty())
          <div class="card-body text-center py-4 text-muted">
            Semua siswa sudah tercatat hadir atau memiliki izin disetujui hari ini.
          </div>
        @else
          <div class="table-responsive">
            <table class="table table-vcenter table-hover card-table">
              <thead>
                <tr>
                  <th>No.</th>
                  <th>NIS</th>
                  <th>Nama Siswa</th>
                  <th>Kelas</th>
                  <th>Angkatan</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($belumAbsen as $s)
                  <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $s->nis }}</td>
                    <td class="fw-medium">{{ $s->nama_lengkap }}</td>
                    <td>{{ $s->kelas }}</td>
                    <td>{{ $s->nama_angkatan ?? '-' }}</td>
                    <td><span class="badge attendify-badge-alpha">Belum Absen</span></td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </div>
    </div>
  </div>
@endsection
