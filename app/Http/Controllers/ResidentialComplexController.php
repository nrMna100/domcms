<?php

	namespace App\Http\Controllers;

	use App\Models\Apartment;
    use App\Models\Building;
    use App\Models\ResidentialComplex;
    use Illuminate\Database\Eloquent\Builder;
    use Illuminate\Http\JsonResponse;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Cache;
    use Illuminate\Support\Facades\Log;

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
                $cache_key = $this->generateCacheKey($residential_complex->id, $request);

                if (Cache::has($cache_key)) {
                    $apartments = Cache::get($cache_key);
                } else {
                    $query = Apartment::query();
                    $query->where('is_active', true);
                    $query->where('residential_complex_id', $residential_complex->id);
                    $query->when($request->has('min_area'), function ($query) use ($request) {
                        $query->where('area', '>=', floatval(str_replace(",",".",$request->get('min_area'))) - 0.009999999);
                    });
                    $query->when($request->has('max_area'), function ($query) use ($request) {
                        $query->where('area', '<=', floatval(str_replace(",",".",$request->get('max_area'))) + 0.009999999);
                    });
                    $query->when($request->has('min_price'), function ($query) use ($request) {
                        $query->where('price', '>=', $request->get('min_price'));
                    });
                    $query->when($request->has('max_price'), function ($query) use ($request) {
                        $query->where('price', '<=', $request->get('max_price'));
                    });
                    $query->when($request->has('buildings'), function ($query) use ($request, $residential_complex) {
                        $query->whereIn('building_id', $this->getBuildingIds(explode(',', $request->get('buildings')), $residential_complex->id));
                    });
                    $query->when($request->has('floors'), function ($query) use ($request) {
                        $query->whereIn('floor', explode(',', $request->get('floors')));
                    });
                    $query->when($request->has('rooms'), function ($query) use ($request) {
                        $query->whereIn('room_count', explode(',', $request->get('rooms')));
                    });
                    $query->when($request->has('is_promotional'), function ($query) use ($request) {
                        if ($request->get('is_promotional') == 'true') {
                            $query->where('is_promotional', true);
                        }
                    });
                    $query->when(!$request->has('disable_grouping'), function ($query) use ($request) {
                        $query->where('group_id', null);
                    });
                    $query->when($request->has('disable_grouping'), function ($query) use ($request) {
                        if (!$request->get('disable_grouping') == 'true') {
                            $query->where('group_id', null);
                        }
                    });
                    $apartments_query = clone $query;
                    $filter_query = clone $query;

                    $apartments = [
                        'items' => $this->processApartments($apartments_query, $request, (int)$request->get('limit', 10) < 101 ? (int)$request->get('limit', 10) : 100),
                        'filters' => $this->processFilters($filter_query, $request),
                        'pagination' => [
                            'current' => (int)$request->get('page', 1),
                            'limit' => (int)$request->get('limit', 10),
                            'total' => $query->count(),
                        ]
                    ];
                    Cache::put($cache_key, $apartments, 1);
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

        /**
         * Generate cache key
         *
         * @param string $complex_id
         * @param Request $request
         * @return string
         */
        private function generateCacheKey(string $complex_id, Request $request): string
        {
            $cache_key = $complex_id . '_page_' . $request->get('page', 1);
            $filters = [
                'min_price',
                'max_price',
                'min_area',
                'max_area',
                'buildings',
                'floors',
                'rooms',
                'is_promotional',
                'disable_grouping',
                'sort',
                'order'
            ];
            foreach ($filters as $filter) {
                if ($request->has($filter)) {
                    $cache_key .= '_' . $filter . '_' . $request->get($filter);
                }
            }

            return $cache_key;
        }

        /**
         * Process apartments query
         *
         * @param Builder $query
         * @param int $limit
         * @param int $page
         * @return array
         */
        private function processApartments(Builder $query, Request $request, int $limit = 10):array
        {

            if ($query->count()) {
                $apartments = [];
                $query->when($request->has('sort'), function($query) use($request) {
                    if (in_array($request->get('sort'), ['area', 'price'])) {
                        $query->orderBy($request->get('sort', 'area'), $request->get('order') == 'desc' ? 'desc' : 'asc');
                    }
                });

                foreach ($query->orderBy('id')->paginate($limit) as $apartment) {
                    $config = $apartment->residential_complex()->first()?->config()->first();
                    $price_formatted = $config
                        ? $config->price_prefix.' '.number_format($apartment->price, 0, '.', ' ').' '.$config->price_postix
                        : $apartment->price;
                    $price_per_meter_formatted = $config
                        ? $config->price_prefix.' '.number_format($apartment->price_per_meter, 0, '.', ' ').' '.$config->price_postix
                        : $apartment->price_per_meter;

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
                                $resizes[$children->group]['webp'] = $children?->url();
                            } else {
                                $resizes[$children->group]['original'] = $children?->url();
                            }
                        }

                        $media_arr[] = [
                            'original' => $media?->url(),
                            'webp' => $apartment->media()
                                ->where('extension', 'webp')
                                ->where('group', 'original')
                                ->where('parent_id', $media->id)
                                ->first()?->url(),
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

                    $apartments[] = [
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
                        'floors' => $apartment->floors(),
                        'is_promotional' => $apartment->is_promotional,
                        'labels' => $labels,
                        'media' => $media_arr,
                        'name' => $apartment->name,
                        'number' => $apartment->number,
                        'parking_type' => $apartment->parking_type,
                        'plan_type' => $apartment->plan_type,
                        'price' => $apartment->price,
                        'price_formatted' => $price_formatted,
                        'price_per_meter' => $apartment->price_per_meter,
                        'price_per_meter_formatted' => $price_per_meter_formatted,
                        'sector' => $apartment->sector,
                        'status' => $apartment->status,
                        'tags' => $tags,
                        'type' => $apartment->type,
                    ];
                }

                return $apartments;
            }

            return [];
        }

        /**
         * Process filters query
         *
         * @param Builder $query
         * @param Request $request
         * @return array
         */
        private function processFilters(Builder $query, Request $request):array
        {
            if ($query->count()) {
                $buildings_query = clone $query;
                $floors_query = clone $query;
                $rooms = clone $query;
                $is_promotional = clone $query;

                return [
                    'min_price' => $query->min('price'),
                    'max_price' => $query->max('price'),
                    'min_area' => $query->min('area'),
                    'max_area' => $query->max('area'),
                    'buildings' => $this->getBuildingNumbers($buildings_query->get()->unique('building_id')->pluck('building_id')->toArray()),
                    'floors' => $floors_query->where('floor', '!=', null)->orderBy('floor')->get()->unique('floor')->pluck('floor')->toArray(),
                    'rooms' => $rooms->where('room_count', '!=', null)->orderBy('room_count')->get()->unique('room_count')->pluck('room_count')->toArray(),
                    'is_promotional' => $is_promotional->where('is_promotional', true)->exists(),
                    'disable_grouping' => $request->has('disable_grouping') && $request->get('disable_grouping') == 'true',
                ];
            }

            return [];
        }

        /**
         * Get building numbers from ids
         *
         * @param array $building_ids
         * @return array
         */
        private function getBuildingNumbers(array $building_ids):array
        {
            $numbers = [];
            foreach (Building::whereIn('id', $building_ids)->get() as $building) {
                $numbers[] = (int)$building->number;
            }
            sort($numbers);

            return $numbers;
        }

        /**
         * Get building ids from numbers
         *
         * @param array $building_numbers
         * @param string $residential_complex_id
         * @return array
         */
        private function getBuildingIds(array $building_numbers, string $residential_complex_id):array
        {
            $ids = [];
            foreach (Building::whereIn('number', $building_numbers)
                         ->where('residential_complex_id', $residential_complex_id)
                         ->get() as $building) {
                $ids[] = $building->id;
            }

            return $ids;
        }
	}
