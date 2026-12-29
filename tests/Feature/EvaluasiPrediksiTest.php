<?php

namespace Tests\Feature;

use App\Livewire\StockPrediction;
use App\Models\PreTrainedModel;
use App\Models\Stock;
use App\Models\User;
use App\Services\PredictionService;
use App\Services\YfinanceClient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class EvaluasiPrediksiTest extends TestCase
{
    use RefreshDatabase;

    /** BBCA dengan satu harga, model aktif, dan satu baris holdout "dari Colab" (prediksi 101). */
    private function modelBbca(): PreTrainedModel
    {
        $stock = Stock::create(['ticker' => 'BBCA', 'name' => 'PT Bank Central Asia Tbk']);
        $stock->prices()->create(['date' => '2026-11-06', 'open' => 100, 'high' => 100, 'low' => 100, 'close' => 100, 'volume' => 1]);
        $model = $stock->models()->create(['lookback_window' => 42, 'file_path' => 'ml_services/models/model_BBCA.keras', 'is_active' => true]);
        $model->predictions()->create([
            'stock_id' => $stock->id, 'date' => '2026-11-06', 'phase' => 'holdout', 'actual_price' => 100, 'predicted_price' => 101,
        ]);

        return $model;
    }

    private function admin(string $role = 'administrator'): User
    {
        return User::factory()->create(['role' => $role]);
    }

    public function test_tanggal_baru_dinilai_tanpa_menimpa_hasil_holdout(): void
    {
        $model = $this->modelBbca();
        Http::fake(['*/evaluate*' => Http::response(['predictions' => [
            ['date' => '2026-11-06', 'actual_price' => 100, 'predicted_price' => 50],   // bukan tanggal baru: diabaikan
            ['date' => '2026-11-09', 'actual_price' => 200, 'predicted_price' => 196],
        ]])]);

        $service = app(PredictionService::class);
        $this->assertSame(1, $service->syncNewPredictions($model));
        $this->assertSame(1, $service->syncNewPredictions($model), 'menjalankan ulang tidak menggandakan baris');

        Http::assertSent(fn ($request) => $request['since'] === '2026-11-06');
        $this->assertSame(2, $model->predictions()->count());
        $this->assertEquals(101, $model->predictions()->where('phase', 'holdout')->value('predicted_price'));

        $newest = $service->evaluation($model->stock, 42)->first();
        $this->assertSame('2026-11-09', $newest['date']);
        $this->assertEqualsWithDelta(98.0, $newest['accuracy'], 0.001);
    }

    public function test_layanan_python_gagal_tidak_menghapus_evaluasi_lama(): void
    {
        $model = $this->modelBbca();
        $model->predictions()->create([
            'stock_id' => $model->stock_id, 'date' => '2026-11-09', 'phase' => 'forecast', 'actual_price' => 200, 'predicted_price' => 196,
        ]);
        Http::fake(['*' => Http::response([], 500)]);

        $this->assertNull(app(PredictionService::class)->syncNewPredictions($model));
        $this->assertSame(2, $model->predictions()->count());
    }

    public function test_harga_hari_berjalan_baru_disimpan_setelah_bursa_tutup(): void
    {
        $row = fn ($date) => ['date' => $date, 'open' => 10, 'high' => 10, 'low' => 10, 'close' => 10, 'volume' => 1];
        Http::fake(['*/fetch-ohlcv*' => Http::response(['ticker_clean' => 'BBCA', 'rows' => [$row('2026-12-23'), $row('2026-12-28')]])]);

        Carbon::setTestNow(Carbon::parse('2026-12-28 10:00', 'Asia/Jakarta'));
        $this->assertSame(['2026-12-23'], array_keys((new YfinanceClient)->fetch('BBCA.JK', '2026-12-20', '2026-12-28')['rows']));

        Carbon::setTestNow(Carbon::parse('2026-12-28 17:30', 'Asia/Jakarta'));
        $this->assertSame(['2026-12-23', '2026-12-28'], array_keys((new YfinanceClient)->fetch('BBCA.JK', '2026-12-20', '2026-12-28')['rows']));
    }

    public function test_perbarui_semua_data_khusus_admin_dan_melaporkan_kegagalan(): void
    {
        $this->modelBbca();
        Http::fake(fn () => throw new ConnectionException('mati'));

        $this->actingAs($this->admin('visitor'))->post(route('admin.datasets.refresh-all'))->assertForbidden();

        $this->actingAs($this->admin())->post(route('admin.datasets.refresh-all'))
            ->assertRedirect(route('admin.datasets.index'))->assertSessionHasErrors('refresh_BBCA');
    }

    public function test_unggah_csv_tetap_menyimpan_harga_lalu_menilai_tanggal_baru(): void
    {
        $model = $this->modelBbca();
        Http::fake(['*/evaluate*' => Http::response(['predictions' => [
            ['date' => '2026-11-09', 'actual_price' => 102, 'predicted_price' => 101],
        ]])]);
        $csv = UploadedFile::fake()->createWithContent('bbca.csv', "date,open,high,low,close,volume\n2026-11-09,102,103,101,102,10\n");

        $this->actingAs($this->admin())
            ->post(route('admin.datasets.store'), ['stock_id' => $model->stock_id, 'csv' => $csv])
            ->assertSessionHasNoErrors();

        $this->assertSame(2, $model->stock->prices()->count());
        $this->assertSame(1, $model->predictions()->where('phase', 'forecast')->count());
    }

    public function test_dashboard_menampilkan_tujuh_hari_dan_tabel_evaluasi(): void
    {
        $this->modelBbca();

        Livewire::actingAs($this->admin('visitor'))->test(StockPrediction::class)
            ->assertSet('horizon', 7)
            ->assertSeeHtml('max="30"')
            ->set('horizon', 99)->assertSet('horizon', 30)
            ->assertSee('Evaluasi prediksi')
            ->assertSee('99,00%')   // |100 - 101| / 100
            ->assertDontSee('Prediksi LSTM')
            ->set('evalRange', 999)->assertSet('evalRange', 30);
    }
}
