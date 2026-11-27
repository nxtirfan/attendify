@extends('layouts.presensi')
@section('title', 'Attendify · Histori Presensi')
@section('subpage_title', 'Histori Presensi')

@section('content')
    <div class="attendify-subpage attendify-page-stack">
        <section class="attendify-card" aria-labelledby="filter-histori-title">
            <header class="attendify-section-head">
                <h2 id="filter-histori-title" class="attendify-section-title">Filter Riwayat Kehadiran</h2>
                <p class="attendify-section-sub">Pilih periode bulan dan tahun untuk melihat rincian presensi Anda.</p>
            </header>

            <div class="attendify-filter-grid">
                <div class="attendify-field">
                    <label class="attendify-field__label" for="bulan">Bulan</label>
                    <select name="bulan" id="bulan" class="attendify-input">
                        @for ($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}" {{ (int) date('m') === $i ? 'selected' : '' }}>{{ $namabulan[$i] }}</option>
                        @endfor
                    </select>
                </div>

                <div class="attendify-field">
                    <label class="attendify-field__label" for="tahun">Tahun</label>
                    <select name="tahun" id="tahun" class="attendify-input">
                        @for ($tahun = 2024; $tahun <= (int) date('Y'); $tahun++)
                            <option value="{{ $tahun }}" {{ (int) date('Y') === $tahun ? 'selected' : '' }}>{{ $tahun }}</option>
                        @endfor
                    </select>
                </div>
            </div>

            <button type="button" class="attendify-btn attendify-btn--primary attendify-btn--block" id="getdata">
                Tampilkan Histori
            </button>
        </section>

        <section id="showhistori" aria-live="polite">
            <div class="attendify-empty-state">
                <p class="attendify-empty-state__title">Memuat histori bulan ini…</p>
            </div>
        </section>
    </div>
@endsection

@push('myscript')
    <script>
        (() => {
            const bulanEl = document.getElementById('bulan');
            const tahunEl = document.getElementById('tahun');
            const btnEl = document.getElementById('getdata');
            const targetEl = document.getElementById('showhistori');
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || "{{ csrf_token() }}";

            async function loadHistori() {
                btnEl.setAttribute('aria-disabled', 'true');
                try {
                    const res = await fetch('/gethistori', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: new URLSearchParams({
                            bulan: bulanEl.value,
                            tahun: tahunEl.value,
                        }),
                    });
                    if (!res.ok) throw new Error('HTTP ' + res.status);
                    targetEl.innerHTML = await res.text();
                } catch (_) {
                    targetEl.innerHTML = '<div class="attendify-alert attendify-alert--error" role="alert">Gagal memuat histori presensi.</div>';
                } finally {
                    btnEl.removeAttribute('aria-disabled');
                }
            }

            btnEl.addEventListener('click', loadHistori);
            bulanEl.addEventListener('change', loadHistori);
            tahunEl.addEventListener('change', loadHistori);
            loadHistori();
        })();
    </script>
@endpush
