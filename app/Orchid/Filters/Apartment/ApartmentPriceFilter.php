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
            $min = isset($this->request->get('price')['min']) ? (int)$this->request->get('price')['min'] : Apartment::min('price');
            $max = isset($this->request->get('price')['max']) ? (int)$this->request->get('price')['max'] : Apartment::max('price');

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

            return [
                NumberRange::make('price')
                    ->min($min)
                    ->max($max)
                    ->title($this->name())
                    ->value($this->request->get('price'))
            ];
        }

        /**
         * Value to be displayed
         */
        public function value(): string
        {
            $min = $this->request->get('price')['min'] ?? Apartment::min('price');
            $max = $this->request->get('price')['max'] ?? Apartment::max('price');

            return $this->name().': от '.$min.'% до '.$max.'%';
        }
    }
