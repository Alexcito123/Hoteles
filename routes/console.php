<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('bookings:send-reminders')->dailyAt('08:00');
Schedule::command('flights:clean-expired')->dailyAt('03:00');
Schedule::command('loyalty:decay-tiers')->dailyAt('04:00');
