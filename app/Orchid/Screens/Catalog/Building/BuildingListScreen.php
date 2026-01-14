<?php

namespace App\Orchid\Screens\Catalog\Building;

use App\Models\Building;
use Illuminate\Http\Request;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Screen;
use Orchid\Screen\Sight;
use Orchid\Support\Facades\Alert;
use Orchid\Support\Facades\Layout;

class BuildingListScreen extends Screen
{
    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        return [
            'buildings' => Building::sorted()->get()
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return 'Список домов';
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
                ->method('addOrEditBuilding')
                ->modal('AddOrEditBuildingModal')
                ->modalTitle('Добавление нового дома')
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
            Layout::modal('AddOrEditBuildingModal', [
                Layout::rows([
                    Input::make('number')
                        ->required()
                        ->title('Номер дома'),
                    Input::make('order')
                        ->min(1)
                        ->title('Порядковый номер')
                        ->type('number'),
                    Input::make('external_id')
                        ->title('ID'),
                ]),
                Layout::view('common.unique_id')
            ])
                ->async('asyncGetBuilding')
                ->applyButton('Сохранить'),
            Layout::sortable('buildings', [
                Sight::make('name')
                    ->render(function ($building) {
                        return Link::make('Дом №' . $building->number . ' (' . $building->apartments()->count() . ' кв.)')
                            ->icon('box-arrow-in-right')
                            ->route('catalog.apartment.list', [$building->id])
                            ->style('text-decoration: none');
                    }),
                Sight::make('actions')
                    ->render(function ($building) {
                        return Group::make([
                            Button::make('Удалить')
                                ->canSee($building->apartments()->count() == 0)
                                ->confirm("Вы уверены, что хотите удалить дом №{$building->number}?")
                                ->icon('trash')
                                ->method('removeBuilding')
                                ->parameters([
                                    'id' => $building->id,
                                ])
                                ->style('text-decoration: none'),
                            ModalToggle::make('Редактировать')
                                ->icon('pencil-square')
                                ->method('addOrEditBuilding')
                                ->modal('AddOrEditBuildingModal')
                                ->modalTitle('Редактирование дома №' . $building->name)
                                ->asyncParameters([
                                    'id' => $building->id,
                                ])
                                ->style('text-decoration: none'),
                        ]);
                    }),
            ])
        ];
    }

    public function asyncGetBuilding(Request $request): iterable
    {
        $building = Building::find($request->get('id'));
        return $building ? $building->toArray() : [];
    }

    public function addOrEditBuilding(Request $request): void
    {
        $building = $request->has('id') ? Building::find($request->get('id')) : new Building();
        $building->fill([
            'number' => $request->get('number'),
            'order' => $request->get('order'),
            'external_id' => $request->get('external_id')
        ])->save();

        $message = $request->has('id') ? 'Дом №' . $request->get('number') . ' успешно обновлён' : 'Дом №' . $request->get('number') . ' успешно добавлен';
        Alert::success($message);
    }

    public function removeBuilding(Request $request): void
    {
        Building::find($request->get('id'))->delete();
        Alert::success('Дом успешно удалён');
    }
}
