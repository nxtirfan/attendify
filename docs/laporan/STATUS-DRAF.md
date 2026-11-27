# Status Draf Laporan — Serahan ke Kelompok 9

- File utama: `Laporan-Proyek-Komputasi-Awan-Attendify-Kelompok-9.docx` (folder ini)
- Aset: `gambar/` (18 gambar tertanam di DOCX; validasi ZIP/XML lolos)
- Kotak `Output:` pada Bab III.3–III.5 **sudah diganti keluaran terminal/AWS asli**.
- **Gambar 3.11–3.13** = tangkapan Windows Terminal asli untuk AWS CLI, backup/restore,
  dan metrik CloudWatch.
- **Setiap kotak `Output:` (Bab III.3–III.5, 8 kotak) kini memuat tangkapan Windows Terminal
  asli** dari perintah yang benar-benar dijalankan (21–28-terminal-*.png). Total **29 gambar**.
- Proofread visual PDF FINAL: DOCX → PDF via Word (30 halaman), semua halaman dirender ke PNG
  dan diperiksa per contact sheet.
- Perbaikan hasil proofread: halaman kosong (HAL 7 & HAL 18) dihilangkan, kotak `Code:` yang
  terpisah dari `Output:` disatukan, serta screenshot terminal yang salah tangkap (menampilkan
  sesi opencode/T3 Connect) diambil ulang dengan jendela khusus berjudul `ATTENDIFY_CAP`.
- Teks mentah di semua kotak `Output:` sudah dihapus; yang tersisa hanya tangkapan Windows
  Terminal asli + caption. Total 29 gambar, validasi DOCX & inspeksi PDF lolos.
- Final: semua screenshot terminal diambil ulang di **Windows Terminal** jendela terpisah
  (judul `ATTENDIFY_CAP`) — latar hitam, tanpa seleksi biru/konsol PowerShell.
- Perintah yang ditampilkan adalah **perintah langsung** (`aws sts ...`, `aws iam ...`,
  `aws ec2 ...`, `aws ssm send-command ... --parameters file://...`, `curl ...`), bukan
  `setup-aws-prep.bat` atau skrip helper. 15 blob gambar di DOCX diperbarui.
- Proofread PDF terakhir: 32 halaman, tidak ada halaman kosong.
- **Advanced features sudah diaktifkan**: S3, DynamoDB, EFS, RDS, CloudWatch Logs tersedia.
  Bucket `attendify-backup-865609249386` dibuat, dump `attendify-db-s3.sql.gz` (2260 byte)
  berhasil diunggah ke `backups/`, IAM role EC2 diberi kebijakan S3 scoped ke bucket itu.
- CloudWatch Logs aktif: 4 log group `/attendify/*` dengan isi log nyata.
- **Bukti GUI asli** dari konsol AWS: Gambar 3.15 (bucket list), 3.16 (objek backup),
  3.17 (log group CloudWatch Logs) — diambil via chrome-devtools yang tersambung ke Chrome.
- Total **35 gambar**; tabel bukti (Tabel 4.2) sudah diperbarui. Instance `stopped`.
- Perbaikan gambar terakhir: **Gambar 3.13** diganti dari tangkapan lama yang memuat error
  `SubscriptionRequiredException` menjadi terminal Windows dengan metrik & log group aktif.
- Tambahan GUI web: **Gambar 4.7** halaman Data Izin/Sakit dan **Gambar 4.8** halaman
  Laporan Presensi (Cetak/Ekspor Excel), diambil dari aplikasi yang berjalan lokal.
- Proofread PDF terakhir: **36 halaman**, tidak ada halaman kosong; semua gambar sudah
  diverifikasi cocok dengan file sumber.
- **Domain `attendify-app.xyz`** sudah dibeli aktif di Rumahweb; 5 screenshot panel DNS
  (Gambar 3.1–3.5) sudah masuk Bab III.2. **A record root & www mengarah ke Elastic IP
  `3.106.72.32`** (EIP `eipalloc-0d3c4a0feb8e2289b`, terpasang di instance).
- **HTTPS AKTIF (2026-11-26)**: DNS publik sudah mengarah ke EIP `3.106.72.32`; script
  `deploy/https-setup.sh` dijalankan via SSM → Certbot 2.6.0 + `python3-certbot-nginx`
  terpasang, sertifikat Let's Encrypt (YE1) untuk `attendify-app.xyz` & `www` berlaku
  s/d 2027-02-23, redirect HTTP 301 → HTTPS, `APP_URL=https://attendify-app.xyz`,
  `SESSION_SECURE_COOKIE=true`, auto-renew timer aktif. Login admin via HTTPS berhasil.
  Catatan: query ke `ns1.rumahweb.com` masih menampilkan `80.43.1.4`, tetapi resolver
  publik (8.8.8.8) dan validasi Let's Encrypt sudah melihat EIP dengan benar.
- Bukti HTTPS: `gambar/41-https-terminal.png` (curl + openssl, terminal asli) dan
  `gambar/42-https-dashboard.png` (jendela browser lengkap dengan address bar
  `attendify-app.xyz/admin` — indikator koneksi aman) sudah disisipkan sebagai
  **Gambar 3.20–3.21** pada Bab III.2. Tabel 4.1 (U-01/U-03/U-04/U-05/U-06), Tabel 4.2
  baris 1, dan baris "Domain & TLS" diperbarui.
- Tindak lanjut review agy: teks lama yang menyatakan HTTPS "menyusul" pada Bab I.1,
  Bab I.2, Bab III.2, Bab VI.1, serta status U-03/U-05/U-06 sudah diselaraskan dengan
  kondisi aktual (HTTPS terbit 2026-11-26; yang tersisa hanya video demo & uji HP).
- Proofread PDF terakhir: **36 halaman**, 42 gambar, tidak ada halaman kosong; Gambar 3.21
  sudah menampilkan address bar browser.
- **Redesign penuh (branch `redesign/attendify-modern`, worktree `D:\Dev\attendify-redesign`)**
  sudah diimplementasikan agy dan saya QA: hapus stack legacy, `@layer` CSS + dark mode,
  manifest PWA, kartu "Hari Ini" siswa, `getUserMedia`, penyatuan view Admin/Guru sadar-role,
  beranda operasional, hijau semantik. Hasil Gemini ada di dropzone `redesign-context/HASIL-GEMINI.md`.
- **Gambar 4.1–4.8 sudah diambil ulang** dari UI redesign (login, dashboard siswa 360/480,
  dashboard admin, CRUD siswa, monitoring, izin/sakit, laporan); file sumber di `gambar/`
  juga ditimpa agar konsisten. Bab IV.2 ditambah paragraf penjelas redesign. DOCX valid,
  PDF proofread tetap 36 halaman.
- **Deploy final selesai (27 Nov 2026)**: commit `e3905c8` sudah di-push ke `origin/main`;
  EC2 menarik build tersebut, menjalankan `migrate`, `db:seed`, dan `DemoScenarioSeeder`,
  lalu `config/route/view:cache`. Verifikasi: HTTP 301 → HTTPS, HTTPS 200, manifest 200,
  judul `Attendify · Masuk`, CSS `@layer` aktif, `sparkle` tidak ada.
- **Gambar 3.21 sudah di-capture ulang** dari build final di `https://attendify-app.xyz/admin`
  (address bar terlihat, nama `Admin Kelompok 9`, dan data skenario demo). Proofread PDF
  terakhir: 36 halaman, 42 gambar, tanpa halaman kosong.
- **Fitur "Akses Demo" diaktifkan** dengan `DEMO_MODE=true` pada `.env` EC2 (dan `.env.example`).
  Tombol Siswa/Guru/Admin di halaman login berfungsi; banner "Mode Demo Aktif" tampil setelah
  login; jadwal `demo:reset` pukul 02:00 WIB aktif melalui Laravel Scheduler. QA: klik akses
  demo Siswa → `/dashboard`, data 24023 masih "Belum Absen" ✅.
- **Perbaikan rekap siswa (commit `41612de`)**: query `jmlhadir` sebelumnya menghitung semua
  presensi sehingga angka Hadir dan Terlambat dobel; sekarang memakai `status = 'hadir'` dan
  `status = 'terlambat'` secara terpisah. Skenario demo juga diselaraskan (`jam_in` tepat waktu
  <= 07:00, terlambat > 07:00; `pluck()` di-cast ke string agar kondisi NIS berjalan).
  **QA live:** Hadir 6 hari, Terlambat 1 hari, badge "Terlambat" tampil di riwayat ✅.
- Gambar 4.1–4.3 diambil ulang dari **build live** (login dengan panel Akses Demo dan dashboard
  siswa 360/480 px dengan rekap yang benar). DOCX valid, PDF 36 halaman.
- **Leaderboard semua siswa (commit `cef0d26`)**: query diubah ke `leftJoin` dari tabel `siswa`
  supaya keempat siswa tampil; yang belum presensi diurutkan terakhir dengan keterangan
  "Belum absen". Tangkapan layar live ditambahkan sebagai **Gambar 4.9**.
  **Proofread FINAL: 37 halaman, 43 gambar, tanpa halaman kosong** (menggantikan angka
  pada catatan-catatan sebelumnya). QA live: 4 nama tampil di leaderboard ✅.

## Sudah selesai

| Item | Bukti di draf |
| --- | --- |
| Praktikum step-by-step 7 langkah (login CLI → prep → launch EC2 → SSM → bootstrap → verifikasi → stop) | Bab III.5, Gambar 3.4–3.8 |
| Public IP & login admin | `http://16.179.186.216` (IP awal; setelah restart menjadi `3.27.168.102`) |
| IAM, Security Group, Launch Template, VPC/Subnet | Bab III.1, Gambar 3.2–3.5 |
| Backup logis `mysqldump` + uji restore | Bab III.6.2 — `ORIGINAL_USER=6 RESTORED_USER=6 RESTORED_SISWA=4` |
| Storage: EBS Snapshot `snap-0243b95aebbe5bc5b` | Bab III.6.1, Gambar 3.9 |
| Monitoring: CloudWatch Agent CPU + memory | Bab III.6.3, Gambar 3.10; `mem_used_percent ≈ 28–30%` |
| Logging: potongan `laravel-2026-11-23.log` & `nginx/error.log` nyata | Bab III.6.4 |
| Tabel 4.1/4.2 diperbarui (U-07 backup, U-08 monitoring) | Bab IV |

## Kendala yang terdokumentasi jujur

- **Amazon S3**: `NotSignedUp` → belum bisa dipakai; Storage dipenuhi lewat EBS Snapshot.
- **CloudWatch Logs**: `SubscriptionRequiredException` → metrik jalan, log group belum bisa
  diverifikasi; potongan log asli dari instance dipakai sebagai bukti sementara.
- **RDS**: `OptInRequired` → praktikum memakai MariaDB 10.5 pada EC2.
- **IAM Console**: *Feature unavailable* tanpa advanced features → bukti via AWS CLI.

## Masih harus ditimpa tim

| No | Item | Penanggung (usulan) |
| --- | --- | --- |
| 1 | Gelar dosen pengampu di cover | Riski |
| 2 | Uji GPS/selfie dari HP pada HTTPS & perekaman video demo | Irfan |
| 3 | Aktivasi S3 & CloudWatch Logs (jika diwajibkan dosen), lalu screenshot tambahan | Irfan |
| 4 | Tautan video demo maks. 10 menit (Tabel 4.2 baris 6) | Riski |
| 5 | Cek ulang status uji U-03/U-04/U-05/U-06 setelah HTTPS aktif | Isa |

## Catatan operasional

- Instance `i-0c48b2373909928ec` sudah **distop** setelah praktikum (biaya komputasi berhenti;
  EBS 20 GB & snapshot tetap dikenakan biaya kecil).
- **Public IP dilepas saat stop** → `APP_URL` di `.env` harus diperbarui jika instance
  dinyalakan lagi, lalu `php artisan config:cache`.
- Sisa kredit Free Plan: **$100.00** (belum ada pengurangan terlihat).

## Perbaikan UI/UX, Logo & Bug Cetak

- **Redesign logo & ikon aplikasi**: logo vektor flat Navy (`#1E2A78`) + Turquoise (`#5AD8E6`)
  dengan monogram abstrak A + pointer lokasi pada `logo-attendify-indigo.svg`,
  `logo-attendify-white.svg`, dan `logo-attendify-icon.svg`, serta regenerasi `favicon.ico`,
  `favicon.png`, dan seluruh ikon PWA `public/assets/img/icon/` (`72x72`–`512x512`).
- **`presensi/izinsakit.blade.php` & `guru/izinsakit.blade.php`**: tombol approve diubah dari
  `id="approve"` menjadi class `.approve` agar seluruh baris pengajuan dapat dibuka modalnya.
- **`angkatan/index.blade.php`**: validasi `#frmAngkatan` diperbaiki ke `#angkatan_id` dan
  `#nama_angkatan`.
- **Cetak laporan/rekap (`presensi/*`, `guru/*`, `PresensiController`, `GuruController`)**:
  validasi `nis` sebelum render laporan, guard `function_exists('selisih')`, perbaikan
  mojibake judul (`—`), penghapusan `{{ $tahun }}` di baris No. HP, CSS `.badge` lokal dengan
  `print-color-adjust: exact`, serta `@page { size: A4 landscape }` pada rekap.
- **Aksesibilitas viewport (`auth/login.blade.php`, `layouts/presensi.blade.php`)**:
  menghapus `maximum-scale=1` agar *pinch-to-zoom* aktif.
