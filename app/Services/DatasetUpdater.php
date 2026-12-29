<?php

namespace App\Services;

use App\Models\Stock;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Memperbarui data harga emiten. Dipakai halaman Kelola dataset dan perintah `php artisan data:perbarui`
 * supaya keduanya menempuh langkah yang sama: tarik data -> simpan -> buang cache proyeksi -> nilai prediksi baru.
 */
class DatasetUpdater
{
    public function __construct(private YfinanceClient $yf, private PredictionService $predictions) {}

    /**
     * Tarik harga final terbaru dari Yahoo Finance. Mundur 7 hari dari data terakhir agar revisi ikut terkoreksi.
     *
     * @return array{new:int, updated:int, changed:int, agg:object, predictions:?int}
     *
     * @throws RuntimeException bila layanan Python atau Yahoo Finance gagal.
     */
    public function refresh(Stock $stock): array
    {
        $today = now(YfinanceClient::MARKET_TIMEZONE)->toDateString();
        $start = $stock->data_end_date
            ? $stock->data_end_date->copy()->subDays(7)->toDateString()
            : now()->subYears(3)->toDateString();

        $fetched = $this->yf->fetch("{$stock->ticker}.JK", $start, $today);

        $summary = DB::transaction(fn () => $this->store($stock, $fetched['rows']));
        $summary['predictions'] = $this->afterPriceChange($stock);

        return $summary;
    }

    /**
     * Simpan (upsert) baris harga lalu perbarui ringkasan emiten. Panggil di dalam transaksi.
     *
     * @return array{new:int, updated:int, changed:int, agg:object} changed = tanggal lama yang berubah >1%
     */
    public function store(Stock $stock, array $rows): array
    {
        $existing = [];
        foreach (array_chunk(array_keys($rows), 500) as $chunk) {
            $existing += DB::table('stock_prices')->where('stock_id', $stock->id)->whereIn('date', $chunk)->pluck('close', 'date')->all();
        }

        $changed = 0;
        foreach ($existing as $date => $old) {
            if ($old > 0 && abs($rows[$date]['close'] - $old) / $old > 0.01) $changed++;
        }

        $now = now();
        $batch = [];
        foreach ($rows as $date => $r) {
            $batch[] = ['stock_id' => $stock->id, 'date' => $date] + $r + ['created_at' => $now, 'updated_at' => $now];
        }
        foreach (array_chunk($batch, 150) as $chunk) {
            DB::table('stock_prices')->upsert($chunk, ['stock_id', 'date'], ['open', 'high', 'low', 'close', 'volume', 'updated_at']);
        }

        $agg = DB::table('stock_prices')->where('stock_id', $stock->id)
            ->selectRaw('MIN(date) as d1, MAX(date) as d2, COUNT(*) as n')->first();
        $stock->update(['data_start_date' => $agg->d1, 'data_end_date' => $agg->d2, 'total_observations' => $agg->n]);

        return ['new' => count($rows) - count($existing), 'updated' => count($existing), 'changed' => $changed, 'agg' => $agg];
    }

    /**
     * Setelah harga berubah: buang cache proyeksi dan nilai ulang hari-hari di luar periode holdout.
     *
     * @return int|null jumlah hari yang dinilai; null bila layanan Python gagal.
     */
    public function afterPriceChange(Stock $stock): ?int
    {
        $this->predictions->forgetForecasts($stock);

        $total = 0;
        foreach ($stock->models()->where('is_active', true)->get() as $model) {
            $count = $this->predictions->syncNewPredictions($model);
            if ($count === null) {
                return null;
            }
            $total += $count;
        }

        return $total;
    }
}
