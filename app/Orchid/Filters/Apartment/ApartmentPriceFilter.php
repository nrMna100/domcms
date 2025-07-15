<?php

    namespace App\Orchid\Filters\Apartment;

    use App\Models\Apartment;
    use Illuminate\Database\Eloquent\Builder;
    use Orchid\Filters\Filter;
    use Orchid\Screen\Field;
    use Orchid\Screen\Fields\NumberRange;

    class ApartmentPriceFilter extends Filter
    {
        /**
         * The displayable name of the filter.
         *
         * @return string
         */
        public function name(): string
        {
            return 'Цена';
        }

        /**
         * The array of matched parameters.
         *
         * @return array|null
         */
        public function parameters(): ?array
        {
            return ['price'];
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
            $min = $this->request->has('price') ? $this->request->get('price')['min'] : 0;
            $max = $this->request->has('price') ? $this->request->get('price')['max'] : 0;

            return $builder
                ->when($this->request->has('price'), function($query) use ($min) {
                    $query->where('price', '>=', $min);
                })
                ->when($this->request->has('price'), function($query) use ($max) {
                    $query->where('price', '<=', $max);
                });
        }

        /**
         * Get the display fields.
         *
         * @return Field[]
         */
        public function display(): iterable
        {
            $min = Apartment::min('price');
            $max = Apartment::max('price');

            $value = $this->request->has('price')
                ? $this->request->get('price')
                : [
                    'min' => $min,
                    'max' => $max
                ];

            return [
                NumberRange::make('price')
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
            $min = $this->request->get('price')['min'] ?? 0;
            $max = $this->request->get('price')['max'] ?? 0;

            return $this->name().': от '.$min.'% до '.$max.'%';
        }
    }
