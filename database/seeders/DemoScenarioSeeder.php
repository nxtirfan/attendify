<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Data skenario untuk keperluan demo.
 *
 * Siswa NIS 24023 SENGAJA tidak diberi presensi hari ini agar alur
 * "Belum Absen -> Ambil Presensi (GPS + selfie) -> Hadir" bisa didemokan live.
 *
 * Jalankan setelah DatabaseSeeder:
 *   php artisan db:seed --class=DemoScenarioSeeder --force
 */
class DemoScenarioSeeder extends Seeder
{
    private const LOKASI = '-7.015034174093186,110.38090512447532';
    private const FOTO = 'demo-selfie.png'; // placeholder selfie hasil presensi live 24023

    public function run(): void
    {
        $ids = DB::table('siswa')->whereIn('nis', ['24023', '24033', '24042', '24019'])
            ->pluck('siswa_id', 'nis');

        foreach ($ids as $nis => $sid) {
            $nis = (string) $nis; // pluck() meng-cast kunci numerik menjadi int
            // Riwayat 20-26 November 2026
            foreach (range(20, 26) as $day) {
                $tanggal = sprintf('2026-11-%02d', $day);
                $status = 'hadir';
                $jamIn = sprintf('06:%02d:00', 48 + ($day % 10)); // tepat waktu (batas 07:00)
                $jamOut = sprintf('15:%02d:00', ($day * 3) % 12);

                if ($day === 22 && $nis === '24023') {
                    $status = 'terlambat';
                    $jamIn = '07:12:00';
                }
                if ($day === 23 && $nis === '24033') {
                    $status = 'terlambat';
                    $jamIn = '07:52:00';
                }
                if ($day === 24 && $nis === '24019') {
                    $status = 'alpha';
                    $jamIn = null;
                    $jamOut = null;
                }
                if ($day === 25 && in_array($nis, ['24033', '24042'], true)) {
                    $status = $nis === '24033' ? 'izin' : 'sakit';
                    $jamIn = null;
                    $jamOut = null;
                    $this->izin($ids, $nis, $tanggal, $status, 'disetujui',
                        $nis === '24033' ? 'Acara keluarga' : 'Sakit, izin dokter');
                }
                if ($day === 26 && $nis === '24042') {
                    $status = 'terlambat';
                    $jamIn = '07:48:00';
                }

                $this->presensi($sid, $tanggal, $jamIn, $jamOut, $status);
            }
        }

        // Hari ini (27 November 2026): 24023 sengaja kosong.
        $this->presensi($ids['24033'], '2026-11-27', '06:58:00', '15:02:00', 'hadir');
        $this->presensi($ids['24042'], '2026-11-27', '07:45:00', null, 'terlambat');

        // Satu izin pending untuk didemokan persetujuan 1-klik.
        $this->izin($ids, '24019', '2026-11-27', 'izin', 'pending', 'Keperluan keluarga');
        // Satu izin ditolak sebagai variasi status.
        $this->izin($ids, '24042', '2026-11-24', 'izin', 'ditolak', 'Tidak ada keterangan');

        $this->command?->info('Skenario demo siap: 24023 sengaja Belum Absen; 1 izin pending menunggu persetujuan.');
    }

    private function presensi(int $sid, string $tanggal, ?string $jamIn, ?string $jamOut, string $status): void
    {
        DB::table('presensi')->updateOrInsert(
            ['siswa_id' => $sid, 'tgl_presensi' => $tanggal],
            [
                'jam_in' => $jamIn,
                'jam_out' => $jamOut,
                'lokasi_in' => $jamIn ? self::LOKASI : null,
                'lokasi_out' => $jamOut ? self::LOKASI : null,
                'foto_in' => $jamIn ? self::FOTO : null,
                'foto_out' => $jamOut ? self::FOTO : null,
                'status' => $status,
            ]
        );
    }

    private function izin($ids, string $nis, string $tanggal, string $status, string $approved, string $keterangan): void
    {
        DB::table('izin')->updateOrInsert(
            ['siswa_id' => $ids[$nis], 'tgl_izin' => $tanggal],
            [
                'keterangan' => $keterangan,
                'status' => $status,
                'status_approved' => $approved,
            ]
        );
    }
}
