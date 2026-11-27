<?php

namespace App\Support;

use App\Models\Guru;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DemoDataset
{
    public const ANGKATAN = [
        22 => 'Angkatan 2022',
        23 => 'Angkatan 2023',
        24 => 'Angkatan 2024',
    ];

    public const PRIMARY_NIS = '24023';
    public const ADMIN_USERNAME = 'admin1';
    public const ADMIN_NAMA = 'Admin Kelompok 9';
    public const GURU_USERNAME = 'guru1';
    public const GURU_NAMA = 'Guru Kelompok 9';

    public const SISWA = [
        ['nis' => '24023', 'nama_lengkap' => 'M Irfan Al Hakim', 'kelas' => 'X', 'angkatan_id' => 24, 'no_hp' => '081200000001'],
        ['nis' => '24033', 'nama_lengkap' => 'Isa Fitri Ulul Firdaus', 'kelas' => 'X', 'angkatan_id' => 24, 'no_hp' => '081200000002'],
        ['nis' => '24042', 'nama_lengkap' => 'Febriana Dwi Rahayu', 'kelas' => 'X', 'angkatan_id' => 24, 'no_hp' => '081200000003'],
        ['nis' => '24019', 'nama_lengkap' => 'Riski Cahya Alfiansyah', 'kelas' => 'X', 'angkatan_id' => 24, 'no_hp' => '081200000004'],
    ];

    public static function studentUsername(string $namaLengkap): string
    {
        return strtolower(str_replace(' ', '', $namaLengkap));
    }

    /**
     * Kembalikan dataset demo (angkatan, admin1, guru1, dan 4 siswa seeder)
     * ke kondisi awal tanpa menghapus baris milik data non-demo.
     */
    public static function reset(): array
    {
        $filesToDelete = [];

        $summary = DB::transaction(function () use (&$filesToDelete) {
            foreach (self::ANGKATAN as $id => $nama) {
                DB::table('angkatan')->updateOrInsert(
                    ['angkatan_id' => $id],
                    ['nama_angkatan' => $nama]
                );
            }

            $passwordSiswa = Hash::make('password1');
            $passwordAdmin = Hash::make('admin123');

            // Admin demo
            DB::table('user')->updateOrInsert(
                ['username' => self::ADMIN_USERNAME],
                [
                    'nama_lengkap' => self::ADMIN_NAMA,
                    'password' => $passwordAdmin,
                    'role' => 'Admin',
                    'remember_token' => null,
                ]
            );

            // Guru demo
            DB::table('user')->updateOrInsert(
                ['username' => self::GURU_USERNAME],
                ['password' => $passwordSiswa, 'role' => 'Guru', 'remember_token' => null]
            );
            $guruUserId = DB::table('user')->where('username', self::GURU_USERNAME)->value('user_id');

            DB::table('guru')->updateOrInsert(
                ['user_id' => $guruUserId],
                [
                    'nama_lengkap' => self::GURU_NAMA,
                    'no_hp' => '081200000005',
                    'email' => 'guru.contoh@example.com',
                ]
            );

            // 4 siswa demo beserta pembersihan presensi/izin khusus siswa demo
            $demoSiswaIds = [];

            foreach (self::SISWA as $s) {
                $defaultUsername = self::studentUsername($s['nama_lengkap']);
                $existingSiswa = DB::table('siswa')->where('nis', $s['nis'])->first();

                if ($existingSiswa) {
                    if (!empty($existingSiswa->foto)) {
                        $filesToDelete[] = 'public/uploads/siswa/' . $existingSiswa->foto;
                    }

                    DB::table('user')->where('user_id', $existingSiswa->user_id)->update([
                        'username' => $defaultUsername,
                        'password' => $passwordSiswa,
                        'role' => 'Siswa',
                        'remember_token' => null,
                    ]);

                    DB::table('siswa')->where('siswa_id', $existingSiswa->siswa_id)->update([
                        'nama_lengkap' => $s['nama_lengkap'],
                        'kelas' => $s['kelas'],
                        'angkatan_id' => $s['angkatan_id'],
                        'no_hp' => $s['no_hp'],
                        'foto' => null,
                        'alamat' => null,
                        'tanggal_lahir' => null,
                    ]);

                    $demoSiswaIds[] = $existingSiswa->siswa_id;
                    continue;
                }

                // Jika baris siswa sempat dihapus saat demo (atau seed awal dari nol)
                $orphanUser = DB::table('user')->where('username', $defaultUsername)->first();
                if ($orphanUser) {
                    DB::table('user')->where('user_id', $orphanUser->user_id)->update([
                        'password' => $passwordSiswa,
                        'role' => 'Siswa',
                        'remember_token' => null,
                    ]);
                    $userId = $orphanUser->user_id;
                } else {
                    $userId = DB::table('user')->insertGetId([
                        'username' => $defaultUsername,
                        'password' => $passwordSiswa,
                        'role' => 'Siswa',
                    ]);
                }

                $siswaId = DB::table('siswa')->insertGetId([
                    'user_id' => $userId,
                    'nis' => $s['nis'],
                    'nama_lengkap' => $s['nama_lengkap'],
                    'kelas' => $s['kelas'],
                    'angkatan_id' => $s['angkatan_id'],
                    'no_hp' => $s['no_hp'],
                ]);

                $demoSiswaIds[] = $siswaId;
            }

            $presensiDeleted = 0;
            $izinDeleted = 0;

            if (!empty($demoSiswaIds)) {
                $demoPresensi = DB::table('presensi')
                    ->whereIn('siswa_id', $demoSiswaIds)
                    ->get(['foto_in', 'foto_out']);

                foreach ($demoPresensi as $p) {
                    if (!empty($p->foto_in)) {
                        $filesToDelete[] = 'public/uploads/absensi/' . $p->foto_in;
                    }
                    if (!empty($p->foto_out)) {
                        $filesToDelete[] = 'public/uploads/absensi/' . $p->foto_out;
                    }
                }

                $presensiDeleted = DB::table('presensi')->whereIn('siswa_id', $demoSiswaIds)->delete();
                $izinDeleted = DB::table('izin')->whereIn('siswa_id', $demoSiswaIds)->delete();
            }

            return [
                'siswa_restored' => count($demoSiswaIds),
                'presensi_cleared' => $presensiDeleted,
                'izin_cleared' => $izinDeleted,
            ];
        });

        foreach (array_unique($filesToDelete) as $path) {
            Storage::delete($path);
        }

        return $summary;
    }

    public static function findDemoUser(string $roleKey): ?User
    {
        return match ($roleKey) {
            'siswa' => Siswa::where('nis', self::PRIMARY_NIS)->first()?->user
                ?? User::where('role', 'Siswa')->first(),
            'guru' => User::where('username', self::GURU_USERNAME)->where('role', 'Guru')->first()
                ?? Guru::first()?->user,
            'admin' => User::where('username', self::ADMIN_USERNAME)->where('role', 'Admin')->first()
                ?? User::where('role', 'Admin')->first(),
            default => null,
        };
    }
}
