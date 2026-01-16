<?php

namespace App\Http\Controllers;

use App\Models\CommandExecution;
use Carbon\Carbon;

class FeedGenerationController extends Controller
{
    public function __invoke()
    {
        $commandExecution = CommandExecution::where('name', 'feed_generation_running')->first();
        $status = ['is_running' => 0];

        if ($commandExecution) {
            Carbon::setLocale('ru');

            $status['is_running'] =  $commandExecution->is_running;
            $startTime = Carbon::parse($commandExecution->updated_at);

            $status['started_at'] = $startTime->format('H:i:s');
            $status['duration'] = $startTime->diffForHumans(now(), true);
        }

        return response()->json($status);
    }
}
