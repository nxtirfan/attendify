@extends('layouts.panel.tabler')
@section('content')
  <div class="page-header d-print-none" aria-label="Header halaman">
    <div class="container-xl">
      <div class="row g-2 align-items-center">
        <div class="col">
          <h1 class="page-title">Monitoring Presensi</h1>
        </div>
      </div>
    </div>
  </div>

  <div class="page-body">
    <div class="container-xl">
      <div class="card">
        <div class="card-body">
          <div class="row g-2 align-items-end mb-3">
            <div class="col-12 col-sm-6 col-md-4">
              <label for="tanggal" class="form-label">Tanggal Presensi</label>
              <input type="date" id="tanggal" value="{{ date('Y-m-d') }}" name="tanggal" class="form-control">
            </div>
          </div>

          <div class="table-responsive">
            <table class="table table-striped table-hover table-vcenter">
              <thead>
                <tr>
                  <th>No</th>
                  <th>NIS</th>
                  <th>Nama</th>
                  <th>Angkatan</th>
                  <th>Jam Masuk</th>
                  <th>Foto</th>
                  <th>Jam Pulang</th>
                  <th>Foto</th>
                  <th>Keterangan</th>
                  <th>Peta</th>
                </tr>
              </thead>
              <tbody id="loadpresensi">
                <tr>
                  <td colspan="10" class="text-center text-muted py-4">Memuat data presensi…</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="modal modal-blur fade" id="modal-tampilkanpeta" tabindex="-1" aria-labelledby="modal-peta-title" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modal-peta-title">Lokasi Presensi Siswa</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body" id="loadmap"></div>
      </div>
    </div>
  </div>
@endsection

@push('myscript')
  <script>
    (() => {
      const tanggalInput = document.getElementById('tanggal');
      const loadPresensiEl = document.getElementById('loadpresensi');
      const loadMapEl = document.getElementById('loadmap');
      const modalEl = document.getElementById('modal-tampilkanpeta');
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || "{{ csrf_token() }}";
      let activeMap = null;

      async function loadPresensi() {
        const tanggal = tanggalInput.value;
        try {
          const res = await fetch("{{ $panel['getPresensiUrl'] }}", {
            method: 'POST',
            headers: {
              'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
              'X-CSRF-TOKEN': csrfToken,
            },
            body: new URLSearchParams({ tanggal }),
          });
          if (!res.ok) throw new Error('HTTP ' + res.status);
          loadPresensiEl.innerHTML = await res.text();
        } catch (err) {
          loadPresensiEl.innerHTML = '<tr><td colspan="10" class="text-center text-danger py-4">Gagal memuat data presensi.</td></tr>';
        }
      }

      function initPopupMap() {
        const mapBox = document.getElementById('map');
        if (!mapBox || typeof L === 'undefined') return;
        if (activeMap) {
          activeMap.remove();
          activeMap = null;
        }
        const lat = parseFloat(mapBox.dataset.lat);
        const lng = parseFloat(mapBox.dataset.lng);
        const sekolahLat = parseFloat(mapBox.dataset.sekolahLat || lat);
        const sekolahLng = parseFloat(mapBox.dataset.sekolahLng || lng);
        const radiusM = parseFloat(mapBox.dataset.radius || '20');
        const nama = mapBox.dataset.nama || 'Lokasi Siswa';
        if (Number.isNaN(lat) || Number.isNaN(lng)) return;

        activeMap = L.map(mapBox).setView([lat, lng], 18);
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
          maxZoom: 19,
          attribution: '&copy; OpenStreetMap'
        }).addTo(activeMap);
        L.marker([lat, lng]).addTo(activeMap).bindPopup(nama).openPopup();
        L.circle([sekolahLat, sekolahLng], {
          color: '#2446c8',
          fillColor: '#2446c8',
          fillOpacity: 0.16,
          radius: radiusM
        }).addTo(activeMap);

        setTimeout(() => activeMap && activeMap.invalidateSize(), 200);
      }

      loadPresensiEl.addEventListener('click', async (event) => {
        const btn = event.target.closest('.tampilkanpeta');
        if (!btn) return;
        event.preventDefault();
        const presensiId = btn.dataset.presensiId;
        if (!presensiId) return;

        loadMapEl.innerHTML = '<div class="text-center text-muted py-4">Memuat peta lokasi…</div>';
        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        modal.show();

        try {
          const res = await fetch("{{ $panel['tampilkanPetaUrl'] }}", {
            method: 'POST',
            headers: {
              'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
              'X-CSRF-TOKEN': csrfToken,
            },
            body: new URLSearchParams({ presensi_id: presensiId }),
          });
          if (!res.ok) throw new Error('HTTP ' + res.status);
          loadMapEl.innerHTML = await res.text();
          initPopupMap();
        } catch (err) {
          loadMapEl.innerHTML = '<div class="alert alert-danger mb-0">Gagal memuat lokasi presensi.</div>';
        }
      });

      tanggalInput.addEventListener('change', loadPresensi);
      loadPresensi();
    })();
  </script>
@endpush
