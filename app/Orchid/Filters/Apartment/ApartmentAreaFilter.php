<?php

namespace App\Orchid\Filters\Apartment;

use App\Models\Apartment;
use Illuminate\Database\Eloquent\Builder;
use Orchid\Filters\Filter;
use Orchid\Screen\Field;
use Orchid\Screen\Fields\NumberRange;

class ApartmentAreaFilter extends Filter
{
    /**
     * The displayable name of the filter.
     *
     * @return string
     */
    public function name(): string
    {
        return 'Площадь';
    }

    /**
     * The array of matched parameters.
     *
     * @return array|null
     */
    public function parameters(): ?array
    {
        return ['area'];
    }

    /**
     * Apply to a given Eloquent query builder.
     *
     * @param Builder $builder
     *
     * @return Builder
     */
    public function run(Builder $builder): Builder
    {
        $min = isset($this->request->get('area')['min']) ? (float)$this->request->get('area')['min'] : Apartment::min('area');
        $max = isset($this->request->get('area')['max']) ? (float)$this->request->get('area')['max'] : Apartment::max('area');

        return $builder
            ->when($this->request->has('area'), function($query) use ($min) {
                $query->whereRaw('ROUND(area, 2) >=' . $min);
            })
            ->when($this->request->has('area'), function($query) use ($max) {
                $query->whereRaw('ROUND(area, 2) <=' . $max);
            });
    }

    /**
     * Get the display fields.
     *
     * @return Field[]
     */
    public function display(): iterable
    {
        $min = Apartment::min('area');
        $max = Apartment::max('area');

        return [
            NumberRange::make('area')
                ->min($min)
                ->max($max)
                ->step(0.01)
                ->title($this->name())
                ->value($this->request->get('area'))
        ];
    }

    /**
     * Value to be displayed
     */
    public function value(): string
    {
        $min = $this->request->get('area')['min'] ?? Apartment::min('area');
        $max = $this->request->get('area')['max'] ?? Apartment::max('area');

        return $this->name().': от '.$min.'м² до '.$max.'м²';
    }
}
