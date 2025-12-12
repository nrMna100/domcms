<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DomoplanerFeedApiController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $response = Http::get("https://domoplaner.ru/dc-api/feeds/{$request->feed_id}");

        if ($response->successful()) {
            $data = $response->json();

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } else {
            return response()->json([
                'success' => false,
                'error_message' => 'Failed to fetch data from Domoplaner API. Error code: ' . $response->status(),
            ]);
        }

    }
}
