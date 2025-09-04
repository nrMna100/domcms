<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Orchid\Filters\Filterable;
use Orchid\Platform\Concerns\Sortable;
use Orchid\Screen\AsSource;

class ResidentialComplex extends Model
{
    use AsSource, Filterable, HasUuids, Sortable;

    protected $fillable = [
        'name',
        'external_id',
        'order'
    ];

    public function apartments(): HasMany
    {
        return $this->hasMany(Apartment::class);
    }

    public function buildings(): HasMany
    {
        return $this->hasMany(Building::class);
    }

    public function config(): HasMany
    {
        return $this->hasMany(Config::class);
    }
}
