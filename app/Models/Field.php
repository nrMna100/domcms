<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Field extends Model
{
    protected $fillable = [
        'name',
        'bool_value',
        'float_value',
        'int_value',
        'string_value',
        'text_value',
        'model',
        'field_id',
    ];

    protected $casts = [
        'bool_value' => 'boolean',
        'float_value' => 'float',
        'int_value' => 'integer',
    ];
}
