<?php

    namespace App\Orchid\Filters\Apartment;

    use App\Models\Apartment;
    use Illuminate\Database\Eloquent\Builder;
    use Orchid\Filters\Filter;
    use Orchid\Screen\Field;
    use Orchid\Screen\Fields\Relation;
    use Orchid\Screen\Fields\Select;

    class ApartmentRoomCountFilter extends Filter
    {
        /**
         * The displayable name of the filter.
         *
         * @return string
         */
        public function name(): string
        {
            return 'Количество комнат';
        }

        /**
         * The array of matched parameters.
         *
         * @return array|null
         */
        public function parameters(): ?array
        {
            return ['room_count'];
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
            return $builder->whereIn('room_count', $this->request->get('room_count'));
        }

        /**
         * Get the display fields.
         *
         * @return Field[]
         */
        public function display(): iterable
        {
            return [
                Relation::make('room_count')
                    ->fromModel(Apartment::class, 'room_count', 'room_count')
                    ->multiple()
                    ->title($this->name())
                    ->value($this->request->get('room_count')),
            ];
        }

        /**
         * Value to be displayed
         */
        public function value(): string
        {
            return $this->name().': '.implode(',', $this->request->get('room_count'));
        }
    }
