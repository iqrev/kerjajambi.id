<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('jobs:expire')
    ->dailyAt('00:15')
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping();

Schedule::command('jobs:expire-featured')
    ->dailyAt('00:25')
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping();

Schedule::command('payments:check-pending')
    ->everyFifteenMinutes()
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping();

Schedule::command('cv:purge-expired')
    ->hourly()
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping();

Schedule::command('files:clean-temp')
    ->dailyAt('02:30')
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping();

Schedule::command('db:backup --keep=7')
    ->dailyAt('03:00')
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping();

Schedule::command('queue:work --stop-when-empty --max-time=50 --tries=3')
    ->everyMinute()
    ->withoutOverlapping();
