<?php

use App\Models\CommandExecution;
use App\Models\Settings;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Schema;

if (Schema::hasTable('command_executions') && Schema::hasTable('settings')) {
    $feed_generation_schedule = Settings::where('name', 'feed_generation_schedule')->first()?->string_value;
    $feed_generation_running = CommandExecution::where('name', 'feed_generation_running')->first()?->is_running;

    if (!is_null($feed_generation_schedule) && !$feed_generation_running) {
        Schedule::command('app:generate-xml-feeds')->{$feed_generation_schedule}();
    }
}
