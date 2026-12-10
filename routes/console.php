<?php

use App\Console\Commands\ImportForecasts;
use App\Services\InmetClientService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command(command: ImportForecasts::class)->dailyAt('07:00');;