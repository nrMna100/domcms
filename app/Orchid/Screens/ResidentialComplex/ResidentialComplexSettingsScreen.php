<?php

namespace App\Orchid\Screens\ResidentialComplex;

use App\Models\ResidentialComplex;
use Illuminate\Http\Request;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Alert;
use Orchid\Support\Facades\Layout;

class ResidentialComplexSettingsScreen extends Screen
{
    public $residential_complex;

    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(ResidentialComplex $residential_complex): iterable
    {
        return [
            'residential_complex' => $residential_complex,
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return 'Настройки "' . $this->residential_complex->name . '"';
    }

    /**
     * The screen's action buttons.
     *
     * @return Action[]
     */
    public function commandBar(): iterable
    {
        return [
            Button::make('Сохранить')->icon('save')
        ];
    }

    /**
     * The screen's layout elements.
     *
     * @return Layout[]|string[]
     */
    public function layout(): iterable
    {
        return [
            Layout::block(
                Layout::rows([
                    Input::make('residential_complex.price_prefix')
                        ->title('Текст до цены'),
                    Input::make('residential_complex.price_postfix')
                        ->title('Текст после цены')
                ])
            )->title('Общие')
        ];
    }

    public function save(ResidentialComplex $residential_complex, Request $request):void
    {
        $residential_complex->fill($request->get('residential_complex'))->save();

        Alert::success('Настройки успешно сохранены');
    }
}
