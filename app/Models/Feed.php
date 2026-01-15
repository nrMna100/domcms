<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Orchid\Filters\Filterable;
use Orchid\Platform\Concerns\Sortable;
use Orchid\Screen\AsSource;

class Feed extends Model
{
    use AsSource;

    protected $fillable = [
        'name',
        'file_size',
        'status_is_active',
        'path',
    ];
}
