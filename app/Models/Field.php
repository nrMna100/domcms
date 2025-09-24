<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Orchid\Platform\Concerns\Sortable;
use Orchid\Screen\AsSource;

class Field extends Model
{
	use AsSource, Sortable;

    protected $fillable = [
        'name',
        'bool_value',
        'float_value',
        'int_value',
        'string_value',
        'text_value',
        'model',
        'field_id',
        'model_id',
        'page',
        'order'
    ];

    protected $casts = [
        'bool_value' => 'boolean',
        'float_value' => 'float',
        'int_value' => 'integer',
    ];
}
