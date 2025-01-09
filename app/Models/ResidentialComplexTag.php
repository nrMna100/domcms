<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResidentialComplexTag extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'tag_id',
        'residential_complex_id',
    ];
}
