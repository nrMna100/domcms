<?php

namespace App\Orchid\Filters\Apartment;

use App\Models\Apartment;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Orchid\Filters\Filter;
use Orchid\Screen\Field;
use Orchid\Screen\Fields\DateRange;

class ApartmentDeadlineFilter extends Filter
{
    /**
     * The displayable name of the filter.
     *
     * @return string
     */
    public function name(): string
    {
        return 'Срок сдачи';
    }

    /**
     * The array of matched parameters.
     *
     * @return array|null
     */
    public function parameters(): ?array
    {
        return ['deadline'];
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
        $start = $this->request->has('deadline') ? $this->request->get('deadline')['start'] : Carbon::now();
        $end = $this->request->has('deadline') ? $this->request->get('deadline')['end'] : Carbon::now();

        return $builder
            ->when($this->request->has('deadline'), function($query) use ($start) {
                $query->where('deadline', '>=', $start);
            })
            ->when($this->request->has('deadline'), function($query) use ($end) {
                $query->where('deadline', '<=', $end);
            });
    }

    /**
     * Get the display fields.
     *
     * @return Field[]
     */
    public function display(): iterable
    {
        $start = Apartment::min('deadline');
        $end = Apartment::max('deadline');

        $value = $this->request->has('deadline')
            ? $this->request->get('deadline')
            : [
                'start' => $start,
                'end' => $end
            ];

        return [
            DateRange::make('deadline')
                ->title($this->name())
                ->value($value)
        ];
    }

    /**
     * Value to be displayed
     */
    public function value(): string
    {
        $start = Carbon::parse($this->request->get('deadline')['start']) ?? Carbon::now();
        $end = Carbon::parse($this->request->get('deadline')['end']) ?? Carbon::now();

        return $this->name().': c '.$start->format('d-m-Y').' по '.$end->format('d-m-Y');
    }
}
