<?php

	namespace App\Http\Controllers;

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
	}
