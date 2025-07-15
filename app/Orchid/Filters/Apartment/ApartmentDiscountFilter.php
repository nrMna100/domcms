<?php

namespace App\Orchid\Filters\Apartment;

use App\Models\Apartment;
use Illuminate\Database\Eloquent\Builder;
use Orchid\Filters\Filter;
use Orchid\Screen\Field;
use Orchid\Screen\Fields\NumberRange;

class ApartmentDiscountFilter extends Filter
{
    /**
     * The displayable name of the filter.
     *
     * @return string
     */
    public function name(): string
    {
        return 'Скидка';
    }

    /**
     * The array of matched parameters.
     *
     * @return array|null
     */
    public function parameters(): ?array
    {
        return ['discount'];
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
        $min = $this->request->has('discount') ? $this->request->get('discount')['min'] : 0;
        $max = $this->request->has('discount') ? $this->request->get('discount')['max'] : 0;

        return $builder
            ->when($this->request->has('discount'), function($query) use ($min) {
                $query->where('discount', '>=', $min);
            })
            ->when($this->request->has('discount'), function($query) use ($max) {
                $query->where('discount', '<=', $max);
            });
    }

    /**
     * Get the display fields.
     *
     * @return Field[]
     */
    public function display(): iterable
    {
        $min = Apartment::min('discount');
        $max = Apartment::max('discount');

        $value = $this->request->has('discount')
            ? $this->request->get('discount')
            : [
                'min' => $min,
                'max' => $max
            ];

        return [
            NumberRange::make('discount')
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
        $min = $this->request->get('discount')['min'] ?? 0;
        $max = $this->request->get('discount')['max'] ?? 0;

        return $this->name().': от '.$min.'% до '.$max.'%';
    }
}
