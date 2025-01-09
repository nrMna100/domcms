<?php

namespace App\Orchid\Screens\ResidentialComplex;

use App\Models\ResidentialComplex;
use App\Models\User;
use App\Models\UserResidentialComplex;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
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
        $user = User::find(Auth::id());
        $is_admin = $user->hasAccess('platform.access.admin');
        if (!$is_admin) {
            $residential_complex_ids = UserResidentialComplex::where('user_id', Auth::id())->pluck('residential_complex_id')->toArray();
            $residential_complexes = ResidentialComplex::whereIn('id', $residential_complex_ids)->sorted()->get();
        } else {
            $residential_complexes = ResidentialComplex::sorted()->get();
        }

        return [
            'residential_complexes' => $residential_complexes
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
                            ->route('platform.building.list', $residential_complex->id)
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
                    }),
                Sight::make('')
                    ->render(function ($residential_complex) {
                        return Button::make('Удалить')
                            ->icon('trash')
                            ->method('removeResidentialComplex')
                            ->parameters([
                                'id' => $residential_complex->id,
                            ])
                            ->style('text-decoration: none');
                    }),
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

        $user_residential_complex = UserResidentialComplex::where('user_id', Auth::id())
            ->where('residential_complex_id', $complex->id)->firstOrNew();
        $user_residential_complex->fill([
            'residential_complex_id' => $complex->id,
            'user_id' => Auth::id(),
        ])->save();

        $message = $request->has('id') ? $request->get('name') . ' успешно обновлён' : $request->get('name') . ' успешно добавлен';
        Alert::success($message);
    }

    public function removeResidentialComplex(Request $request): void
    {
        ResidentialComplex::find($request->get('id'))->delete();
        Alert::success('ЖК успешно удалён');
    }
}
