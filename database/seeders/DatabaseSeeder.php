<?php

namespace Database\Seeders;

use App\Support\DemoDataset;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DemoDataset::reset();

        $this->command?->info('Seeder dummy selesai. Akun: admin1 (admin123), guru1 (password1), siswa NIS 24023/24033/24042/24019 (password1) - anggota Kelompok 9.');
    }
}
