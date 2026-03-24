<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

use Illuminate\Support\Facades\Schedule;

Schedule::command('orders:cancel-abandoned --hours=24')
    ->dailyAt('02:00')
    ->withoutOverlapping()
    ->runInBackground();

Schedule::command('inventory:check-low-stock --notify')
    ->dailyAt('07:00')
    ->withoutOverlapping()
    ->runInBackground();

Schedule::command('invoices:send-reminders')
    ->dailyAt('09:00')
    ->withoutOverlapping()
    ->runInBackground();

Schedule::command('reports:daily-sales')
    ->dailyAt('06:00')
    ->withoutOverlapping()
    ->runInBackground();

Schedule::command('audit:prune --days=90')
    ->weeklyOn(0, '03:00')
    ->withoutOverlapping();

Schedule::command('inventory:sync --fix')
    ->dailyAt('04:00')
    ->withoutOverlapping()
    ->runInBackground();

Schedule::command('deliveries:process-timeouts --hours=72')
    ->everySixHours()
    ->withoutOverlapping()
    ->runInBackground();
