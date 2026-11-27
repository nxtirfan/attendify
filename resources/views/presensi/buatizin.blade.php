@extends('layouts.presensi')
@section('title', 'Attendify · Ajukan Izin / Sakit')
@section('subpage_back', '/presensi/izin')
@section('subpage_title', 'Form Izin / Sakit')

@section('content')
    <div class="attendify-subpage attendify-page-stack">
        <section class="attendify-card" aria-labelledby="buatizin-heading">
            <header class="attendify-section-head">
                <h2 id="buatizin-heading" class="attendify-section-title">Pengajuan Izin / Sakit</h2>
                <p class="attendify-section-sub">Lengkapi tanggal, jenis pengajuan, dan alasan ketidakhadiran dengan jelas.</p>
            </header>

            <form method="POST" action="/presensi/storeizin" id="frmizin" class="attendify-form">
                @csrf
                <div class="attendify-field">
                    <label class="attendify-field__label" for="tgl_izin">Tanggal Izin / Sakit</label>
                    <input
                        type="date"
                        id="tgl_izin"
                        name="tgl_izin"
                        class="attendify-input"
                        value="{{ old('tgl_izin') }}"
                        required>
                    <p id="tgl-izin-alert" class="attendify-field__error" role="alert" hidden></p>
                </div>

                <div class="attendify-field">
                    <label class="attendify-field__label" for="status">Jenis Pengajuan</label>
                    <select name="status" id="status" class="attendify-input" required>
                        <option value="" disabled {{ old('status') ? '' : 'selected' }}>Pilih Status (Izin / Sakit)</option>
                        <option value="izin" {{ old('status') === 'izin' ? 'selected' : '' }}>Izin</option>
                        <option value="sakit" {{ old('status') === 'sakit' ? 'selected' : '' }}>Sakit</option>
                    </select>
                </div>

                <div class="attendify-field">
                    <label class="attendify-field__label" for="keterangan">Keterangan / Alasan</label>
                    <textarea
                        name="keterangan"
                        id="keterangan"
                        class="attendify-input attendify-textarea"
                        rows="4"
                        maxlength="255"
                        placeholder="Tuliskan alasan izin atau sakit secara singkat…"
                        required>{{ old('keterangan') }}</textarea>
                </div>

                <button type="submit" id="btn-submit-izin" class="attendify-btn attendify-btn--primary attendify-btn--block">
                    Kirim Pengajuan
                </button>
            </form>
        </section>
    </div>
@endsection

@push('myscript')
    <script>
        (() => {
            const tglInput = document.getElementById('tgl_izin');
            const alertEl = document.getElementById('tgl-izin-alert');
            const form = document.getElementById('frmizin');
            const submitBtn = document.getElementById('btn-submit-izin');
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || "{{ csrf_token() }}";

            tglInput.addEventListener('change', async () => {
                const tglIzin = tglInput.value;
                tglInput.setCustomValidity('');
                alertEl.hidden = true;
                alertEl.textContent = '';
                if (!tglIzin) return;

                try {
                    const res = await fetch('/presensi/cekizin', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: new URLSearchParams({ tgl_izin: tglIzin }),
                    });
                    const count = parseInt((await res.text()).trim(), 10);
                    if (count >= 1) {
                        const msg = 'Anda sudah mengajukan izin atau sakit pada tanggal tersebut.';
                        alertEl.textContent = msg;
                        alertEl.hidden = false;
                        tglInput.setCustomValidity(msg);
                    }
                } catch (_) {}
            });

            form.addEventListener('submit', () => {
                if (form.checkValidity()) {
                    submitBtn.textContent = 'Mengirim pengajuan…';
                    submitBtn.setAttribute('aria-disabled', 'true');
                }
            });
        })();
    </script>
@endpush
