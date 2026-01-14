<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Orchid\Platform\Concerns\Sortable;
use Orchid\Screen\AsSource;

class Building extends Model
{
    use AsSource, HasUuids, Sortable;

    protected $fillable = [
        'number',
        'external_id',
        'floors',
    ];

    public function apartments(): HasMany
    {
        return $this->hasMany(Apartment::class);
    }

    public function feed(): HasOne
    {
        return $this->hasOne(BuildingFeedParams::class, 'building_id', 'id');
    }
}
