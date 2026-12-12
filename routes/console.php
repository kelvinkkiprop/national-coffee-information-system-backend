<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
// Add
use Illuminate\Support\Facades\Schedule;


Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


/*
|======================================================================
| CustomSchedules
|======================================================================
*/
// Schedule::command('app:send-reminders')->weekdays()->dailyAt('08:00');
// Schedule::command('app:update-permit-status')->dailyAt('00:00');
Schedule::command('app:update-permit-status')->everyMinute();
Schedule::command('app:update-license-status')->everyMinute();
// GIS
// Schedule::command('gis:import')->dailyAt('00:00')->withoutOverlapping(120);
// php artisan queue:work database --queue=gis-import --timeout=300 --tries=3 --memory=1024
Schedule::command('queue:work database --queue=gis-import --timeout=3000 --tries=3 --memory=1024')->dailyAt('00:00')->withoutOverlapping(120);
