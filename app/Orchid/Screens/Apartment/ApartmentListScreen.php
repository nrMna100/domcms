<?php

namespace App\Orchid\Screens\Apartment;

use App\Models\Apartment;
use App\Models\Building;
use App\Models\ResidentialComplex;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Http\Request;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Components\Cells\Boolean;
use Orchid\Screen\Components\Cells\Currency;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Alert;
use Orchid\Support\Facades\Layout;
use ReflectionException;

class ApartmentListScreen extends Screen
{
    public $residential_complex;
    public $building;
    public $name;
    public $type;

    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(ResidentialComplex $residential_complex, Building $building): iterable
    {
        return [
            'residential_complex' => $residential_complex,
            'building' => $building,
            'apartments' => Apartment::where('type', 'apartment')->where('building_id', $building->id)->orderBy('order')->paginate(20),
            'commerce' => Apartment::where('type', 'commerce')->where('building_id', $building->id)->orderBy('order')->paginate(20),
            'parking' => Apartment::where('type', 'parking')->where('building_id', $building->id)->orderBy('order')->paginate(20),
            'storeroom' => Apartment::where('type', 'storeroom')->where('building_id', $building->id)->orderBy('order')->paginate(20),
            'name' => 'квартиры',
            'type' => 'apartment'
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return 'Дом №'.$this->building->number;
    }

    /**
     * The screen's action buttons.
     *
     * @return Action[]
     */
    public function commandBar(): iterable
    {
        return [
            DropDown::make('Добавить')
                ->icon('plus-square')
                ->list([
                    ModalToggle::make('Квартиру')
                        ->method('addApartment')
                        ->modal('addApartmentModal')
                        ->modalTitle('Добавление новой квартиры')
                        ->parameters([
                            'type' => 'apartment'
                        ])
                        ->style('justify-content: end'),
                    ModalToggle::make('Коммерческое помещение')
                        ->method('addApartment')
                        ->modal('addApartmentModal')
                        ->modalTitle('Добавление нового коммерческого помещения')
                        ->parameters([
                            'type' => 'commerce'
                        ])
                        ->style('justify-content: end'),
                    ModalToggle::make('Паркинг')
                        ->method('addApartment')
                        ->modal('addApartmentModal')
                        ->modalTitle('Добавление нового паркинга')
                        ->parameters([
                            'type' => 'parking'
                        ])
                        ->style('justify-content: end'),
                    ModalToggle::make('Кладовую')
                        ->method('addApartment')
                        ->modal('addApartmentModal')
                        ->modalTitle('Добавление новой кладовой')
                        ->parameters([
                            'type' => 'storeroom'
                        ])
                        ->style('justify-content: end')
                ]),
        ];
    }

    /**
     * The screen's layout elements.
     *
     * @return Layout[]|string[]
     * @throws ReflectionException
     * @throws BindingResolutionException
     */
    public function layout(): iterable
    {
        return [
            Layout::modal('addApartmentModal', [
                Layout::rows([
                    Input::make('apartment.name')
                        ->title('Название'),
                    Input::make('apartment.number')
                        ->min(1)
                        ->title('Номер')
                        ->type('number'),
                    Input::make('apartment.price')
                        ->min(0)
                        ->max(1000000000)
                        ->title('Цена (₽)')
                        ->type('number')
                        ->step(0.01)
                        ->value(0),
                    Input::make('apartment.order')
                        ->min(0)
                        ->required()
                        ->title('Порядковый номер')
                        ->type('number')
                        ->value(0),
                    Input::make('apartment.external_id')
                        ->title('ID'),

                ])
            ])
                ->applyButton('Сохранить')
                ->async('asyncGetApartment'),
            Layout::tabs([
                'Квартиры' => Layout::table('apartments', [
                    TD::make('is_active', 'Активность')
                        ->usingComponent(Boolean::class)
                        ->width(100),
                    TD::make('name', 'Название')
                        ->render(function ($apartment) {
                            $name = $apartment->name;
                            if ($apartment->group_id) {
                                $name .= ' ← ';
                                $name .= $apartment->parent()->first()?->name ?? $apartment->parent()->first()->getName();
                            }
                            return Link::make($name)
                                ->icon('box-arrow-in-right')
                                ->route('platform.apartment.edit', [$this->residential_complex->id, $this->building->id, $apartment->id]);
                        }),
                    TD::make('number', 'Номер'),
                    TD::make('area', 'Площадь'),
                    TD::make('price', 'Цена')
                        ->usingComponent(Currency::class, decimals: 0, decimal_separator: '', thousands_separator: ' ', after: '₽'),

                ]),
                'Коммерческие помещения' => Layout::table('commerce', []),
                'Паркинг' => Layout::table('parking', []),
                'Кладовые' => Layout::table('storeroom', [
                    TD::make('name', 'Название')
                        ->render(function ($apartment) {
                            return Link::make($apartment->getName())
                                ->icon('box-arrow-in-right')
                                ->route('platform.apartment.edit', [$this->residential_complex->id, $this->building->id, $apartment->id]);
                        }),
                    TD::make('number', 'Номер'),
                    TD::make('price', 'Цена')
                        ->usingComponent(Currency::class, decimals: 0, decimal_separator: '', thousands_separator: ' ', after: '₽'),
                ]),
            ]),
        ];
    }

    public function asyncGetApartment(Request $request):array
    {
        $this->type = $request->get('type');

        switch ($this->type) {
            case 'commerce':
                $this->name = 'коммерческого помещения';
                break;
            case 'parking':
                $this->name = 'паркинга';
                break;

            case 'storeroom':
                $this->name = 'кладовой';
                break;

            default:
                $this->name = 'квартиры';
                break;
        }

        return [];
    }
    public function addApartment(Request $request): void
    {
        $apartment = $request->has('id') ? Apartment::find($request->get('id')) : new Apartment();
        $apartment->fill($request->get('apartment'));
        $apartment->type = $request->get('type');
        $apartment->building_id = $this->building->id;
        $apartment->residential_complex_id = $this->residential_complex->id;
        if (!$apartment->name) {
            $apartment->name = $apartment->getName();
        }
        $apartment->save();

        $message = $apartment->getName() . ' успешно ';
        switch ($request->get('type')) {
            case 'apartment':
            case 'storeroom':
                $message .= $request->has('id') ? 'обновлена' : 'добавлена';
                break;
            case 'commerce':
                $message .= $request->has('id') ? 'обновлено' : 'добавлено';
                break;
            case 'parking':
                $message .= $request->has('id') ? 'обновлён' : 'добавлен';
                break;
        }

        Alert::success($message);
    }
}
