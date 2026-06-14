<?php

use App\Console\Commands\CloseExpiredAuctions;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Close expired auctions every minute and notify winners
Schedule::command(CloseExpiredAuctions::class)->everyMinute();
