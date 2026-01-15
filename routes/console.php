<?php

use App\Models\Settings;
use Illuminate\Support\Facades\Schedule;

$feed_generation_schedule = Settings::where('name', 'feed_generation_schedule')->first()?->string_value;

if (!is_null($feed_generation_schedule)) {
    Schedule::command('app:generate-xml-feeds')->{$feed_generation_schedule}();
}

