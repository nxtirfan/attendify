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
- Proofread PDF terakhir: **33 halaman**, tidak ada halaman kosong; semua gambar sudah
  diverifikasi cocok dengan file sumber.
- **Domain `attendify-app.xyz`** sudah dibeli aktif di Rumahweb; 5 screenshot panel DNS
  (Gambar 3.18–3.22) sudah masuk Bab III.2. **A record root & www mengarah ke Elastic IP
  `3.106.72.32`** (EIP `eipalloc-0d3c4a0feb8e2289b`, terpasang di instance).
- **Bloker HTTPS**: query otoritatif ke `ns1.rumahweb.com` masih mengembalikan `80.43.1.4`,
  jadi Certbot belum dijalankan. Perlu hapus A record lama / tunggu propagasi Rumahweb.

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
| 2 | Domain + HTTPS Let's Encrypt; lalu `SESSION_SECURE_COOKIE=true` & uji GPS/selfie di HP | Irfan |
| 3 | Aktivasi S3 & CloudWatch Logs (jika diwajibkan dosen), lalu screenshot tambahan | Irfan |
| 4 | Tautan video demo maks. 10 menit (Tabel 4.2 baris 6) | Riski |
| 5 | Cek ulang status uji U-01/U-04 setelah HTTPS aktif | Isa |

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
