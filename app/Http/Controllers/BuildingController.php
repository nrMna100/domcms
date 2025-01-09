<?php

	namespace App\Http\Controllers;

	use App\Models\Building;
    use Illuminate\Http\JsonResponse;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Cache;

    class BuildingController
	{
        public function getApartments(Request $request): JsonResponse
        {
            $building = Building::find($request->get('id'));

            if ($building) {
                if (Cache::has($building->id . '_apartments_page_' . $request->get('page', 1))) {
                    $apartments = Cache::get($building->id . '_apartments_page_' . $request->get('page', 1));
                } else {
                    $apartments_arr = $building->apartments()->where('is_active', true)->orderBy('order')->paginate((int)$request->get('limit', 10));
                    $apartments = [
                        'currentPage' => $apartments_arr->currentPage(),
                        'limit' => (int)$request->get('limit', 10),
                        'total' => $apartments_arr->total(),
                        'items' => [],
                    ];
                    foreach ($apartments_arr as $apartment) {
                        $media_arr = [];
                        $resizes = [];
                        foreach ($apartment->media()->where('parent_id', null)->where('extension', '!=', 'webp')->orderBy('order')->get() as $media) {
                            foreach ($apartment->media()->where('parent_id', $media->id)->where('group', '!=', 'original')->get() as $children) {
                                if ($children->extension == 'webp') {
                                    $resizes[$children->group]['webp'] = $children->url();
                                } else {
                                    $resizes[$children->group]['original'] = $children->url();
                                }
                            }

                            $media_arr[] = [
                                'original' => $media->url(),
                                'webp' => $apartment->media()
                                    ->where('extension', 'webp')
                                    ->where('group', 'original')
                                    ->where('parent_id', $media->id)
                                    ->first()
                                    ->url(),
                                'resizes' => $resizes
                            ];
                        }

                        $apartments['items'][] = [
                            'id' => $apartment->id,
                            'area' => $apartment->area,
                            'apartment_type' => $apartment->apartment_type,
                            'commerce_type' => $apartment->commerce_type,
                            'deadline' => $apartment->deadline,
                            'description' => $apartment->description,
                            'discount' => $apartment->discount,
                            'entrance' => $apartment->entrance,
                            'external_id' => $apartment->external_id,
                            'finishing_type' => $apartment->finishing_type,
                            'floor' => $apartment->floor,
                            'group_id' => $apartment->group_id,
                            'media' => $media_arr,
                            'name' => $apartment->name,
                            'number' => $apartment->number,
                            'parking_type' => $apartment->parking_type,
                            'plan_type' => $apartment->plan_type,
                            'price' => $apartment->price,
                            'price_per_meter' => $apartment->price_per_meter,
                            'sector' => $apartment->sector,
                            'status' => $apartment->status,
                            'type' => $apartment->type,
                        ];
                    }

                    Cache::put($building->id . '_apartments_page_' . $request->get('page', 1), $apartments, 300);
                }

                return response()->json([
                    'id' => $building->id,
                    'number' => $building->number,
                    'external_id' => $building->external_id,
                    'apartments' => $apartments,
                ]);
            } else {
                return response()->json([
                    'message' => 'Building is not found'
                ], 404);
            }
        }
    }
