<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Otomatis tiap hari bursa setelah harga final. Berjalan hanya bila `php artisan schedule:work` aktif.
Schedule::command('data:perbarui')->weekdays()->timezone('Asia/Jakarta')->dailyAt('17:30');
