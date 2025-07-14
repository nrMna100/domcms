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

class ResidentialComplexConfigScreen extends Screen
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
            'config' => $residential_complex->config()->first(),
            'residential_complex' => $residential_complex
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return 'Настройки';
    }

    /**
     * The screen's action buttons.
     *
     * @return Action[]
     */
    public function commandBar(): iterable
    {
        return [
            Button::make('Сохранить')
                ->icon('save')
                ->method('save'),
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
            Layout::split([
                Layout::rows([
                    Input::make('config.price_prefix')
                        ->title('Текст до цены'),
                    Input::make('config.price_postfix')
                        ->title('Текст после цены')
                ])
            ])->ratio('50/50')
        ];
    }

    public function save(Request $request): void
    {
        $config = $this->residential_complex->config()->firstOrNew();
        $config->fill($request->get('config'))->save();

        Alert::success('Настройки ЖК успешно обновлены');
    }
}
