@php
    // Format angka gaya Indonesia; nilai kosong tampil "-" (tidak ada angka rekaan).
    $fmt = fn ($v, $d = 2) => is_null($v) ? '-' : number_format((float) $v, $d, ',', '.');
    // Kartu, header, dan tabel langsung dirender (tanpa skeleton) supaya posisi logo dan isi halaman tidak bergeser.
    $model = $this->models->get($lookback);
    // Proyeksi hanya dihitung setelah grafik tergambar (loadForecast), supaya halaman tidak menunggu API Python.
    $fc = $forecastReady ? $this->forecast : null;
    $stockOptions = $this->stocks->map(fn ($s) => [
        'ticker' => $s->ticker,
        'name'   => $s->name,
        'logo'   => $s->logoPath() ? asset($s->logoPath()) : null,
    ])->values();
    $currentStockOpt = $stockOptions->firstWhere('ticker', $ticker) ?? $stockOptions->first();
@endphp

{{-- wire:init: jalankan init() segera setelah halaman terbuka --}}
<div wire:init="init" class="mx-auto max-w-6xl px-5 py-8">

    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between lg:gap-10">
        <div>
            <h1 class="font-display text-3xl font-extrabold tracking-tight text-ink">Prediksi harga penutupan</h1>
            <p class="mt-2 max-w-prose text-slate-600">Pilih emiten perbankan atau cari lewat dropdown. Model terbaik dan lookback window-nya dipilih otomatis dari hasil eksperimen.</p>
        </div>

        {{-- Dropdown pencarian emiten --}}
        <div class="w-full shrink-0 lg:w-96"
             x-data="{
                open: false,
                q: '',
                items: @js($stockOptions),
                get filtered() {
                    const term = this.q.trim().toLowerCase();
                    if (!term) return this.items;
                    return this.items.filter(i => i.ticker.toLowerCase().includes(term) || i.name.toLowerCase().includes(term));
                },
                choose(t) {
                    this.open = false;
                    this.q = '';
                    $dispatch('prediction-loading');
                    $wire.selectStock(t);
                }
             }"
             x-on:click.outside="open = false">
            <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-500">Cari &amp; pilih emiten</label>
            <div class="relative">
                <button type="button"
                        x-on:click="open = !open; if (open) $nextTick(() => $refs.searchInput.focus())"
                        :aria-expanded="open"
                        class="flex w-full items-center justify-between gap-3 rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-left text-sm shadow-xs transition-colors hover:border-harbor focus:border-harbor focus:outline-none focus:ring-4 focus:ring-harbor/20">
                    <span class="flex min-w-0 items-center gap-3">
                        @if ($currentStockOpt && $currentStockOpt['logo'])
                            <span class="flex h-8 w-16 shrink-0 items-center justify-center rounded-lg border border-slate-100 bg-white px-1.5 py-1">
                                <img src="{{ $currentStockOpt['logo'] }}" alt="Logo {{ $ticker }}" class="max-h-6 w-auto object-contain">
                            </span>
                        @endif
                        <span class="truncate">
                            <span class="font-display font-extrabold text-ink">{{ $ticker }}</span>
                            <span class="ml-1.5 text-slate-600">{{ $this->stock->name }}</span>
                        </span>
                    </span>
                    <svg class="h-4 w-4 shrink-0 text-slate-500 transition-transform duration-200" :class="open && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>

                <div x-show="open" x-cloak x-transition
                     class="absolute left-0 right-0 z-30 mt-2 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl shadow-ink/10">
                    <div class="border-b border-slate-100 p-2.5">
                        <input x-ref="searchInput" x-model="q" type="search" placeholder="Ketik kode atau nama bank (mis. BBCA, Mandiri)..."
                               class="w-full rounded-lg border border-slate-200 bg-paper px-3 py-2 text-sm text-ink placeholder:text-slate-400 focus:border-harbor focus:outline-none">
                    </div>
                    <ul class="max-h-64 divide-y divide-slate-100 overflow-y-auto">
                        <template x-for="item in filtered" :key="item.ticker">
                            <li>
                                <button type="button" x-on:click="choose(item.ticker)"
                                        class="flex w-full items-center gap-3 px-3.5 py-2.5 text-left text-sm transition-colors hover:bg-mist">
                                    <span x-show="item.logo" class="flex h-8 w-16 shrink-0 items-center justify-center rounded-lg border border-slate-100 bg-white px-1.5 py-1">
                                        <img :src="item.logo" :alt="'Logo ' + item.ticker" class="max-h-6 w-auto object-contain">
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block font-display font-extrabold text-ink" x-text="item.ticker"></span>
                                        <span class="block truncate text-xs text-slate-600" x-text="item.name"></span>
                                    </span>
                                    <span x-show="item.ticker === $wire.ticker" class="rounded-full bg-growth/20 px-2 py-0.5 text-[11px] font-bold text-emerald-800">Aktif</span>
                                </button>
                            </li>
                        </template>
                        <li x-show="filtered.length === 0" class="px-4 py-4 text-center text-xs text-slate-500">Emiten tidak ditemukan.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- Kartu pilihan emiten (4 bank). Wadah logo berukuran tetap: ukurannya tidak berubah saat gambar termuat. --}}
    <div class="mt-5 grid grid-cols-2 gap-3 lg:grid-cols-4">
        @foreach ($this->stocks as $s)
            @php $active = $s->ticker === $ticker; @endphp
            <button type="button" wire:key="stock-{{ $s->ticker }}"
                    wire:click="selectStock('{{ $s->ticker }}')"
                    x-on:click="$dispatch('prediction-loading')"
                    @class([
                        'flex flex-col items-start gap-2 rounded-2xl border p-3 text-left btn-fx sm:flex-row sm:items-center sm:gap-3',
                        'border-harbor bg-mist ring-2 ring-harbor/20 shadow-sm' => $active,
                        'border-slate-200 bg-white hover:border-harbor' => ! $active,
                    ])>
                @if ($s->logoPath())
                    <span class="flex h-11 w-20 shrink-0 items-center justify-center rounded-xl border border-slate-100 bg-white px-2">
                        <img src="{{ asset($s->logoPath()) }}" alt="Logo {{ $s->ticker }}" class="max-h-7 max-w-full object-contain">
                    </span>
                @endif
                <span class="w-full min-w-0">
                    <span class="flex items-center gap-2">
                        <span class="font-display text-lg font-extrabold tracking-tight text-ink">{{ $s->ticker }}</span>
                        <span @class([
                            'rounded-full px-2 py-0.5 text-[11px] font-bold',
                            'bg-growth/25 text-emerald-900' => $active,
                            'bg-slate-100 text-slate-600' => ! $active,
                        ])>{{ $active ? 'Aktif' : 'Pilih' }}</span>
                    </span>
                    <span class="block truncate text-xs text-slate-600" title="{{ $s->name }}">{{ str_replace(['PT ', ' (Persero)', ' Tbk'], '', $s->name) }}</span>
                </span>
            </button>
        @endforeach
    </div>

    {{-- ===================== Nama bank + logo + badge model aktif + ekspor ===================== --}}
    <div class="mt-6 flex flex-wrap items-center justify-between gap-4">
        <div class="flex min-w-0 items-center gap-3">
            @if ($this->stock->logoPath())
                <div class="flex h-12 w-28 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white px-3 shadow-xs">
                    <img src="{{ asset($this->stock->logoPath()) }}" alt="Logo {{ $this->stock->ticker }}" class="max-h-8 max-w-full object-contain">
                </div>
            @endif
            <div class="min-w-0">
                <h2 class="font-display text-xl font-extrabold text-ink">
                    {{ $this->stock->ticker }}
                    <span class="font-sans text-base font-normal text-slate-600">&mdash; {{ $this->stock->name }}</span>
                </h2>
                <span class="mt-1 inline-block rounded-full border border-harbor/30 bg-mist px-3 py-0.5 text-xs font-semibold text-ink">
                    @if ($model)
                        Model aktif: lookback {{ $lookback }} hari perdagangan{{ $model->isGeneral() ? ' (model general)' : ($model->is_transfer ? ' (transfer)' : '') }}
                    @else
                        Belum ada model aktif
                    @endif
                </span>
            </div>
        </div>
        <div class="flex gap-2">
            <x-button variant="ghost" :href="route('export.prediction', [$ticker, $lookback, 'csv'])">Unduh CSV</x-button>
            <x-button variant="ghost" :href="route('export.prediction', [$ticker, $lookback, 'pdf'])">Unduh PDF</x-button>
        </div>
    </div>

    @if ($model?->isGeneral())
        <p class="mt-3 rounded-xl border border-signal/50 bg-amber-50 px-4 py-3 text-sm">
            Model general: satu model berbasis log-return yang dilatih pada BBCA, BBNI, BBRI, dan BMRI, lalu dipakai untuk {{ $ticker }}.
            Harga diproyeksikan dari penutupan terakhir dengan e^r. Model ini belum dievaluasi pada {{ $ticker }}, jadi akurasinya belum diketahui.
        </p>
    @elseif ($model?->is_transfer)
        <p class="mt-3 rounded-xl border border-signal/50 bg-amber-50 px-4 py-3 text-sm">
            Model transfer: prediksi memakai model {{ $this->baseLabel }} dengan scaler yang disesuaikan pada harga {{ $ticker }}.
            Model ini belum dilatih dan divalidasi khusus untuk {{ $ticker }}, jadi akurasinya belum diketahui.
        </p>
    @endif

    {{-- ===================== Slider horizon proyeksi (di atas grafik) ===================== --}}
    {{-- Sengaja di luar wadah grafik (wire:ignore) supaya label dan rentang tanggalnya tetap diperbarui Livewire. --}}
    <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-4" wire:loading.class="opacity-50" wire:target="selectStock">
        <label for="horizon" class="block text-sm font-medium">
            Horizon: {{ $horizon }} hari bursa
            @if ($fc)
                <span class="font-normal text-slate-600">({{ $fc['rows'][0]['date'] }} s.d. {{ $fc['target']['date'] }})</span>
            @endif
        </label>
        <input id="horizon" type="range" min="1" max="{{ $this::MAX_HORIZON }}" step="1"
               wire:model.live.debounce.250ms="horizon" @disabled(! $forecastReady)
               class="mt-2 w-full accent-harbor disabled:opacity-50">
        <div class="flex justify-between text-xs text-slate-600"><span>1 hari</span><span>{{ $this::MAX_HORIZON }} hari</span></div>
    </div>

    {{-- ===================== Grafik utama: aktual, prediksi, proyeksi ===================== --}}
    {{-- wire:ignore: Livewire tidak boleh menimpa DOM grafik. Skeleton berada DI ATAS grafik
         dan hilang setelah chart.render() selesai. Garis putus-putus "Proyeksi" diperbarui
         lewat event forecast-updated tanpa menggambar ulang seluruh grafik. --}}
    <div wire:ignore
         x-data="{
            chart: null, chartReady: false, empty: false, base: null, forecast: [],
            actualMap: new Map(), predMap: new Map(), fcMap: new Map(),
            months: 6,   // rentang awal; proyeksi beberapa hari tidak terlihat bila seluruh riwayat ditampilkan
            since() {
                if (! this.months || ! this.base.actual.length) return 0;
                const d = new Date(this.base.actual[this.base.actual.length - 1][0]);
                d.setUTCMonth(d.getUTCMonth() - this.months);
                return d.getTime();
            },
            seriesList() {
                const from = this.since();
                const cut = (data) => data.filter(([t]) => t >= from);
                return [
                    { name: 'Harga aktual', data: cut(this.base.actual) },
                    { name: 'Prediksi', data: cut(this.base.predicted) },
                    { name: 'Proyeksi ke depan', data: this.forecast },
                ];
            },
            marker() {
                const x = this.base.holdoutStart;
                return { xaxis: x && x >= this.since() ? [{ x, borderColor: '#0066CC',
                    label: { text: 'Final holdout', style: { color: '#fff', background: '#0066CC' } } }] : [] };
            },
            setRange(months) {
                this.months = months;
                if (this.chart) this.chart.updateOptions({ series: this.seriesList(), annotations: this.marker() });
            },
            setForecast(f) {
                this.forecast = f;
                this.fcMap = new Map(f.map(([t, v]) => [t, v]));
                if (this.chart && this.base) this.chart.updateSeries(this.seriesList(), false);
            },
            async draw(s) {
                this.base = s;
                this.actualMap = new Map((s.actual || []).map(([t, v]) => [t, v]));
                this.predMap = new Map((s.predicted || []).map(([t, v]) => [t, v]));
                this.fcMap = new Map();
                this.empty = s.actual.length === 0;
                if (this.chart) { this.chart.destroy(); this.chart = null; }
                if (this.empty) { this.chartReady = true; this.$wire.loadForecast(); return; }
                const rp = (v) => 'Rp ' + Math.round(v).toLocaleString('id-ID');
                const fmtDate = (ts) => new Date(ts).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric', timeZone: 'UTC' });
                const row = (color, label, val) =>
                    `<div style='display:flex;align-items:center;justify-content:space-between;gap:12px;margin-top:3px'>
                        <span style='display:flex;align-items:center;gap:6px;color:#475569'><span style='width:8px;height:8px;border-radius:9999px;background:${color};display:inline-block'></span>${label}</span>
                        <strong style='color:#0f172a'>${val}</strong>
                    </div>`;
                this.chart = new ApexCharts(this.$refs.canvas, {
                    chart: { type: 'line', height: 420, toolbar: { show: true }, zoom: { enabled: true },
                             animations: { speed: 400 }, fontFamily: 'IBM Plex Sans, sans-serif' },
                    series: this.seriesList(),
                    colors: ['#051336', '#0066CC', '#00C853'],
                    stroke: { width: [2, 2, 2.5], dashArray: [0, 0, 6], curve: 'straight' },
                    xaxis: { type: 'datetime' },
                    yaxis: { labels: { formatter: rp } },
                    tooltip: {
                        shared: false,
                        custom: ({ seriesIndex, dataPointIndex, w }) => {
                            const ts = w.globals.seriesX?.[seriesIndex]?.[dataPointIndex];
                            if (!ts) return '';
                            const act = this.actualMap.get(ts);
                            const pred = this.predMap.get(ts);
                            const fc = this.fcMap.get(ts);
                            let html = `<div style='padding:8px 10px;font-size:12px;line-height:1.4;min-width:200px'>`;
                            html += `<div style='font-weight:700;color:#051336;border-bottom:1px solid #e2e8f0;padding-bottom:4px;margin-bottom:4px'>${fmtDate(ts)}</div>`;
                            if (act !== undefined) html += row('#051336', 'Harga aktual', rp(act));
                            if (pred !== undefined) html += row('#0066CC', 'Prediksi', rp(pred));
                            if (fc !== undefined) html += row('#00C853', 'Proyeksi ke depan', rp(fc));
                            if (act !== undefined && pred !== undefined && act > 0) {
                                const diff = Math.abs(act - pred);
                                const ape = (diff / act) * 100;
                                const acc = Math.max(0, 100 - ape);
                                html += `<div style='margin-top:6px;padding-top:5px;border-top:1px dashed #cbd5e1'>`;
                                html += row('#64748b', 'Selisih', rp(diff));
                                html += row('#00C853', 'Akurasi', acc.toFixed(2).replace('.', ',') + '%');
                                html += `</div>`;
                            }
                            return html + `</div>`;
                        },
                    },
                    legend: { position: 'top' },
                    annotations: this.marker(),
                    responsive: [{ breakpoint: 640, options: { legend: { position: 'bottom' } } }],
                });
                await this.chart.render();
                this.chartReady = true;   // skeleton hilang HANYA setelah grafik benar-benar tergambar
                this.$wire.loadForecast(); // lanjut: minta proyeksi dari layanan Python
            }
         }"
         x-on:prediction-loading.window="chartReady = false; forecast = []"
         x-on:prediction-loaded.window="draw($event.detail.series)"
         x-on:forecast-updated.window="setForecast($event.detail.forecast)"
         class="relative mt-3 min-h-[508px] rounded-2xl border border-slate-200 bg-white p-4">

        <div class="flex flex-wrap gap-1.5" role="group" aria-label="Rentang grafik">
            <template x-for="r in [[3, '3 bulan'], [6, '6 bulan'], [12, '1 tahun'], [0, 'Semua']]" :key="r[0]">
                <button type="button" x-on:click="setRange(r[0])" x-text="r[1]" :aria-pressed="months === r[0]"
                        :class="months === r[0] ? 'bg-ink text-white' : 'bg-mist text-ink hover:bg-slate-200'"
                        class="rounded-lg px-3 py-1.5 text-sm font-semibold btn-fx"></button>
            </template>
        </div>

        <div x-ref="canvas" class="mt-2"></div>

        <div x-show="! chartReady" x-transition.opacity.duration.200ms class="absolute inset-4 z-10 flex flex-col gap-3 bg-white" aria-busy="true">
            <x-skeleton class="h-6 w-48" />
            <x-skeleton class="w-full flex-1" />
            <x-skeleton class="h-4 w-full" />
        </div>

        <p x-show="empty" x-cloak class="absolute inset-0 z-20 flex items-center justify-center px-8 text-center text-slate-600">
            Belum ada data harga untuk saham ini. Unggah dataset lewat menu Kelola dataset.
        </p>
    </div>

    {{-- ===================== Prediksi hari bursa ke depan ===================== --}}
    <div class="mt-8 rounded-2xl border border-slate-200 bg-white p-5" wire:loading.class="opacity-50" wire:target="selectStock">
        <h2 class="font-display text-xl font-extrabold">Prediksi hari bursa ke depan</h2>

        @if (! $forecastReady)
            {{-- Ukuran kerangka disamakan dengan isi aslinya agar bagian di bawahnya tidak melompat --}}
            <div aria-busy="true">
                <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach (range(1, 4) as $i)
                        <x-skeleton class="h-36 w-full !rounded-xl" />
                    @endforeach
                </div>
                <x-skeleton class="mt-5 h-[298px] w-full !rounded-xl" />
                <x-skeleton class="mt-3 h-10 w-full" />
            </div>
        @elseif ($fc)
            @php
                $flat = round(abs($fc['delta'])) == 0;   // selisih di bawah Rp 1 jangan disebut naik/turun
                $up = ! $flat && $fc['delta'] > 0;
                $tone = $flat ? 'text-slate-600' : ($up ? 'text-emerald-600' : 'text-red-600');
                $sign = $flat ? '' : ($up ? '+' : '-');
                $evalMape = $model?->holdout_mape ?? $model?->wfv_mape;
                $evalMae  = $model?->holdout_mae ?? $model?->wfv_mae;
                $evalAcc  = is_null($evalMape) ? null : max(0, 100 - $evalMape);
            @endphp
            <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-xl border border-slate-200 p-4">
                    <div class="text-sm font-medium text-slate-600">Prediksi hari ke-{{ $horizon }} ({{ $fc['target']['date'] }})</div>
                    <div class="mt-2 font-display text-3xl font-extrabold">Rp {{ $fmt($fc['target']['predicted_close'], 0) }}</div>
                </div>
                <div class="rounded-xl border border-slate-200 p-4">
                    <div class="text-sm font-medium text-slate-600">Penutupan aktual terakhir ({{ $fc['last']['date'] }})</div>
                    <div class="mt-2 font-display text-3xl font-extrabold">Rp {{ $fmt($fc['last']['close'], 0) }}</div>
                </div>
                <div class="rounded-xl border border-slate-200 p-4">
                    <div class="text-sm font-medium text-slate-600">Perubahan terhadap penutupan terakhir</div>
                    <div class="mt-2 flex items-center gap-2 font-display text-3xl font-extrabold {{ $tone }}">
                        @if ($up)
                            <span class="inline-block h-2.5 w-2.5 rounded-full bg-growth" aria-hidden="true"></span>
                        @endif
                        <span>{{ $flat ? 'Tetap' : ($up ? 'Naik' : 'Turun') }} Rp {{ $fmt(abs($fc['delta']), 0) }}</span>
                    </div>
                    <div class="mt-1 text-sm font-semibold {{ $tone }}">{{ $sign }}{{ $fmt(abs($fc['pct']), 2) }}%</div>
                </div>
                <div class="rounded-xl border border-slate-200 p-4">
                    <div class="text-sm font-medium text-slate-600">Akurasi prediksi (1 hari ke depan)</div>
                    <div class="mt-2 font-display text-3xl font-extrabold text-harbor">
                        {{ is_null($evalAcc) ? '-' : $fmt($evalAcc, 2) . '%' }}
                    </div>
                    <div class="mt-1 text-xs text-slate-600">
                        @if (! is_null($evalMape))
                            MAPE {{ $fmt($evalMape, 2) }}% &middot; MAE Rp {{ $fmt($evalMae, 0) }} pada masa uji model
                        @else
                            Belum ada data evaluasi
                        @endif
                    </div>
                </div>
            </div>

            <div class="mt-5 max-h-80 overflow-auto rounded-xl border border-slate-200">
                <table class="w-full text-left text-sm">
                    <thead class="sticky top-0 bg-mist text-slate-600">
                        <tr>
                            <th class="px-4 py-2 font-medium">Hari ke-</th>
                            <th class="px-4 py-2 font-medium">Tanggal</th>
                            <th class="px-4 py-2 font-medium">Prediksi (Rp)</th>
                            <th class="px-4 py-2 font-medium">Selisih vs aktual terakhir</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($fc['rows'] as $r)
                            @php $p = $fc['last']['close'] ? ($r['predicted_close'] / $fc['last']['close'] - 1) * 100 : null; @endphp
                            <tr wire:key="fc-{{ $r['step'] }}" class="border-t border-slate-100">
                                <td class="px-4 py-2">{{ $r['step'] }}</td>
                                <td class="px-4 py-2">{{ $r['date'] }}</td>
                                <td class="px-4 py-2">{{ $fmt($r['predicted_close'], 0) }}</td>
                                <td class="px-4 py-2">{{ is_null($p) ? '-' : (($p >= 0 ? '+' : '-') . $fmt(abs($p), 2) . '%') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p class="mt-3 text-sm text-slate-600">
                Prediksi multi-step bersifat rekursif: hasil tiap hari menjadi masukan hari berikutnya, sehingga error menumpuk pada horizon yang panjang.
                Akhir pekan dilewati, libur bursa belum diperhitungkan. Hasil ini bersifat akademik dan bukan saran investasi.
            </p>
        @else
            <p class="mt-5 text-slate-600">Layanan prediksi Python belum aktif atau belum merespons. Grafik di atas tetap memakai hasil yang tersimpan.</p>
        @endif
    </div>

    {{-- ===================== Evaluasi prediksi: prediksi vs harga yang benar-benar terjadi ===================== --}}
    @php $eval = $this->evaluation; @endphp
    <section class="mt-8 rounded-2xl border border-slate-200 bg-white p-5" wire:loading.class="opacity-50" wire:target="selectStock, evalRange">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 class="font-display text-xl font-extrabold">Evaluasi prediksi</h2>
                <p class="mt-1 max-w-prose text-sm text-slate-600">
                    Prediksi dibandingkan dengan harga yang benar-benar terjadi. Tiap baris diprediksi dari data sampai hari sebelumnya,
                    jadi akurasinya berlaku untuk prediksi 1 hari ke depan.
                </p>
            </div>
            <div class="flex flex-wrap gap-1.5" role="group" aria-label="Jumlah hari yang dievaluasi">
                @foreach ([7 => '7 hari', 30 => '30 hari', 90 => '90 hari', 0 => 'Semua'] as $days => $label)
                    <button type="button" wire:click="$set('evalRange', {{ $days }})" aria-pressed="{{ $evalRange === $days ? 'true' : 'false' }}"
                            @class([
                                'rounded-lg px-3 py-1.5 text-sm font-semibold btn-fx',
                                'bg-ink text-white' => $evalRange === $days,
                                'bg-mist text-ink hover:bg-slate-200' => $evalRange !== $days,
                            ])>{{ $label }}</button>
                @endforeach
            </div>
        </div>

        @if ($eval['rows']->isNotEmpty())
            <div class="mt-4 grid grid-cols-3 gap-3">
                <div class="rounded-xl border border-slate-200 p-3 sm:p-4">
                    <div class="text-xs font-medium text-slate-600 sm:text-sm">Rata-rata akurasi</div>
                    <div class="mt-1 font-display text-xl font-extrabold text-harbor sm:text-3xl">{{ $fmt($eval['accuracy']) }}%</div>
                </div>
                <div class="rounded-xl border border-slate-200 p-3 sm:p-4">
                    <div class="text-xs font-medium text-slate-600 sm:text-sm">Rata-rata selisih</div>
                    <div class="mt-1 font-display text-xl font-extrabold sm:text-3xl">Rp {{ $fmt($eval['diff'], 0) }}</div>
                </div>
                <div class="rounded-xl border border-slate-200 p-3 sm:p-4">
                    <div class="text-xs font-medium text-slate-600 sm:text-sm">Hari bursa dinilai</div>
                    <div class="mt-1 font-display text-xl font-extrabold sm:text-3xl">{{ $eval['rows']->count() }}</div>
                </div>
            </div>

            <div class="mt-4 max-h-80 overflow-auto rounded-xl border border-slate-200">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="sticky top-0 bg-mist text-slate-600">
                        <tr>
                            <th class="px-2 py-2 font-medium sm:px-4">Tanggal</th>
                            <th class="px-2 py-2 font-medium sm:px-4">Prediksi (Rp)</th>
                            <th class="px-2 py-2 font-medium sm:px-4">Harga aktual (Rp)</th>
                            <th class="px-2 py-2 font-medium sm:px-4">Selisih (Rp)</th>
                            <th class="px-2 py-2 font-medium sm:px-4">Akurasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($eval['rows'] as $row)
                            <tr wire:key="eval-{{ $row['date'] }}" class="border-t border-slate-100">
                                <td class="whitespace-nowrap px-2 py-2 sm:px-4">{{ $row['date'] }}</td>
                                <td class="px-2 py-2 sm:px-4">{{ $fmt($row['predicted'], 0) }}</td>
                                <td class="px-2 py-2 sm:px-4">{{ $fmt($row['actual'], 0) }}</td>
                                <td class="px-2 py-2 sm:px-4">{{ $fmt($row['diff'], 0) }}</td>
                                <td class="px-2 py-2 font-semibold sm:px-4">{{ $fmt($row['accuracy']) }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="mt-4 text-sm text-slate-600">Belum ada hasil evaluasi untuk saham ini.</p>
        @endif
    </section>

    {{-- ===================== Metrik + tabel model terbaik ===================== --}}
    <div class="mt-8" wire:loading.class="opacity-50" wire:target="selectStock">
        <h2 class="mb-4 font-display text-xl font-extrabold">Detail model <span class="font-sans text-sm font-normal text-slate-600">untuk penilaian teknis</span></h2>

        <div class="grid gap-4 sm:grid-cols-3">
            @foreach ([
                'MAE (Rp)'  => [$model?->wfv_mae,  $model?->holdout_mae,  2],
                'RMSE (Rp)' => [$model?->wfv_rmse, $model?->holdout_rmse, 2],
                'MAPE (%)'  => [$model?->wfv_mape, $model?->holdout_mape, 3],
            ] as $label => [$wfv, $hold, $dec])
                <div class="rounded-2xl border border-slate-200 bg-white p-5">
                    <div class="text-sm font-medium text-slate-600">{{ $label }}, {{ $wfv !== null ? 'walk-forward' : 'holdout' }}</div>
                    <div class="mt-2 font-display text-3xl font-extrabold">{{ $fmt($wfv ?? $hold, $dec) }}</div>
                    <div class="mt-2 text-sm text-slate-600">Final holdout: {{ $fmt($hold, $dec) }}</div>
                </div>
            @endforeach
        </div>

        @if ($model && is_null($model->wfv_mape) && is_null($model->holdout_mape))
            <p class="mt-3 text-sm text-slate-600">Metrik evaluasi belum tersedia untuk model ini{{ ($model->isGeneral() || $model->is_transfer) ? ' (belum dievaluasi pada emiten ini)' : '' }}.</p>
        @endif

        <div class="mt-6 overflow-x-auto rounded-2xl border border-slate-200 bg-white">
            <table class="w-full text-left text-sm">
                <caption class="px-5 pt-5 text-left font-display text-lg font-extrabold">Model terbaik untuk {{ $ticker }}</caption>
                <thead class="text-slate-600">
                    <tr>
                        <th class="px-5 py-3 font-medium">Lookback</th>
                        <th class="px-5 py-3 font-medium">MAE (Rp)</th>
                        <th class="px-5 py-3 font-medium">RMSE (Rp)</th>
                        <th class="px-5 py-3 font-medium">MAPE walk-forward (%)</th>
                        <th class="px-5 py-3 font-medium">MAPE holdout (%)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($this->models as $lb => $m)
                        <tr wire:key="row-{{ $lb }}" class="border-t border-slate-100 bg-mist font-semibold">
                            <td class="px-5 py-3">{{ $lb }} hari</td>
                            <td class="px-5 py-3">{{ $fmt($m->wfv_mae ?? $m->holdout_mae) }}</td>
                            <td class="px-5 py-3">{{ $fmt($m->wfv_rmse ?? $m->holdout_rmse) }}</td>
                            <td class="px-5 py-3">{{ $fmt($m->wfv_mape ?? $m->holdout_mape, 3) }}</td>
                            <td class="px-5 py-3">{{ $fmt($m->holdout_mape, 3) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-6 text-center text-slate-600">Belum ada model aktif untuk saham ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- ===================== Tabel Perbandingan 4 Emiten Perbankan ===================== --}}
        <div class="mt-6 overflow-x-auto rounded-2xl border border-slate-200 bg-white">
            <table class="w-full text-left text-sm">
                <caption class="px-5 pt-5 text-left font-display text-lg font-extrabold">Perbandingan model aktif 4 emiten perbankan</caption>
                <thead class="text-slate-600">
                    <tr>
                        <th class="px-5 py-3 font-medium">Emiten</th>
                        <th class="px-5 py-3 font-medium">Lookback</th>
                        <th class="px-5 py-3 font-medium">MAE (Rp)</th>
                        <th class="px-5 py-3 font-medium">RMSE (Rp)</th>
                        <th class="px-5 py-3 font-medium">MAPE walk-forward (%)</th>
                        <th class="px-5 py-3 font-medium">MAPE holdout (%)</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($this->stocks as $s)
                        @php
                            $best = $s->models->first();
                            $isCurrent = $s->ticker === $ticker;
                        @endphp
                        <tr wire:key="cmp-{{ $s->ticker }}" @class(['border-t border-slate-100 transition-colors', 'bg-mist/80 font-semibold' => $isCurrent, 'hover:bg-slate-50' => ! $isCurrent])>
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    @if ($s->logoPath())
                                        <span class="flex h-8 w-14 shrink-0 items-center justify-center rounded-lg border border-slate-100 bg-white px-1.5 py-1">
                                            <img src="{{ asset($s->logoPath()) }}" alt="Logo {{ $s->ticker }}" class="max-h-5 w-auto object-contain">
                                        </span>
                                    @endif
                                    <div>
                                        <div class="font-display font-extrabold text-ink">{{ $s->ticker }}</div>
                                        <div class="text-xs font-normal text-slate-600">{{ $s->name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3">{{ $best ? $best->lookback_window . ' hari' : '-' }}</td>
                            <td class="px-5 py-3">{{ $best ? $fmt($best->wfv_mae ?? $best->holdout_mae) : '-' }}</td>
                            <td class="px-5 py-3">{{ $best ? $fmt($best->wfv_rmse ?? $best->holdout_rmse) : '-' }}</td>
                            <td class="px-5 py-3">{{ $best ? $fmt($best->wfv_mape ?? $best->holdout_mape, 3) : '-' }}</td>
                            <td class="px-5 py-3">{{ $best ? $fmt($best->holdout_mape, 3) : '-' }}</td>
                            <td class="px-5 py-3 text-right">
                                @if ($isCurrent)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-growth/25 px-2.5 py-1 text-xs font-bold text-emerald-900">
                                        <span class="h-1.5 w-1.5 rounded-full bg-growth"></span>
                                        Aktif
                                    </span>
                                @else
                                    <button type="button"
                                            wire:click="selectStock('{{ $s->ticker }}')"
                                            x-on:click="$dispatch('prediction-loading')"
                                            class="rounded-lg border border-slate-200 bg-white px-3 py-1 text-xs font-semibold text-harbor transition-colors hover:border-harbor hover:bg-mist">
                                        Pilih
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- ===================== Analisa Teknikal ===================== --}}
    {{-- Indikator (SMA, SnR, Volume MA, MACD) dihitung di browser dari data OHLCV: ganti rentang atau
         toggle tidak perlu request ke server. 3 panel disinkronkan lewat chart.group. --}}
    <section wire:ignore
             x-data="{
                rows: [], mode: 'none', ready: false, range: '6M', showSnr: true,
                sma: { 7: false, 14: false, 20: true, 50: true }, charts: [],
                load(p) {
                    this.rows = p.rows; this.mode = p.mode;
                    if (this.mode === 'none') { this.ready = true; return; }
                    this.ready = false;
                    this.$nextTick(() => this.draw());
                },
                async draw() {
                    this.ready = false;
                    this.charts = await window.TA.draw(this.$refs,
                        { rows: this.rows, mode: this.mode, range: this.range, sma: this.sma, showSnr: this.showSnr }, this.charts);
                    this.ready = true;
                }
             }"
             x-on:prediction-loading.window="ready = false"
             x-on:technical-loaded.window="load($event.detail.payload)"
             class="mt-12">

        <h2 class="font-display text-2xl font-extrabold tracking-tight">Analisa teknikal</h2>

        <div x-show="mode !== 'none'" x-cloak class="mt-4 flex flex-wrap items-center gap-x-6 gap-y-3">
            <div class="flex gap-1.5" role="group" aria-label="Rentang waktu">
                <template x-for="r in ['3M', '6M', '1Y', 'All']" :key="r">
                    <button type="button" x-on:click="range = r; draw()" x-text="r"
                            :class="range === r ? 'bg-ink text-white' : 'bg-mist text-ink hover:bg-slate-200'"
                            class="rounded-lg px-3 py-1.5 text-sm font-semibold transition-all duration-200 btn-fx"></button>
                </template>
            </div>
            <div class="flex flex-wrap gap-1.5" role="group" aria-label="Garis SMA">
                <template x-for="n in [7, 14, 20, 50]" :key="n">
                    <label :class="sma[n] ? 'border-harbor bg-mist' : 'border-slate-300 bg-white'"
                           class="inline-flex cursor-pointer items-center rounded-lg border px-3 py-1.5 text-sm font-medium transition-all duration-200 focus-within:ring-4 focus-within:ring-harbor/30 btn-fx">
                        <input type="checkbox" class="sr-only" x-model="sma[n]" x-on:change="draw()">
                        <span x-text="'SMA ' + n"></span>
                    </label>
                </template>
            </div>
            <label :class="showSnr ? 'border-harbor bg-mist' : 'border-slate-300 bg-white'"
                   class="inline-flex cursor-pointer items-center rounded-lg border px-3 py-1.5 text-sm font-medium transition-all duration-200 focus-within:ring-4 focus-within:ring-harbor/30 btn-fx">
                <input type="checkbox" class="sr-only" x-model="showSnr" x-on:change="draw()">
                Tampilkan SnR
            </label>
        </div>

        <p x-show="mode === 'close_only'" x-cloak class="mt-3 rounded-xl border border-signal/50 bg-amber-50 px-4 py-3 text-sm">
            Mode terbatas: hanya harga penutupan dari hasil impor prediksi, tanpa candlestick dan volume.
            Jalankan php artisan lstm:import-ohlcv untuk tampilan lengkap.
        </p>

        <div class="relative mt-4 min-h-[300px] rounded-2xl border border-slate-200 bg-white p-4">
            <p x-show="mode === 'none' && ready" x-cloak class="py-16 text-center text-slate-600">
                Data harga belum tersedia untuk saham ini. Jalankan php artisan lstm:import-results lalu php artisan lstm:import-ohlcv.
            </p>

            <div x-show="mode !== 'none'">
                <div x-ref="price"></div>
                <div x-ref="volume" x-show="mode === 'ohlcv'"></div>
                <div x-ref="macd"></div>
            </div>

            <div x-show="! ready" x-transition.opacity.duration.200ms class="absolute inset-4 z-10 flex flex-col gap-3 bg-white" aria-busy="true">
                <x-skeleton class="h-[300px] w-full" />
                <x-skeleton class="h-[100px] w-full" />
                <x-skeleton class="h-[140px] w-full" />
            </div>
        </div>
    </section>
</div>
