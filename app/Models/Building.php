<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Orchid\Platform\Concerns\Sortable;
use Orchid\Screen\AsSource;

class Building extends Model
{
    use AsSource, HasUuids, Sortable;

    protected $fillable = [
        'number',
        'external_id',
        'residential_complex_id'
    ];

    public function apartments(): HasMany
    {
        return $this->hasMany(Apartment::class);
    }
}
