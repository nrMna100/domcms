<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Orchid\Filters\Filterable;
use Orchid\Platform\Concerns\Sortable;
use Orchid\Screen\AsSource;

class Feed extends Model
{
    use AsSource, Filterable, Sortable;

    protected $fillable = [
        'name',
        'mime_type',
        'file_size',
        'file_name',
        'status_is_active',
        'path',
    ];
}
