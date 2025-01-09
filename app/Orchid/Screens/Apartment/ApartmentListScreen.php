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
use Orchid\Screen\Components\Cells\Currency;
use Orchid\Screen\Fields\Attach;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Quill;
use Orchid\Screen\Fields\Relation;
use Orchid\Screen\Layouts\Modal;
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
            'apartments' => Apartment::where('type', 'apartment')->where('building_id', $building->id)->paginate(20),
            'commerce' => Apartment::where('type', 'commerce')->where('building_id', $building->id)->paginate(20),
            'parking' => Apartment::where('type', 'parking')->where('building_id', $building->id)->paginate(20),
            'storeroom' => Apartment::where('type', 'storeroom')->where('building_id', $building->id)->paginate(20),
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
                    Group::make([
                        Input::make('apartment.entrance')
                            ->canSee(in_array($this->type, ['apartment']))
                            ->min(1)
                            ->title('Подъезд')
                            ->type('number'),
                        Input::make('apartment.floor')
                            ->canSee(in_array($this->type, ['apartment', 'storeroom']))
                            ->min(1)
                            ->title('Этаж')
                            ->type('number'),
                        Input::make('apartment.number')
                            ->min(1)
                            ->title('Номер')
                            ->type('number'),
                    ]),
                    Group::make([
                        Input::make('apartment.area')
                            ->min(1)
                            ->title('Площадь')
                            ->type('number'),
                        Input::make('apartment.room_count')
                            ->canSee(in_array($this->type, ['apartment']))
                            ->min(0)
                            ->title('Количество комнат')
                            ->type('number')
                            ->value(0),
                    ]),
                    Group::make([
                        Input::make('apartment.price')
                            ->min(0)
                            ->title('Цена (₽)')
                            ->type('number')
                            ->value(0),
                        Input::make('apartment.price_per_meter')
                            ->min(0)
                            ->title('Цена за м² (₽)')
                            ->type('number')
                            ->value(0),
                        Input::make('apartment.discount')
                            ->min(0)
                            ->title('Скидка (%)')
                            ->type('number')
                            ->value(0),
                    ]),
                    Group::make([
                        Relation::make('apartment.plan_type')
                            ->allowAdd()
                            ->canSee(in_array($this->type, ['apartment']))
                            ->fromModel(Apartment::class, 'plan_type', 'plan_type')
                            ->title('Тип планировки'),
                        Relation::make('apartment.status')
                            ->allowAdd()
                            ->fromModel(Apartment::class, 'status', 'status')
                            ->title('Статус'),
                    ]),
                    Group::make([
                        Input::make('apartment.deadline')
                            ->canSee(in_array($this->type, ['apartment']))
                            ->title('Срок сдачи')
                            ->type('date'),
                        Relation::make('apartment.finishing_type')
                            ->allowAdd()
                            ->canSee(in_array($this->type, ['apartment']))
                            ->fromModel(Apartment::class, 'finishing_type', 'finishing_type')
                            ->title('Тип отделки'),
                    ]),
                    Quill::make('apartment.description')
                        ->title('Описание')
                        ->toolbar(["text", "color", "header", "list"]),
                    Attach::make('apartment.plan')
                        ->acceptedFiles('.gif,.jpg,.jpeg,.png')
                        ->canSee(in_array($this->type, ['apartment']))
                        ->maxCount(10)
                        ->maxSize(10)
                        ->multiple()
                        ->title('Картинки планировки (макс. 10мб.)'),
                    Group::make([
                        Input::make('apartment.order')
                            ->min(0)
                            ->title('Порядковый номер')
                            ->type('number'),
                        Input::make('apartment.external_id')
                            ->title('ID'),
                    ])

                ])
            ])
                ->applyButton('Сохранить')
                ->async('asyncGetApartment')
                ->size(Modal::SIZE_LG),
            Layout::tabs([
                'Квартиры' => Layout::table('apartments', [
                    TD::make('name', 'Название')
                        ->render(function ($apartment) {
                            return Link::make($apartment->getName())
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
        $apartment->save();

        $apartment->attachments()->syncWithoutDetaching(
            $request->input('apartment.plan', [])
        );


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
