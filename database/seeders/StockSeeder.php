<?php

namespace Database\Seeders;

use App\Models\Stock;
use Illuminate\Database\Seeder;

/**
 * Hanya data master emiten (10 Nov 2021 s.d. 28 Des 2026, 1.232 observasi
 * per emiten). Metrik, prediksi, dan harga TIDAK di-seed: isi lewat
 * `php artisan lstm:import-results` lalu `php artisan lstm:import-ohlcv`.
 */
class StockSeeder extends Seeder
{
    public function run(): void
    {
        $stocks = [
            ['BBCA', 'PT Bank Central Asia Tbk'],
            ['BBRI', 'PT Bank Rakyat Indonesia (Persero) Tbk'],
            ['BMRI', 'PT Bank Mandiri (Persero) Tbk'],
            ['BBNI', 'PT Bank Negara Indonesia (Persero) Tbk'],
        ];

        foreach ($stocks as [$ticker, $name]) {
            Stock::updateOrCreate(['ticker' => $ticker], [
                'name' => $name,
                'data_start_date' => '2021-11-10',
                'data_end_date' => '2026-12-28',
                'total_observations' => 1232,
            ]);
        }
    }
}
