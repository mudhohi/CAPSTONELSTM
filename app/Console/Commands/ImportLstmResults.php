<?php

namespace App\Console\Commands;

use App\Console\Concerns\ReadsCsv;
use App\Models\Prediction;
use App\Models\PreTrainedModel;
use App\Models\Stock;
use App\Services\PredictionService;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

/**
 * Pasang hasil notebook (Multivariat BiLSTM) ke database: satu model per emiten, metrik, dan prediksi holdout.
 *
 *   php artisan lstm:import-results --dry-run   (baca + validasi, lalu batalkan semua perubahan)
 *   php artisan lstm:import-results             (simpan)
 *
 * Sumber, semuanya relatif terhadap --dir:
 *   models/model_{T}.keras, scaler_{T}.pkl, metadata_{T}.json   (lookback dibaca dari metadata)
 *   data/validation_summary.csv                                 (metrik walk-forward)
 *   data/final_holdout_results.csv                              (metrik holdout)
 *   data/predictions_{T}.csv                                    (prediksi holdout)
 *
 * Model lama milik emiten tersebut (lookback lain) beserta prediksinya DIHAPUS.
 */
class ImportLstmResults extends Command
{
    use ReadsCsv;

    protected $signature = 'lstm:import-results
                            {--dir=ml_services : Folder ML, relatif terhadap root proyek}
                            {--dry-run : Hanya validasi, tidak menyimpan apa pun}';

    protected $description = 'Impor model, metrik evaluasi, dan prediksi holdout dari hasil notebook';

    private const TICKERS = ['BBCA', 'BBNI', 'BBRI', 'BMRI'];

    /** Jumlah fold walk-forward expanding-window pada notebook. */
    private const WFV_FOLDS = 3;

    private const F_METRIC = [
        'ticker'   => ['ticker'],
        'lookback' => ['lookback'],
        'mae'      => ['mae_mean', 'mae'],
        'rmse'     => ['rmse_mean', 'rmse'],
        'mape'     => ['mape_mean', 'mape'],   // sudah dalam persen
        'model'    => ['model'],               // hanya ada di final_holdout_results.csv
    ];

    private const F_PRED = [
        'date'   => ['date'],
        'actual' => ['actual_close'],
        'pred'   => ['predicted_close'],
    ];

    public function handle(PredictionService $predictions): int
    {
        $dirName = trim($this->option('dir'), '/\\');
        $dir = base_path($dirName);
        $report = [];
        $stocks = [];

        DB::beginTransaction();
        try {
            foreach (self::TICKERS as $ticker) {
                $stock = Stock::where('ticker', $ticker)->first()
                    ?? throw new RuntimeException("Saham {$ticker} belum ada. Jalankan: php artisan db:seed --class=StockSeeder");

                $meta = $this->metadata($dir, $ticker);
                $model = $this->registerModel($stock, $dirName, (int) $meta['lookback']);
                $this->applyMetrics("{$dir}/data/validation_summary.csv", $model, $ticker, 'wfv');
                $this->applyMetrics("{$dir}/data/final_holdout_results.csv", $model, $ticker, 'holdout');
                $count = $this->loadPredictions("{$dir}/data/predictions_{$ticker}.csv", $model, $meta);

                $stocks[] = $stock;
                $report[] = [
                    $ticker, $model->lookback_window, $model->wfv_mae, $model->wfv_rmse, $model->wfv_mape,
                    $model->holdout_mae, $model->holdout_rmse, $model->holdout_mape, $count,
                ];
            }

            if ($this->option('dry-run')) {
                DB::rollBack();
                $this->warn('DRY RUN: semua perubahan dibatalkan. Jalankan tanpa --dry-run untuk menyimpan.');
            } else {
                DB::commit();
                array_map($predictions->forgetForecasts(...), $stocks);   // proyeksi lama di cache tidak berlaku lagi
                $this->info('Impor selesai.');
            }
        } catch (Throwable $e) {
            DB::rollBack();
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        $this->table(
            ['Saham', 'Lookback', 'MAE WFV', 'RMSE WFV', 'MAPE WFV %', 'MAE holdout', 'RMSE holdout', 'MAPE holdout %', 'Prediksi'],
            $report
        );

        return self::SUCCESS;
    }

    private function metadata(string $dir, string $ticker): array
    {
        foreach (["model_{$ticker}.keras", "scaler_{$ticker}.pkl", "metadata_{$ticker}.json"] as $file) {
            if (! is_file("{$dir}/models/{$file}")) {
                throw new RuntimeException("Artefak tidak ditemukan: {$dir}/models/{$file}");
            }
        }

        $meta = json_decode(file_get_contents("{$dir}/models/metadata_{$ticker}.json"), true);
        if (! isset($meta['lookback'], $meta['holdout_start'], $meta['holdout_end'], $meta['holdout_days'])) {
            throw new RuntimeException("metadata_{$ticker}.json tidak lengkap (lookback/holdout_*).");
        }

        return $meta;
    }

    private function registerModel(Stock $stock, string $dirName, int $lookback): PreTrainedModel
    {
        $relative = "{$dirName}/models/model_{$stock->ticker}.keras";   // relatif terhadap root proyek; dibaca main.py

        $model = PreTrainedModel::updateOrCreate(
            ['stock_id' => $stock->id, 'lookback_window' => $lookback],
            [
                'file_path'     => $relative,
                'file_format'   => 'keras',
                'model_type'    => 'price_scaled',
                'is_active'     => true,
                'is_transfer'   => false,
                'base_model_id' => null,
                'wfv_folds'     => self::WFV_FOLDS,
                'trained_at'    => Carbon::createFromTimestamp(filemtime(base_path($relative))),
            ]
        );

        $old = PreTrainedModel::where('stock_id', $stock->id)->whereKeyNot($model->id)->pluck('id');
        Prediction::whereIn('pre_trained_model_id', $old)->delete();
        PreTrainedModel::whereKey($old)->delete();

        return $model;
    }

    /** Ambil baris BiLSTM untuk emiten + lookback model (baris "Naive" dan "mentah" dilewati). */
    private function applyMetrics(string $file, PreTrainedModel $model, string $ticker, string $prefix): void
    {
        [$rows] = $this->readCsv($file, self::F_METRIC, ['ticker', 'lookback', 'mae', 'rmse', 'mape']);

        $hit = array_values(array_filter($rows, fn ($r) => $this->ticker($r['ticker']) === $ticker
            && (int) $r['lookback'] === $model->lookback_window
            && ! Str::contains(Str::lower($r['model'] ?? ''), ['naive', 'mentah'])));

        if (count($hit) !== 1) {
            throw new RuntimeException(basename($file) . ": diharapkan 1 baris untuk {$ticker} lookback {$model->lookback_window}, ada " . count($hit) . '.');
        }

        $model->update([
            "{$prefix}_mae"  => round($this->num($hit[0]['mae']), 4),
            "{$prefix}_rmse" => round($this->num($hit[0]['rmse']), 4),
            "{$prefix}_mape" => round($this->num($hit[0]['mape']), 4),
        ]);
    }

    private function loadPredictions(string $file, PreTrainedModel $model, array $meta): int
    {
        [$rows] = $this->readCsv($file, self::F_PRED, ['date', 'actual', 'pred']);

        $first = $rows[0]['date'] ?? null;
        $last = $rows ? $rows[array_key_last($rows)]['date'] : null;
        if (count($rows) !== (int) $meta['holdout_days'] || $first !== $meta['holdout_start'] || $last !== $meta['holdout_end']) {
            throw new RuntimeException(basename($file) . ': tidak cocok dengan metadata model (' . count($rows) . " baris, {$first} s.d. {$last}).");
        }

        $now = now();
        $batch = array_map(function (array $r) use ($model, $now) {
            $actual = $this->num($r['actual']);
            $predicted = $this->num($r['pred']);
            $abs = abs($actual - $predicted);

            return [
                'pre_trained_model_id' => $model->id,
                'stock_id'             => $model->stock_id,
                'date'                 => $r['date'],
                'phase'                => 'holdout',
                'fold'                 => null,
                'actual_price'         => round($actual, 2),
                'predicted_price'      => round($predicted, 2),
                'abs_error'            => round($abs, 4),
                'pct_error'            => $actual != 0.0 ? round($abs / abs($actual) * 100, 4) : null,
                'created_at'           => $now,
                'updated_at'           => $now,
            ];
        }, $rows);

        $model->predictions()->delete();   // impor ulang aman
        foreach (array_chunk($batch, 100) as $chunk) {
            Prediction::insert($chunk);
        }

        return count($batch);
    }
}
