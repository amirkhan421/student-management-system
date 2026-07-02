<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
use Illuminate\Support\Facades\Schedule;

Schedule::job(new \App\Jobs\SendAttendanceAlert)->dailyAt('10:00');
Schedule::job(new \App\Jobs\SendFeeReminder)->dailyAt('09:00');