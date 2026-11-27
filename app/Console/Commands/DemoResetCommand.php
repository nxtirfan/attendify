<?php

namespace App\Console\Commands;

use App\Support\DemoDataset;
use Illuminate\Console\Command;

class DemoResetCommand extends Command
{
    protected $signature = 'demo:reset';

    protected $description = 'Mengembalikan dataset demo (admin1, guru1, dan siswa seeder) ke kondisi awal tanpa menghapus data non-demo';

    public function handle(): int
    {
        $summary = DemoDataset::reset();

        $this->info(sprintf(
            'Dataset demo dikembalikan (%d siswa demo dipulihkan, %d presensi & %d izin demo dibersihkan). Data di luar dataset demo tetap dipertahankan.',
            $summary['siswa_restored'],
            $summary['presensi_cleared'],
            $summary['izin_cleared']
        ));

        return self::SUCCESS;
    }
}
