<?php

namespace App\Orchid\Filters\Apartment;

use Illuminate\Database\Eloquent\Builder;
use Orchid\Filters\Filter;
use Orchid\Screen\Field;
use Orchid\Screen\Fields\Switcher;

class ApartmentActiveFilter extends Filter
{
    /**
     * The displayable name of the filter.
     *
     * @return string
     */
    public function name(): string
    {
        return 'Активность';
    }

    /**
     * The array of matched parameters.
     *
     * @return array|null
     */
    public function parameters(): ?array
    {
        return ['is_active'];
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
        return $builder->where('is_active', $this->request->get('is_active'));
    }

    /**
     * Get the display fields.
     *
     * @return Field[]
     */
    public function display(): iterable
    {
        return [
            Switcher::make('is_active')
                ->sendTrueOrFalse()
                ->title($this->name())
                ->value($this->request->get('is_active'))
        ];
    }

    /**
     * Value to be displayed
     */
    public function value(): string
    {
        $available = $this->request->get('is_active') ? 'да' : 'нет';
        return $this->name().': '.$available;
    }
}
