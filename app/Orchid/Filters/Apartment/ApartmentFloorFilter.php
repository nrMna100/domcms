<?php

    namespace App\Orchid\Filters\Apartment;

    use App\Models\Apartment;
    use Illuminate\Database\Eloquent\Builder;
    use Orchid\Filters\Filter;
    use Orchid\Screen\Field;
    use Orchid\Screen\Fields\Relation;
    use Orchid\Screen\Fields\Select;

    class ApartmentFloorFilter extends Filter
    {
        /**
         * The displayable name of the filter.
         *
         * @return string
         */
        public function name(): string
        {
            return 'Этаж';
        }

        /**
         * The array of matched parameters.
         *
         * @return array|null
         */
        public function parameters(): ?array
        {
            return ['floor'];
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
            return $builder->whereIn('floor', $this->request->get('floor'));
        }

        /**
         * Get the display fields.
         *
         * @return Field[]
         */
        public function display(): iterable
        {
            return [
                Relation::make('floor')
                    ->fromModel(Apartment::class, 'floor', 'floor')
                    ->multiple()
                    ->title($this->name())
                    ->value($this->request->get('floor')),
            ];
        }

        /**
         * Value to be displayed
         */
        public function value(): string
        {
            return $this->name().': '.implode(',', $this->request->get('floor'));
        }
    }
