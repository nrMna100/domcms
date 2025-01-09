<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Orchid\Screen\AsSource;

class ApartmentTag extends Model
{
    use AsSource;

    protected $fillable = [
        'apartment_id',
        'tag_id',
    ];
}
