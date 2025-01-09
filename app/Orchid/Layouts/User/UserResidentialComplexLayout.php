<?php

	namespace App\Orchid\Layouts\User;

	use App\Models\ResidentialComplex;
    use Illuminate\Contracts\Container\BindingResolutionException;
    use Orchid\Screen\Field;
    use Orchid\Screen\Fields\Relation;
    use Orchid\Screen\Layouts\Rows;

    class UserResidentialComplexLayout extends Rows
	{
        /**
         * The screen's layout elements.
         *
         * @return Field[]
         * @throws BindingResolutionException
         */
        public function fields(): array
        {
            return [
                Relation::make('residential_complex')
                    ->fromModel(ResidentialComplex::class, 'name', 'id')
                    ->multiple(),
            ];
        }
	}
