<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Log;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// awal bulan
Schedule::command('sync:harilibur')
    ->monthlyOn(1, '07:00');

// akhir bulan
Schedule::command('sync:harilibur')
    ->dailyAt('23:55')
    ->when(fn () => now()->isLastOfMonth());

// presensi alpha
Schedule::call(function () {

    $konfigurasi = \App\Models\Konfigurasi::first();

    if (!$konfigurasi) return;
    if (!$konfigurasi->isHariKerjaFinal()) return;

    $batas = $konfigurasi->batasAlphaPulang();

    if (!now()->greaterThanOrEqualTo($batas)) return;

    $key = 'alpha_done_' . now()->format('Y-m-d-H');

    if (cache()->has($key)) return;

    Artisan::call('presensi:tandai-alpha');

    cache()->put($key, true, now()->addHours(6));

})
->name('presensi-alpha')
->twiceDaily(17, 23)
->withoutOverlapping(120);

// nonaktifkan magang
Schedule::command('magang:nonaktifkan')
    ->dailyAt('07:42')
    ->withoutOverlapping();
