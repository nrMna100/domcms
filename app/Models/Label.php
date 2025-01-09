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
     * @param string|null $residential_complex_id
     * @return Builder
     */
    public function scopeApartment(Builder $query, string $residential_complex_id = null)
    {
        return $query->where('apartment_type', '=', 'apartment')
            ->when($residential_complex_id, function (Builder $query) use($residential_complex_id) {
                return $query
                    ->join('residential_complex_labels', function (JoinClause $join) use ($residential_complex_id) {
                        $join
                            ->on(
                            'labels.id',
                            '=',
                            'residential_complex_labels.label_id'
                            )
                            ->where('residential_complex_labels.residential_complex_id', '=', $residential_complex_id);
                    })->select('labels.name', 'labels.id');
            });
    }

    /**
     * @param Builder $query
     * @param string|null $residential_complex_id
     * @return Builder
     */
    public function scopeCommerce(Builder $query, string $residential_complex_id = null)
    {
        return $query->where('apartment_type', 'commerce')
            ->when($residential_complex_id, function (Builder $query) use($residential_complex_id) {
            return $query
                ->join('residential_complex_labels', function (JoinClause $join) use ($residential_complex_id) {
                    $join
                        ->on(
                            'labels.id',
                            '=',
                            'residential_complex_labels.label_id'
                        )
                        ->where('residential_complex_labels.residential_complex_id', '=', $residential_complex_id);
                })->select('labels.name', 'labels.id');
        });
    }

    /**
     * @param Builder $query
     * @param string|null $residential_complex_id
     * @return Builder
     */
    public function scopeParking(Builder $query, string $residential_complex_id = null)
    {
        return $query->where('apartment_type', 'parking')
            ->when($residential_complex_id, function (Builder $query) use($residential_complex_id) {
                return $query
                    ->join('residential_complex_labels', function (JoinClause $join) use ($residential_complex_id) {
                        $join
                            ->on(
                                'labels.id',
                                '=',
                                'residential_complex_labels.label_id'
                            )
                            ->where('residential_complex_labels.residential_complex_id', '=', $residential_complex_id);
                    })->select('labels.name', 'labels.id');
            });
    }

    /**
     * @param Builder $query
     * @param string|null $residential_complex_id
     * @return Builder
     */
    public function scopeStoreroom(Builder $query, string $residential_complex_id = null)
    {
        return $query->where('apartment_type', 'storeroom')
            ->when($residential_complex_id, function (Builder $query) use($residential_complex_id) {
                return $query
                    ->join('residential_complex_labels', function (JoinClause $join) use ($residential_complex_id) {
                        $join
                            ->on(
                                'labels.id',
                                '=',
                                'residential_complex_labels.label_id'
                            )
                            ->where('residential_complex_labels.residential_complex_id', '=', $residential_complex_id);
                    })->select('labels.name', 'labels.id');
            });
    }

    public function residential_complexes(): Collection
    {
        $ids = ResidentialComplexLabel::where('label_id', $this->id)->pluck('residential_complex_id')->toArray();
        return ResidentialComplex::whereIn('id', $ids)->get();
    }
}
