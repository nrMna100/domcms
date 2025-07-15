<?php

namespace App\Orchid\Filters\Apartment;

use Illuminate\Database\Eloquent\Builder;
use Orchid\Filters\Filter;
use Orchid\Screen\Field;
use Orchid\Screen\Fields\Switcher;

class ApartmentGroupIdFilter extends Filter
{
    /**
     * The displayable name of the filter.
     *
     * @return string
     */
    public function name(): string
    {
        return 'Скрыть планировки';
    }

    /**
     * The array of matched parameters.
     *
     * @return array|null
     */
    public function parameters(): ?array
    {
        return ['group_id'];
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
        $sign = request('group_id') ? '=' : '!=';
        return $builder->where('group_id', $sign, null);
    }

    /**
     * Get the display fields.
     *
     * @return Field[]
     */
    public function display(): iterable
    {
        return [
            Switcher::make('group_id')
                ->sendTrueOrFalse()
                ->title($this->name())
                ->value($this->request->get('group_id'))
        ];
    }

    /**
     * Value to be displayed
     */
    public function value(): string
    {
        $value = $this->request->get('group_id') ? 'да' : 'нет';
        return $this->name().': '.$value;
    }
}
