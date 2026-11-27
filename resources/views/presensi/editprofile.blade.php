@extends('layouts.presensi')
@section('title', 'Attendify · Profil Siswa')
@section('subpage_back', '/dashboard')
@section('subpage_title', 'Ubah Profil')

@section('content')
    @php
        $fotoProfil = !empty($siswa->foto) ? Storage::url('public/uploads/siswa/' . $siswa->foto) : null;
    @endphp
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

        <section class="attendify-card attendify-profile-banner" aria-label="Ringkasan akun">
            @include('layouts.partials.avatar', [
                'src' => $fotoProfil,
                'name' => $siswa->nama_lengkap,
                'initials' => Auth::user()->initials(),
                'size' => 'lg',
                'imgId' => 'profile-preview',
                'fallbackId' => 'profile-initials-fallback',
                'keepPreviewImg' => true,
            ])
            <div>
                <h2 class="attendify-profile-name">{{ $siswa->nama_lengkap }}</h2>
                <div class="attendify-badge-row">
                    <span class="attendify-badge attendify-badge--hadir">NIS: {{ $siswa->nis }}</span>
                    @if (!empty($siswa->kelas))
                        <span class="attendify-badge attendify-badge--izin">Kelas {{ $siswa->kelas }}</span>
                    @endif
                </div>
            </div>
        </section>

        <section class="attendify-card" aria-labelledby="profile-form-heading">
            <h2 id="profile-form-heading" class="attendify-section-title mb-2">Perbarui Identitas &amp; Sandi</h2>
            <form action="/presensi/{{ $siswa->nis }}/updateprofile" method="POST" enctype="multipart/form-data" class="attendify-form">
                @csrf
                <div class="attendify-field">
                    <label class="attendify-field__label" for="nama_lengkap">Nama Lengkap</label>
                    <input
                        type="text"
                        id="nama_lengkap"
                        name="nama_lengkap"
                        class="attendify-input"
                        value="{{ $siswa->nama_lengkap }}"
                        autocomplete="name"
                        maxlength="100"
                        required>
                </div>

                <div class="attendify-field">
                    <label class="attendify-field__label" for="no_hp">Nomor HP / WhatsApp</label>
                    <input
                        type="tel"
                        id="no_hp"
                        name="no_hp"
                        class="attendify-input"
                        value="{{ $siswa->no_hp }}"
                        autocomplete="tel"
                        inputmode="tel"
                        maxlength="20">
                </div>

                <div class="attendify-field">
                    <label class="attendify-field__label" for="password">Kata Sandi Baru <span class="attendify-optional">(Opsional)</span></label>
                    <div class="attendify-password-wrap">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="attendify-input"
                            minlength="6"
                            autocomplete="new-password"
                            placeholder="Kosongkan jika tidak ingin mengubah kata sandi">
                        <button
                            type="button"
                            class="attendify-pw-toggle"
                            id="toggle-profile-pw"
                            aria-label="Tampilkan kata sandi"
                            aria-controls="password"
                            aria-pressed="false">
                            <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <svg class="icon-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" hidden>
                                <path d="M10.585 10.587a2 2 0 0 0 2.829 2.828" />
                                <path d="M16.681 16.673A8.717 8.717 0 0 1 12 18c-5.5 0-9.5-5-10-6 .618-1.158 1.908-2.88 3.806-4.191m2.976-1.366A9.858 9.858 0 0 1 12 6c5.5 0 9.5 5 10 6a14.482 14.482 0 0 1-2.502 3.218" />
                                <path d="M3 3l18 18" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="attendify-field">
                    <label class="attendify-field__label" for="fileuploadInput">Foto Profil (.jpg / .png, maks. 2MB)</label>
                    <label class="attendify-upload-box" for="fileuploadInput">
                        <input type="file" name="foto" id="fileuploadInput" accept=".png, .jpg, .jpeg" class="attendify-upload-box__input">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M7 18a4.6 4.4 0 0 1 0-9 5 4.5 0 0 1 11 2h1a3.5 3.5 0 0 1 0 7h-1" />
                            <path d="M9 15l3-3 3 3" />
                            <path d="M12 12v9" />
                        </svg>
                        <span id="upload-filename">Ketuk untuk memilih foto baru</span>
                    </label>
                </div>

                <button type="submit" class="attendify-btn attendify-btn--primary attendify-btn--block">
                    Simpan Perubahan
                </button>
            </form>
        </section>

        <section class="attendify-card" aria-label="Keluar dari akun">
            <a href="/proseslogout" class="attendify-btn attendify-btn--danger-outline attendify-btn--block">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M14 8V6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2-2v-2" />
                    <path d="M9 12h12l-3-3m0 6l3-3" />
                </svg>
                Keluar dari Akun
            </a>
        </section>
    </div>
@endsection

@push('myscript')
    <script>
        (() => {
            const fileInput = document.getElementById('fileuploadInput');
            const previewImg = document.getElementById('profile-preview');
            const fallbackEl = document.getElementById('profile-initials-fallback');
            const filenameLabel = document.getElementById('upload-filename');
            const pwInput = document.getElementById('password');
            const toggleBtn = document.getElementById('toggle-profile-pw');

            fileInput?.addEventListener('change', () => {
                const file = fileInput.files?.[0];
                if (!file) return;
                filenameLabel.textContent = file.name;
                if (previewImg && file.type.startsWith('image/')) {
                    const url = URL.createObjectURL(file);
                    previewImg.src = url;
                    previewImg.hidden = false;
                    if (fallbackEl) fallbackEl.hidden = true;
                    previewImg.onload = () => URL.revokeObjectURL(url);
                }
            });

            if (toggleBtn && pwInput) {
                const eyeOpen = toggleBtn.querySelector('.icon-eye');
                const eyeOff = toggleBtn.querySelector('.icon-eye-off');
                toggleBtn.addEventListener('click', () => {
                    const isVisible = pwInput.type === 'text';
                    pwInput.type = isVisible ? 'password' : 'text';
                    toggleBtn.setAttribute('aria-pressed', String(!isVisible));
                    toggleBtn.setAttribute('aria-label', isVisible ? 'Tampilkan kata sandi' : 'Sembunyikan kata sandi');
                    if (eyeOpen && eyeOff) {
                        eyeOpen.hidden = !isVisible;
                        eyeOff.hidden = isVisible;
                    }
                });
            }
        })();
    </script>
@endpush
