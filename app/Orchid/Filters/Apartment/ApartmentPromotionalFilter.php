<?php

    namespace App\Orchid\Filters\Apartment;

    use Illuminate\Database\Eloquent\Builder;
    use Orchid\Filters\Filter;
    use Orchid\Screen\Field;
    use Orchid\Screen\Fields\Switcher;

    class ApartmentPromotionalFilter extends Filter
    {
        /**
         * The displayable name of the filter.
         *
         * @return string
         */
        public function name(): string
        {
            return 'Акция';
        }

        /**
         * The array of matched parameters.
         *
         * @return array|null
         */
        public function parameters(): ?array
        {
            return ['promotional'];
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
            return $builder->where('promotional', $this->request->get('promotional'));
        }

        /**
         * Get the display fields.
         *
         * @return Field[]
         */
        public function display(): iterable
        {
            return [
                Switcher::make('promotional')
                    ->sendTrueOrFalse()
                    ->title($this->name())
                    ->value($this->request->get('promotional'))
            ];
        }

        /**
         * Value to be displayed
         */
        public function value(): string
        {
            $available = $this->request->get('promotional') ? 'да' : 'нет';
            return $this->name().': '.$available;
        }
    }
