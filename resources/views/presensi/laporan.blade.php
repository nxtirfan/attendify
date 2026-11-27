@extends('layouts.panel.tabler')
@section('content')
  <div class="page-header d-print-none" aria-label="Header halaman">
    <div class="container-xl">
      <div class="row g-2 align-items-center">
        <div class="col">
          <h1 class="page-title">Laporan Presensi</h1>
        </div>
      </div>
    </div>
  </div>

  <div class="page-body">
    <div class="container-xl">
      @if (Session::get('error'))
        <div class="alert alert-warning" role="alert">{{ Session::get('error') }}</div>
      @endif
      <div class="row">
        <div class="col-12 col-lg-6">
          <div class="card">
            <div class="card-body">
              <form action="{{ $panel['cetakLaporanUrl'] }}" target="_blank" method="POST">
                @csrf
                <div class="mb-3">
                  <label class="form-label" for="bulan">Pilih Bulan</label>
                  <select name="bulan" id="bulan" class="form-select" required>
                    <option value="">Bulan</option>
                    @for ($i = 1; $i <= 12; $i++)
                      <option value="{{ $i }}" {{ date('m') == $i ? 'selected' : '' }}>{{ $namabulan[$i] }}</option>
                    @endfor
                  </select>
                </div>

                <div class="mb-3">
                  <label class="form-label" for="tahun">Pilih Tahun</label>
                  <select name="tahun" id="tahun" class="form-select" required>
                    <option value="">Tahun</option>
                    @for ($tahun = 2024; $tahun <= (int) date('Y'); $tahun++)
                      <option value="{{ $tahun }}" {{ date('Y') == $tahun ? 'selected' : '' }}>{{ $tahun }}</option>
                    @endfor
                  </select>
                </div>

                <div class="mb-3">
                  <label class="form-label" for="nis">Pilih Siswa</label>
                  <select name="nis" id="nis" class="form-select" required>
                    <option value="">Pilih Siswa</option>
                    @foreach ($siswa as $d)
                      <option value="{{ $d->nis }}">{{ $d->nama_lengkap }} ({{ $d->nis }})</option>
                    @endforeach
                  </select>
                </div>

                <div class="row g-2">
                  <div class="col-6">
                    <button type="submit" name="cetak" class="btn btn-primary w-100">
                      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon" aria-hidden="true">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M17 17h2a2 2 0 0 0 2 -2v-4a2 2 0 0 0 -2 -2h-14a2 2 0 0 0 -2 2v4a2 2 0 0 0 2 2h2" />
                        <path d="M17 9v-4a2 2 0 0 0 -2 -2h-6a2 2 0 0 0 -2 2v4" />
                        <path d="M7 13m0 2a2 2 0 0 1 2 -2h6a2 2 0 0 1 2 2v4a2 2 0 0 1 -2 2h-6a2 2 0 0 1 -2 -2z" />
                      </svg>
                      Cetak
                    </button>
                  </div>
                  <div class="col-6">
                    <button type="submit" name="exportexcel" class="btn attendify-btn-export w-100">
                      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon" aria-hidden="true">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                        <path d="M7 11l5 5l5 -5" />
                        <path d="M12 4l0 12" />
                      </svg>
                      Ekspor Excel
                    </button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
