@extends('layouts.panel.tabler')
@section('content')
  <div class="page-header d-print-none" aria-label="Header halaman">
    <div class="container-xl">
      <div class="row g-2 align-items-center">
        <div class="col">
          <h1 class="page-title">Data Izin / Sakit</h1>
        </div>
      </div>
    </div>
  </div>

  <div class="page-body">
    <div class="container-xl">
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

      <div class="card">
        <div class="card-body">
          <form action="{{ $panel['izinSakitUrl'] }}" method="GET" autocomplete="off" class="mb-3">
            <div class="row g-2">
              <div class="col-6 col-md-3">
                <label for="dari" class="form-label">Dari Tanggal</label>
                <input type="date" value="{{ Request('dari') }}" id="dari" class="form-control" name="dari">
              </div>
              <div class="col-6 col-md-3">
                <label for="sampai" class="form-label">Sampai Tanggal</label>
                <input type="date" value="{{ Request('sampai') }}" id="sampai" class="form-control" name="sampai">
              </div>
              <div class="col-6 col-md-2">
                <label for="nis" class="form-label">NIS</label>
                <input type="text" value="{{ Request('nis') }}" id="nis" class="form-control" name="nis" placeholder="NIS">
              </div>
              <div class="col-6 col-md-2">
                <label for="nama_lengkap" class="form-label">Nama Siswa</label>
                <input type="text" value="{{ Request('nama_lengkap') }}" id="nama_lengkap" class="form-control" name="nama_lengkap" placeholder="Nama Siswa">
              </div>
              <div class="col-6 col-md-2">
                <label for="status_approved" class="form-label">Status</label>
                <select name="status_approved" id="status_approved" class="form-select">
                  <option value="">Semua Status</option>
                  <option value="pending" {{ Request('status_approved') == 'pending' ? 'selected' : '' }}>Menunggu</option>
                  <option value="disetujui" {{ Request('status_approved') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                  <option value="ditolak" {{ Request('status_approved') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
              </div>
            </div>
            <div class="mt-2 d-flex gap-2">
              <button class="btn btn-primary" type="submit">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                  stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon" aria-hidden="true">
                  <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                  <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" />
                  <path d="M21 21l-6 -6" />
                </svg>
                Cari Data
              </button>
              @if (Request()->hasAny(['dari', 'sampai', 'nis', 'nama_lengkap', 'status_approved']))
                <a href="{{ $panel['izinSakitUrl'] }}" class="btn btn-outline-secondary">Reset</a>
              @endif
            </div>
          </form>

          <div class="table-responsive">
            <table class="table table-bordered table-vcenter table-hover">
              <thead>
                <tr>
                  <th>No.</th>
                  <th>Tanggal</th>
                  <th>NIS</th>
                  <th>Nama Siswa</th>
                  <th>Kelas</th>
                  <th>Status</th>
                  <th>Keterangan</th>
                  <th>Persetujuan</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($izinsakit as $d)
                  <tr>
                    <td>{{ $loop->iteration + $izinsakit->firstItem() - 1 }}</td>
                    <td>{{ date('d-m-Y', strtotime($d->tgl_izin)) }}</td>
                    <td>{{ $d->nis }}</td>
                    <td>{{ $d->nama_lengkap }}</td>
                    <td>{{ $d->kelas }}</td>
                    <td>{{ $d->status == 'izin' ? 'Izin' : 'Sakit' }}</td>
                    <td>{{ $d->keterangan }}</td>
                    <td>
                      @if ($d->status_approved == 'disetujui')
                        <span class="badge attendify-badge-disetujui">Disetujui</span>
                      @elseif ($d->status_approved == 'ditolak')
                        <span class="badge attendify-badge-ditolak">Ditolak</span>
                      @else
                        <span class="badge attendify-badge-pending">Menunggu</span>
                      @endif
                    </td>
                    <td>
                      @if ($d->status_approved == 'pending')
                        <div class="d-flex gap-1">
                          <form action="{{ $panel['approveIzinUrl'] }}" method="POST">
                            @csrf
                            <input type="hidden" name="id_izinsakit_form" value="{{ $d->izin_id }}">
                            <input type="hidden" name="status_approved" value="disetujui">
                            <button type="submit" class="btn btn-sm attendify-btn-approve">Setujui</button>
                          </form>
                          <button type="button" class="btn btn-sm btn-outline-primary approve" data-id="{{ $d->izin_id }}">Proses</button>
                        </div>
                      @else
                        <a href="/presensi/{{ $d->izin_id }}{{ $panel['batalkanIzinSuffix'] }}" class="btn btn-sm btn-danger">
                          Batalkan
                        </a>
                      @endif
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="9" class="attendify-empty-cell text-center text-muted py-4">Tidak ada data pengajuan izin / sakit.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>

          <div class="mt-3">
            {{ $izinsakit->links('vendor.pagination.bootstrap-5') }}
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="modal modal-blur fade" id="modal-izinsakit" tabindex="-1" aria-labelledby="modal-izin-title" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modal-izin-title">Keputusan Izin / Sakit</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <form action="{{ $panel['approveIzinUrl'] }}" method="POST">
            @csrf
            <input type="hidden" id="id_izinsakit_form" name="id_izinsakit_form">
            <div class="mb-3">
              <label for="status_approved_modal" class="form-label">Status Persetujuan</label>
              <select name="status_approved" id="status_approved_modal" class="form-select">
                <option value="disetujui">Disetujui</option>
                <option value="ditolak">Ditolak</option>
              </select>
            </div>
            <button class="btn btn-primary w-100" type="submit">Simpan Persetujuan</button>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('myscript')
  <script>
    (() => {
      const modalEl = document.getElementById('modal-izinsakit');
      const hiddenId = document.getElementById('id_izinsakit_form');
      document.addEventListener('click', (event) => {
        const trigger = event.target.closest('.approve');
        if (!trigger) return;
        event.preventDefault();
        hiddenId.value = trigger.dataset.id;
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
      });
    })();
  </script>
@endpush
