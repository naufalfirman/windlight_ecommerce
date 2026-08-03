<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Auto-delete pending orders older than 3 hours, runs every 30 minutes
Schedule::command('orders:delete-expired')->everyThirtyMinutes();
