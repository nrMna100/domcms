<?php

namespace App\Orchid\Screens\ResidentialComplex;

use App\Models\ResidentialComplex;
use Illuminate\Http\Request;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Screen;
use Orchid\Screen\Sight;
use Orchid\Support\Facades\Alert;
use Orchid\Support\Facades\Layout;

class ResidentialComplexListScreen extends Screen
{
    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        $available_complexes = [];
        if (!auth()->user()->hasAccess('platform.access.admin')) {
            foreach (auth()->user()->permissions as $key => $value) {
                if (str_starts_with($key, 'complex') && $value === '1') {
                    $available_complexes[] = explode('.', $key)[1];
                }
            }
        }
        return [
            'residential_complexes' => sizeof($available_complexes) > 0
                ? ResidentialComplex::whereIn('id', $available_complexes)->get()
                : ResidentialComplex::all()
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return 'Список ЖК';
    }

    /**
     * The screen's action buttons.
     *
     * @return Action[]
     */
    public function commandBar(): iterable
    {
        return [
            ModalToggle::make('Добавить')
                ->icon('plus-square')
                ->method('addOrEditResidentialComplex')
                ->modal('AddOrEditResidentialComplexModal')
                ->modalTitle('Добавление нового ЖК')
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
            Layout::modal('AddOrEditResidentialComplexModal', [
                Layout::rows([
                    Input::make('name')
                        ->required()
                        ->title('Название'),
                    Input::make('order')
                        ->min(1)
                        ->title('Порядковый номер')
                        ->type('number'),
                    Input::make('external_id')
                        ->title('ID'),
                ]),
                Layout::view('common.unique_id')
            ])
                ->async('asyncGetResidentialComplex')
                ->applyButton('Сохранить'),
            Layout::sortable('residential_complexes', [
                Sight::make('')
                    ->render(function ($residential_complex) {
                        return Link::make($residential_complex->name . ' (' . $residential_complex->buildings()->count() . ' д.)')
                            ->icon('box-arrow-in-right')
                            ->route('catalog.building.list', $residential_complex->id)
                            ->style('text-decoration: none');
                    }),
                Sight::make('')
                    ->render(function ($residential_complex) {
                        return ModalToggle::make('Редактировать')
                            ->icon('pencil-square')
                            ->method('addOrEditResidentialComplex')
                            ->modal('AddOrEditResidentialComplexModal')
                            ->modalTitle("Редактирование " . $residential_complex->name)
                            ->asyncParameters([
                                'id' => $residential_complex->id,
                            ])
                            ->style('text-decoration: none');
                    })
            ])
        ];
    }

    public function asyncGetResidentialComplex(Request $request): iterable
    {
        $complex = ResidentialComplex::find($request->get('id'));
        return $complex ? $complex->toArray() : [];
    }

    public function addOrEditResidentialComplex(Request $request): void
    {
        $complex = $request->has('id') ? ResidentialComplex::find($request->get('id')) : new ResidentialComplex();
        $complex->fill([
            'name' => $request->get('name'),
            'order' => $request->get('order'),
            'external_id' => $request->get('external_id'),
        ])->save();

        $message = $request->has('id') ? $request->get('name') . ' успешно обновлён' : $request->get('name') . ' успешно добавлен';
        Alert::success($message);
    }
}
