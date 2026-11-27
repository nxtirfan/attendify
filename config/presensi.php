<?php

return [
    'sekolah_lat' => (float) env('PRESENSI_SEKOLAH_LAT', -7.015034174093186),
    'sekolah_lng' => (float) env('PRESENSI_SEKOLAH_LNG', 110.38090512447532),
    'radius_m' => (int) env('PRESENSI_RADIUS_M', 100),
    'jam_masuk' => env('PRESENSI_JAM_MASUK', '07:00:00'),
];
