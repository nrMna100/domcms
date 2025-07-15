<?php

    namespace App\Orchid\Filters\Apartment;

    use App\Models\Apartment;
    use Illuminate\Database\Eloquent\Builder;
    use Orchid\Filters\Filter;
    use Orchid\Screen\Field;
    use Orchid\Screen\Fields\Relation;
    use Orchid\Screen\Fields\Select;

    class ApartmentStatusFilter extends Filter
    {
        /**
         * The displayable name of the filter.
         *
         * @return string
         */
        public function name(): string
        {
            return 'Статус';
        }

        /**
         * The array of matched parameters.
         *
         * @return array|null
         */
        public function parameters(): ?array
        {
            return ['status'];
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
            return $builder->whereIn('status', $this->request->get('status'));
        }

        /**
         * Get the display fields.
         *
         * @return Field[]
         */
        public function display(): iterable
        {
            return [
                Relation::make('status')
                    ->fromModel(Apartment::class, 'status', 'status')
                    ->multiple()
                    ->title($this->name())
                    ->value($this->request->get('status')),
            ];
        }

        /**
         * Value to be displayed
         */
        public function value(): string
        {
            return $this->name().': '.implode(',', $this->request->get('status'));
        }
    }
