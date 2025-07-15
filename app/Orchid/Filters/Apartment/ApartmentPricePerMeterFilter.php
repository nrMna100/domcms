<?php

    namespace App\Orchid\Filters\Apartment;

    use App\Models\Apartment;
    use Illuminate\Database\Eloquent\Builder;
    use Orchid\Filters\Filter;
    use Orchid\Screen\Field;
    use Orchid\Screen\Fields\NumberRange;

    class ApartmentPricePerMeterFilter extends Filter
    {
        /**
         * The displayable name of the filter.
         *
         * @return string
         */
        public function name(): string
        {
            return 'Цена за метр';
        }

        /**
         * The array of matched parameters.
         *
         * @return array|null
         */
        public function parameters(): ?array
        {
            return ['price_per_meter'];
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
            $min = $this->request->has('price_per_meter') ? $this->request->get('price_per_meter')['min'] : 0;
            $max = $this->request->has('price_per_meter') ? $this->request->get('price_per_meter')['max'] : 0;

            return $builder
                ->when($this->request->has('price_per_meter'), function($query) use ($min) {
                    $query->where('price_per_meter', '>=', $min);
                })
                ->when($this->request->has('price_per_meter'), function($query) use ($max) {
                    $query->where('price_per_meter', '<=', $max);
                });
        }

        /**
         * Get the display fields.
         *
         * @return Field[]
         */
        public function display(): iterable
        {
            $min = Apartment::min('price_per_meter');
            $max = Apartment::max('price_per_meter');

            $value = $this->request->has('price_per_meter')
                ? $this->request->get('price_per_meter')
                : [
                    'min' => $min,
                    'max' => $max
                ];

            return [
                NumberRange::make('price_per_meter')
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
            $min = $this->request->get('price_per_meter')['min'] ?? 0;
            $max = $this->request->get('price_per_meter')['max'] ?? 0;

            return $this->name().': от '.$min.'% до '.$max.'%';
        }
    }
