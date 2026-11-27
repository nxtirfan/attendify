<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    private function namaBulan(): array
    {
        return [
            '',
            'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember',
        ];
    }

    public function index()
    {
        $hariini = date('Y-m-d');
        $bulanini = (int) date('m');
        $tahunini = (int) date('Y');
        $siswa_id = Auth::user()->siswa->siswa_id;
        $jamMasukBatas = config('presensi.jam_masuk', '07:00:00');

        $presensitoday = DB::table('presensi')
            ->where('siswa_id', $siswa_id)
            ->where('tgl_presensi', $hariini)
            ->first();

        $historibulanini = DB::table('presensi')
            ->where('siswa_id', $siswa_id)
            ->whereMonth('tgl_presensi', $bulanini)
            ->whereYear('tgl_presensi', $tahunini)
            ->orderByDesc('tgl_presensi')
            ->get();

        $rekappresensi = DB::table('presensi')
            ->selectRaw("IFNULL(SUM(IF(status = 'hadir', 1, 0)), 0) as jmlhadir, IFNULL(SUM(IF(status = 'terlambat', 1, 0)), 0) as jmlterlambat")
            ->where('siswa_id', $siswa_id)
            ->whereIn('status', ['hadir', 'terlambat'])
            ->whereMonth('tgl_presensi', $bulanini)
            ->whereYear('tgl_presensi', $tahunini)
            ->first();

        $leaderboard = DB::table('siswa')
            ->leftJoin('presensi', function ($join) use ($hariini) {
                $join->on('presensi.siswa_id', '=', 'siswa.siswa_id')
                    ->where('presensi.tgl_presensi', '=', $hariini);
            })
            ->select(
                'presensi.presensi_id',
                'presensi.jam_in',
                'presensi.status',
                'siswa.siswa_id',
                'siswa.nis',
                'siswa.nama_lengkap',
                'siswa.kelas',
                'siswa.foto'
            )
            ->orderByRaw('presensi.jam_in IS NULL, presensi.jam_in ASC')
            ->get();

        $namabulan = $this->namaBulan();

        $rekapizin = DB::table('izin')
            ->selectRaw('IFNULL(SUM(IF(status="izin",1,0)), 0) as jmlizin, IFNULL(SUM(IF(status="sakit",1,0)), 0) as jmlsakit')
            ->where('siswa_id', $siswa_id)
            ->whereMonth('tgl_izin', $bulanini)
            ->whereYear('tgl_izin', $tahunini)
            ->where('status_approved', 'disetujui')
            ->first();

        return view('dashboard.dashboardhome', [
            'hariini' => $hariini,
            'presensitoday' => $presensitoday,
            'historibulanini' => $historibulanini,
            'namabulan' => $namabulan,
            'bulanini' => $bulanini,
            'tahunini' => $tahunini,
            'rekappresensi' => $rekappresensi,
            'leaderboard' => $leaderboard,
            'rekapizin' => $rekapizin,
            'sekolah_lat' => config('presensi.sekolah_lat'),
            'sekolah_lng' => config('presensi.sekolah_lng'),
            'radius_m' => config('presensi.radius_m'),
        ]);
    }

    public function admin()
    {
        return view('dashboard.panel', $this->buildPanelDashboardData(false));
    }

    public function guru()
    {
        return view('dashboard.panel', $this->buildPanelDashboardData(true));
    }

    private function buildPanelDashboardData(bool $isGuru): array
    {
        $hariini = date('Y-m-d');
        $jamMasukBatas = config('presensi.jam_masuk', '07:00:00');
        $totalSiswa = DB::table('siswa')->count();

        $rekappresensi = DB::table('presensi')
            ->selectRaw('COUNT(siswa_id) as jmlhadir, IFNULL(SUM(IF(jam_in > ?, 1, 0)), 0) as jmlterlambat', [$jamMasukBatas])
            ->where('tgl_presensi', $hariini)
            ->whereIn('status', ['hadir', 'terlambat'])
            ->first();

        $rekapizin = DB::table('izin')
            ->selectRaw('IFNULL(SUM(IF(status="izin",1,0)), 0) as jmlizin, IFNULL(SUM(IF(status="sakit",1,0)), 0) as jmlsakit')
            ->where('tgl_izin', $hariini)
            ->where('status_approved', 'disetujui')
            ->first();

        $izinPendingQuery = DB::table('izin')
            ->join('siswa', 'izin.siswa_id', '=', 'siswa.siswa_id')
            ->leftJoin('angkatan', 'siswa.angkatan_id', '=', 'angkatan.angkatan_id')
            ->select(
                'izin.izin_id',
                'izin.tgl_izin',
                'izin.status',
                'izin.keterangan',
                'siswa.nis',
                'siswa.nama_lengkap',
                'siswa.kelas',
                'angkatan.nama_angkatan'
            )
            ->where('izin.status_approved', 'pending')
            ->orderBy('izin.tgl_izin', 'asc');

        $totalIzinPending = (clone $izinPendingQuery)->count();
        $izinPending = $izinPendingQuery->limit(8)->get();

        $sudahPresensiIds = DB::table('presensi')
            ->where('tgl_presensi', $hariini)
            ->whereNotNull('jam_in')
            ->pluck('siswa_id');

        $izinDisetujuiIds = DB::table('izin')
            ->where('tgl_izin', $hariini)
            ->where('status_approved', 'disetujui')
            ->pluck('siswa_id');

        $sudahTercatatIds = $sudahPresensiIds->merge($izinDisetujuiIds)->unique()->values();

        $belumAbsen = DB::table('siswa')
            ->leftJoin('angkatan', 'siswa.angkatan_id', '=', 'angkatan.angkatan_id')
            ->select('siswa.siswa_id', 'siswa.nis', 'siswa.nama_lengkap', 'siswa.kelas', 'siswa.foto', 'angkatan.nama_angkatan')
            ->whereNotIn('siswa.siswa_id', $sudahTercatatIds)
            ->orderBy('siswa.nama_lengkap')
            ->get();

        $startDate = date('Y-m-d', strtotime('-6 days'));
        $rawMingguan = DB::table('presensi')
            ->selectRaw("tgl_presensi,
                SUM(IF(status = 'hadir', 1, 0)) as tepat_waktu,
                SUM(IF(status = 'terlambat', 1, 0)) as terlambat,
                SUM(IF(status IN ('izin', 'sakit'), 1, 0)) as izin_sakit")
            ->whereBetween('tgl_presensi', [$startDate, $hariini])
            ->groupBy('tgl_presensi')
            ->get()
            ->keyBy('tgl_presensi');

        $rawIzinMingguan = DB::table('izin')
            ->selectRaw('tgl_izin, COUNT(*) as jml')
            ->whereBetween('tgl_izin', [$startDate, $hariini])
            ->where('status_approved', 'disetujui')
            ->groupBy('tgl_izin')
            ->get()
            ->keyBy('tgl_izin');

        $hariMap = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        $trenMingguan = [];
        for ($i = 6; $i >= 0; $i--) {
            $ts = strtotime("-{$i} days");
            $tgl = date('Y-m-d', $ts);
            $row = $rawMingguan->get($tgl);
            $tepatWaktu = $row ? (int) $row->tepat_waktu : 0;
            $terlambat = $row ? (int) $row->terlambat : 0;
            $izinDariPresensi = $row ? (int) $row->izin_sakit : 0;
            $izinDariTabel = $rawIzinMingguan->get($tgl) ? (int) $rawIzinMingguan->get($tgl)->jml : 0;
            $izinSakit = max($izinDariPresensi, $izinDariTabel);
            $totalHadir = $tepatWaktu + $terlambat;

            $trenMingguan[] = [
                'tanggal' => $tgl,
                'hari' => $hariMap[(int) date('w', $ts)],
                'tgl_singkat' => date('d/m', $ts),
                'tepat_waktu' => $tepatWaktu,
                'terlambat' => $terlambat,
                'hadir' => $totalHadir,
                'izinsakit' => $izinSakit,
            ];
        }

        return [
            'isGuru' => $isGuru,
            'hariini' => $hariini,
            'totalSiswa' => $totalSiswa,
            'rekappresensi' => $rekappresensi,
            'rekapizin' => $rekapizin,
            'izinPending' => $izinPending,
            'totalIzinPending' => $totalIzinPending,
            'belumAbsen' => $belumAbsen,
            'trenMingguan' => $trenMingguan,
            'panel' => [
                'isGuru' => $isGuru,
                'dashboardUrl' => $isGuru ? '/guru' : '/admin',
                'monitoringUrl' => $isGuru ? '/monitoringguru' : '/monitoring',
                'izinSakitUrl' => $isGuru ? '/izinsakitguru' : '/izinsakit',
                'approveIzinUrl' => $isGuru ? '/presensi/approveizinsakitguru' : '/presensi/approveizinsakit',
            ],
        ];
    }
}
