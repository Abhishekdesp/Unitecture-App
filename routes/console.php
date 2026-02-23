<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

use Illuminate\Support\Facades\Schedule;

Schedule::command('leaves:accrue')->monthly();

// 7 AM: Update the last 3 days of attendance (Finalize for employees and handle weekend downtimes)
Schedule::call(function () {
    $dates = [
        now()->subDays(3)->toDateString(),
        now()->subDays(2)->toDateString(),
        now()->subDays(1)->toDateString(),
    ];
    foreach ($dates as $date) {
        \Illuminate\Support\Facades\Artisan::call('attendance:process', ['date' => $date]);
    }
})->dailyAt('07:00');

// 10 AM: Update today's attendance (For supervisors to check status)
Schedule::command('attendance:process today')->dailyAt('10:00');

// Keep task priorities in sync with their deadlines
Schedule::command('tasks:sync-priorities')->everyFifteenMinutes();

// Quarterly local database backup (Only really needed on the local bridge PC, but safe to run anywhere)
Schedule::command('backup:quarterly')->quarterly();
