<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Collection;
use Orchid\Platform\Concerns\Sortable;
use Orchid\Screen\AsSource;

class Label extends Model
{
    use AsSource, Sortable;

    protected $fillable = [
        'name',
        'text_color',
        'bg_color',
        'order',
        'apartment_type'
    ];

    /**
     * @param Builder $query
     * @return Builder
     */
    public function scopeApartment(Builder $query): Builder
    {
        return $query->where('apartment_type', '=', 'apartment');
    }

    /**
     * @param Builder $query
     * @return Builder
     */
    public function scopeCommerce(Builder $query): Builder
    {
        return $query->where('apartment_type', 'commerce');
    }

    /**
     * @param Builder $query
     * @return Builder
     */
    public function scopeParking(Builder $query): Builder
    {
        return $query->where('apartment_type', 'parking');
    }

    /**
     * @param Builder $query
     * @return Builder
     */
    public function scopeStoreroom(Builder $query): Builder
    {
        return $query->where('apartment_type', 'storeroom');
    }
}
