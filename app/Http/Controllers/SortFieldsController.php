<?php

namespace App\Http\Controllers;

use App\Models\Field;
use Illuminate\Http\Request;

class SortFieldsController extends Controller
{
    public function saveOrder(Request $request): \Illuminate\Http\JsonResponse
    {
        if ($request->has('fields')) {
            $index = 0;

            foreach ($request->get('fields') as $field) {
                Field::find($field)->update(['order' => $index]);
                $index++;
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Сортировка успешно сохранена'
        ]);
    }
}
