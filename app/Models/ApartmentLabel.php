<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Orchid\Screen\AsSource;

class ApartmentLabel extends Model
{
    use AsSource;

    protected $fillable = [
        'apartment_id',
        'label_id',
    ];
}
