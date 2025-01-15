<?php

	namespace App\Http\Controllers;

	use App\Models\Building;
    use App\Models\ResidentialComplex;
    use Illuminate\Http\JsonResponse;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Cache;

    class ResidentialComplexController
	{
        public function get(Request $request): JsonResponse
        {
            $residential_complex = ResidentialComplex::find($request->get('id'));

            if ($residential_complex) {
                return response()->json([
                    'id' => $residential_complex->id,
                    'name' => $residential_complex->name,
                    'external_id' => $residential_complex->external_id,
                ]);
            } else {
                return response()->json([
                    'message' => 'Residential Complex is not found'
                ], 404);
            }
        }

        public function getBuildings(Request $request): JsonResponse
        {
            $residential_complex = ResidentialComplex::find($request->get('id'));

            if ($residential_complex) {
                if (Cache::has($residential_complex->id . '_buildings')) {
                    $buildings = Cache::get($residential_complex->id . '_buildings');
                } else {
                    $buildings = [];
                    foreach ($residential_complex->buildings()->orderBy('order')->get() as $building) {
                        $buildings[] = [
                            'id' => $building->id,
                            'number' => $building->number,
                            'external_id' => $building->external_id,
                        ];
                    }

                    Cache::put($residential_complex->id . '_buildings', $buildings, 300);
                }

                return response()->json([
                    'id' => $residential_complex->id,
                    'name' => $residential_complex->name,
                    'external_id' => $residential_complex->external_id,
                    'buildings' => $buildings,
                ]);
            } else {
                return response()->json([
                    'message' => 'Residential Complex is not found'
                ], 404);
            }
        }

        public function getApartments(Request $request): JsonResponse
        {
            $residential_complex = ResidentialComplex::find($request->get('id'));
            if ($residential_complex) {
                if (Cache::has($residential_complex->id . '_apartments_page_' . $request->get('page', 1))) {
                    $apartments = Cache::get($residential_complex->id . '_apartments_page_' . $request->get('page', 1));
                } else {
                    $apartments_arr = $residential_complex->apartments()
                        ->where('is_active', true)
                        ->when($request->has('min_area'), function ($query) use ($request) {
                            $query->where('area', '>=', $request->get('min_area'));
                        })
                        ->when($request->has('max_area'), function ($query) use ($request) {
                            $query->where('area', '<=', $request->get('max_area'));
                        })
                        ->when($request->has('min_price'), function ($query) use ($request) {
                            $query->where('price', '>=', $request->get('min_price'));
                        })
                        ->when($request->has('max_price'), function ($query) use ($request) {
                            $query->where('price', '<=', $request->get('max_price'));
                        })
                        ->when($request->has('buildings'), function ($query) use ($request) {
                            $numbers = explode(',', $request->get('buildings'));
                            $ids = Building::whereIn('number', $numbers)->pluck('id')->toArray();

                            $query->whereIn('building_id', $ids);
                        })
                        ->when($request->has('floors'), function ($query) use ($request) {
                            $query->whereIn('floor', explode(',', $request->get('floors')));
                        })
                        ->when($request->has('rooms'), function ($query) use ($request) {
                            $query->whereIn('room_count', explode(',', $request->get('rooms')));
                        })
                        ->when($request->has('is_promotional'), function ($query) use ($request) {
                            $query->where('is_promotional', $request->get('is_promotional'));
                        })
                        ->when(!$request->has('disable_grouping'), function ($query) use ($request) {
                            $query->where('group_id', null);
                        })
                        ->when($request->has('disable_grouping'), function ($query) use ($request) {
                            if (!$request->has('disable_grouping') == 'true') {
                                $query->where('group_id', null);
                            }
                        })
                        ->orderBy('order')
                        ->paginate((int)$request->get('limit', 10));

                    $min_area = 0;
                    $max_area = 0;
                    $min_price = 0;
                    $max_price = 0;
                    $buildings = [];
                    $floors = [];
                    $rooms = [];

                    $apartments = [
                        'items' => [],
                    ];
                    foreach ($apartments_arr as $apartment) {
                        $labels = [];
                        $media_arr = [];
                        $resizes = [];
                        $tags = [];
                        foreach ($apartment->labels()->get() as $label) {
                            $labels[] = [
                                'name' => $label->name,
                                'text_color' => $label->text_color,
                                'bg_color' => $label->bg_color,
                                'order' => $label->order,
                            ];
                        }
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
                        foreach ($apartment->tags()->get() as $tag) {
                            $tags[] = [
                                'name' => $tag->name,
                                'text_color' => $tag->text_color,
                                'bg_color' => $tag->bg_color,
                                'order' => $tag->order,
                            ];
                        }

                        $apartments['items'][] = [
                            'id' => $apartment->id,
                            'area' => $apartment->area,
                            'apartment_type' => $apartment->apartment_type,
                            'building' => $apartment->building()->first()?->number,
                            'commerce_type' => $apartment->commerce_type,
                            'deadline' => $apartment->deadline,
                            'description' => $apartment->description,
                            'discount' => $apartment->discount,
                            'entrance' => $apartment->entrance,
                            'external_id' => $apartment->external_id,
                            'finishing_type' => $apartment->finishing_type,
                            'floor' => $apartment->floor,
                            'is_promotional' => $apartment->is_promotional,
                            'labels' => $labels,
                            'media' => $media_arr,
                            'name' => $apartment->name,
                            'number' => $apartment->number,
                            'parking_type' => $apartment->parking_type,
                            'plan_type' => $apartment->plan_type,
                            'price' => $apartment->price,
                            'price_per_meter' => $apartment->price_per_meter,
                            'sector' => $apartment->sector,
                            'status' => $apartment->status,
                            'tags' => $tags,
                            'type' => $apartment->type,
                        ];
                        $min_area = $min_area ? min($min_area, $apartment->area) : $apartment->area;
                        $max_area = $max_area ? max($max_area, $apartment->area) : $apartment->area;
                        $min_price = $min_price ? min($min_price, $apartment->price) : $apartment->price;
                        $max_price = $max_price ? max($max_price, $apartment->price) : $apartment->price;
                        $buildings[] = $apartment->building()->first()->number;
                        $floors[] = $apartment->floor;
                        $rooms[] = $apartment->room_count;
                    }
                    $buildings = array_unique($buildings);
                    sort($buildings);
                    $floors = array_unique($floors);
                    sort($floors);
                    $rooms = array_unique($rooms);
                    sort($rooms);

                    $apartments['filters'] = [
                        'min_price' => (int)$min_price,
                        'max_price' => (int)$max_price,
                        'min_area' => (int)$min_area,
                        'max_area' => (int)$max_area,
                        'buildings' => $buildings,
                        'floors' => $floors,
                        'rooms' => $rooms,
                        'disable_grouping' => $request->has('disable_grouping') && $request->get('disable_grouping') == 'true',
                    ];
                    $apartments['pagination'] = [
                        'current' => $apartments_arr->currentPage(),
                        'limit' => (int)$request->get('limit', 10),
                        'total' => $apartments_arr->total(),
                    ];

                    Cache::put($residential_complex->id . '_apartments_page_' . $request->get('page', 1), $apartments, 5);
                }

                return response()->json([
                    'id' => $residential_complex->id,
                    'name' => $residential_complex->name,
                    'external_id' => $residential_complex->external_id,
                    'apartments' => $apartments,
                ]);
            } else {
                return response()->json([
                    'message' => 'Residential Complex is not found'
                ], 404);
            }
        }
	}
