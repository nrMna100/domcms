<?php

use App\Models\CommandExecution;
use App\Models\Settings;
use Illuminate\Support\Facades\Schedule;

$feed_generation_schedule = Settings::where('name', 'feed_generation_schedule')->first()?->string_value;
$feed_generation_running = CommandExecution::where('name', 'feed_generation_running')->first()?->is_running;

if (!is_null($feed_generation_schedule) && !$feed_generation_running) {
    Schedule::command('app:generate-xml-feeds')->{$feed_generation_schedule}();
}

