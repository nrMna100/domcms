<?php

use App\Models\Feed;
use App\Models\Settings;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

if (Feed::exists()) {
    $feed_genereration_schedule = Settings::where('name', 'feed_genereration_schedule')->first()?->text_value;

    if (!is_null($feed_genereration_schedule)) {
        Schedule::command('app:generate-xml-feeds')[$feed_genereration_schedule]();
    }
}

