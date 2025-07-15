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
        $min = $this->request->has('area') ? $this->request->get('area')['min'] : 0;
        $max = $this->request->has('area') ? $this->request->get('area')['max'] : 0;

        return $builder
            ->when($this->request->has('area'), function($query) use ($min) {
                $query->where('area', '>=', $min);
            })
            ->when($this->request->has('area'), function($query) use ($max) {
                $query->where('area', '<=', $max);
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

        $value = $this->request->has('area')
            ? $this->request->get('area')
            : [
                'min' => $min,
                'max' => $max
            ];

        return [
            NumberRange::make('area')
                ->min($min)
                ->max($max)
                ->title($this->name())
                ->value($value)
        ];
    }

    /**
     * Value to be displayed
     */
    public function value(): string
    {
        $min = $this->request->get('area')['min'] ?? 0;
        $max = $this->request->get('area')['max'] ?? 0;

        return $this->name().': от '.$min.'м² до '.$max.'м²';
    }
}
