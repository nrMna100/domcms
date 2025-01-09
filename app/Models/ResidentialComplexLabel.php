<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResidentialComplexLabel extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'label_id',
        'residential_complex_id',
    ];
}
