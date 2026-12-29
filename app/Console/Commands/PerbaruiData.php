<?php

namespace App\Console\Commands;

use App\Models\Stock;
use App\Services\DatasetUpdater;
use Illuminate\Console\Command;
use RuntimeException;

/**
 * Data terbaru untuk demo/seminar (layanan FastAPI harus berjalan):
 *   php artisan data:perbarui                tarik harga final terbaru, lalu perbarui evaluasi prediksi
 *   php artisan data:perbarui --tanpa-unduh  hitung ulang evaluasi dari data yang sudah ada (tanpa internet)
 */
class PerbaruiData extends Command
{
    protected $signature = 'data:perbarui {--tanpa-unduh : Tidak menarik data baru, hanya menghitung ulang evaluasi prediksi}';

    protected $description = 'Tarik harga penutupan final terbaru dan perbarui evaluasi prediksi';

    public function handle(DatasetUpdater $updater): int
    {
        $report = [];
        $failed = false;

        foreach (Stock::has('prices')->orderBy('ticker')->get() as $stock) {
            $new = '-';
            try {
                if ($this->option('tanpa-unduh')) {
                    $evaluated = $updater->afterPriceChange($stock);
                } else {
                    $summary = $updater->refresh($stock);
                    $new = $summary['new'];
                    $evaluated = $summary['predictions'];
                }
            } catch (RuntimeException $e) {
                $this->error("{$stock->ticker}: {$e->getMessage()}");
                $failed = true;

                continue;
            }

            $failed = $failed || $evaluated === null;
            $report[] = [$stock->ticker, $new, $stock->data_end_date?->toDateString(), $evaluated ?? 'GAGAL (layanan Python)'];
        }

        $this->table(['Saham', 'Baris baru', 'Data sampai', 'Hari dinilai setelah holdout'], $report);

        return $failed ? self::FAILURE : self::SUCCESS;
    }
}
