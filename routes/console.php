<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('datagw:purge-expired')->everyFifteenMinutes();
Schedule::command('datagw:send-retention-reminders')->dailyAt('08:00');
