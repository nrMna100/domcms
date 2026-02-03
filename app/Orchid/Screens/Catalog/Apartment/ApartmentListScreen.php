<?php

namespace App\Orchid\Screens\Catalog\Apartment;

use App\Models\Apartment;
use App\Models\Building;
use App\Orchid\Filters\Apartment\ApartmentActiveFilter;
use App\Orchid\Filters\Apartment\ApartmentAreaFilter;
use App\Orchid\Filters\Apartment\ApartmentDeadlineFilter;
use App\Orchid\Filters\Apartment\ApartmentDiscountFilter;
use App\Orchid\Filters\Apartment\ApartmentEntranceFilter;
use App\Orchid\Filters\Apartment\ApartmentFinishingTypeFilter;
use App\Orchid\Filters\Apartment\ApartmentFloorFilter;
use App\Orchid\Filters\Apartment\ApartmentGroupIdFilter;
use App\Orchid\Filters\Apartment\ApartmentNumberFilter;
use App\Orchid\Filters\Apartment\ApartmentPriceFilter;
use App\Orchid\Filters\Apartment\ApartmentPricePerMeterFilter;
use App\Orchid\Filters\Apartment\ApartmentPromotionalFilter;
use App\Orchid\Filters\Apartment\ApartmentRoomCountFilter;
use App\Orchid\Filters\Apartment\ApartmentStatusFilter;
use App\Orchid\Layouts\Apartment\ApartmentSelection;
use Carbon\Carbon;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Http\Request;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Components\Cells\Boolean;
use Orchid\Screen\Components\Cells\Currency;
use Orchid\Screen\Fields\DateTimer;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Alert;
use Orchid\Support\Facades\Layout;
use PhpOffice\PhpSpreadsheet\IOFactory;
use ReflectionException;

class ApartmentListScreen extends Screen
{

    public $building;
    public $name;
    public $type;

    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(Building $building): iterable
    {
        return [
            'building' => $building,
            'apartments' => Apartment::where('type', 'apartment')
                ->where('building_id', $building->id)
                ->filters([
                    ApartmentActiveFilter::class,
                    ApartmentAreaFilter::class,
                    ApartmentDeadlineFilter::class,
                    ApartmentDiscountFilter::class,
                    ApartmentEntranceFilter::class,
                    ApartmentFinishingTypeFilter::class,
                    ApartmentFloorFilter::class,
                    ApartmentGroupIdFilter::class,
                    ApartmentNumberFilter::class,
                    ApartmentPriceFilter::class,
                    ApartmentPricePerMeterFilter::class,
                    ApartmentPromotionalFilter::class,
                    ApartmentRoomCountFilter::class,
                    ApartmentStatusFilter::class
                ])
                ->orderBy('order')->paginate(20),
            'commerce' => Apartment::where('type', 'commerce')
                ->where('building_id', $building->id)
                ->filters([
                    ApartmentActiveFilter::class,
                    ApartmentAreaFilter::class,
                    ApartmentDeadlineFilter::class,
                    ApartmentDiscountFilter::class,
                    ApartmentEntranceFilter::class,
                    ApartmentFinishingTypeFilter::class,
                    ApartmentFloorFilter::class,
                    ApartmentGroupIdFilter::class,
                    ApartmentNumberFilter::class,
                    ApartmentPriceFilter::class,
                    ApartmentPricePerMeterFilter::class,
                    ApartmentPromotionalFilter::class,
                    ApartmentRoomCountFilter::class,
                    ApartmentStatusFilter::class
                ])
                ->orderBy('order')->paginate(20),
            'parking' => Apartment::where('type', 'parking')
                ->where('building_id', $building->id)
                ->filters([
                    ApartmentActiveFilter::class,
                    ApartmentAreaFilter::class,
                    ApartmentDeadlineFilter::class,
                    ApartmentDiscountFilter::class,
                    ApartmentEntranceFilter::class,
                    ApartmentFinishingTypeFilter::class,
                    ApartmentFloorFilter::class,
                    ApartmentGroupIdFilter::class,
                    ApartmentNumberFilter::class,
                    ApartmentPriceFilter::class,
                    ApartmentPricePerMeterFilter::class,
                    ApartmentPromotionalFilter::class,
                    ApartmentRoomCountFilter::class,
                    ApartmentStatusFilter::class
                ])
                ->orderBy('order')->paginate(20),
            'storeroom' => Apartment::where('type', 'storeroom')
                ->where('building_id', $building->id)
                ->filters([
                    ApartmentActiveFilter::class,
                    ApartmentAreaFilter::class,
                    ApartmentDeadlineFilter::class,
                    ApartmentDiscountFilter::class,
                    ApartmentEntranceFilter::class,
                    ApartmentFinishingTypeFilter::class,
                    ApartmentFloorFilter::class,
                    ApartmentGroupIdFilter::class,
                    ApartmentNumberFilter::class,
                    ApartmentPriceFilter::class,
                    ApartmentPricePerMeterFilter::class,
                    ApartmentPromotionalFilter::class,
                    ApartmentRoomCountFilter::class,
                    ApartmentStatusFilter::class
                ])
                ->orderBy('order')->paginate(20),
            'name' => 'квартиры',
            'type' => 'apartment',
            'feed' => $building->feed,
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
            DropDown::make('Обновить параметры фида')
                ->icon('arrow-repeat')
                ->list([
                    ModalToggle::make('Авито')
                        ->method('updateFeedParams')
                        ->modal('avitoFeedParamsModal')
                        ->modalTitle('Обновление параметров фида Авито'),
                    ModalToggle::make('Циан')
                        ->method('updateFeedParams')
                        ->modal('cianFeedParamsModal')
                        ->modalTitle('Обновление параметров фида Циан'),
                  ModalToggle::make('Яндекс Недвижимость')
                      ->method('updateFeedParams')
                      ->modal('yandexFeedParamsModal')
                      ->modalTitle('Обновление параметров фида Яндекс недвижимости')
                ]),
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
            DropDown::make('Импорт')
                ->icon('upload')
                ->list([
                    ModalToggle::make('Квартир')
                        ->method('importApartment')
                        ->modal('importApartmentModal')
                        ->modalTitle('Импорт квартир')
                        ->parameters([
                            'type' => 'apartment'
                        ])
                        ->style('justify-content: end'),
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
            Layout::modal('avitoFeedParamsModal', [
                Layout::rows([
                    Select::make('feed.avito_house_type')
                        ->options([
                            'Кирпичный' => 'Кирпичный',
                            'Панельный'  => 'Панельный',
                            'Блочный'  => 'Блочный',
                            'Монолитный'  => 'Монолитный',
                            'Монолитно-кирпичный'  => 'Монолитно-кирпичный',
                        ])
                        ->title('Тип дома')
                ])
            ])
                ->applyButton('Сохранить'),
            Layout::modal('yandexFeedParamsModal', [
                Layout::rows([
                    Input::make('feed.yandex_house_id')
                        ->title('Идентификатор корпуса жилого комплекса в базе Яндекса.')
                        ->help('Нужен чтобы объявления соответствовали правильному корпусу в ЖК.<br>Указан в седьмом столбце списка <a href="https://realty.yandex.ru/newbuildings.tsv" target="_blank">yandex-building-id</a>.'),
                    Input::make('feed.yandex_address')
                        ->title('Адрес')
                        ->help('Укажите адрес точно как на <a href="https://yandex.ru/maps/-/CCU1j4GOhD" target="_blank">Яндекс Картах</a>.'),
                    Input::make('feed.yandex_lat_coord')
                        ->title('Координаты местоположения — Широта')
                        ->max(90)
                        ->min(-90)
                        ->step(0.000001)
                        ->type('number'),
                    Input::make('feed.yandex_lng_coord')
                        ->title('Координаты местоположения — Долгота')
                        ->max(180)
                        ->min(-180)
                        ->step(0.000001)
                        ->type('number'),
                    DateTimer::make('feed.yandex_built_year')
                        ->title('Год сдачи (год постройки).')
                        ->format('Y')
                        ->help('Обязательный элемент для домов (жилищных комплексов), которые были сданы менее 5 лет назад или будут сданы в будущем.'),
                    Select::make('feed.yandex_building_state')
                        ->options([
                            'built' => 'Дом построен, но не сдан',
                            'hand-over'  => 'Сдан в эксплуатацию',
                            'unfinished'  => 'Строится',
                        ])
                        ->title('Стадия строительства дома.')
                        ->help('built (дом построен, но не сдан)<br>
                            hand-over (сдан в эксплуатацию)<br>
                            unfinished (строится)<br>
                            Если значения built-year и ready-quarter указаны в прошедшем времени, для элемента building-state следует передавать значение hand-over.'),
                    Select::make('feed.yandex_ready_quarter')
                        ->options([
                            1 => 1,
                            2 => 2,
                            3 => 3,
                            4 => 4,
                        ])
                        ->title('Квартал сдачи дома.')
                ])
            ])
                ->applyButton('Сохранить'),
            Layout::modal('cianFeedParamsModal', [
                Layout::rows([
                    Input::make('feed.cian_building_name')
                        ->title('Название корпуса'),
                    Input::make('feed.cian_building_id')
                        ->title('ID корпуса')
                        ->type("number")
                        ->help('<a href="https://feedteam.cian.tech/public/complexes-and-houses-list" target="_blank">Справочник идентификаторов ЖК и корпусов</a>.'),
                    Input::make('feed.cian_address')
                        ->title('Адрес объекта недвижимости')
                        ->help('Укажите адрес точно как на <a href="https://yandex.ru/maps/-/CCU1j4GOhD" target="_blank">Яндекс Картах</a>.'),
                    Group::make([
                        Input::make('feed.cian_phone_country_code')
                            ->title('Код страны телефона')
                            ->placeholder("+7"),
                        Input::make('feed.cian_phone_number')
                            ->title('Номер телефона')
                            ->placeholder("9261234567"),
                    ]),
                    Input::make('feed.cian_lat_coord')
                        ->title('Координаты местоположения объекта — Широта')
                        ->max(90)
                        ->min(-90)
                        ->step(0.000001)
                        ->type('number'),
                    Input::make('feed.cian_lng_coord')
                        ->title('Координаты местоположения объекта — Долгота')
                        ->max(180)
                        ->min(-180)
                        ->step(0.000001)
                        ->type('number'),
                ])
            ])
                ->applyButton('Сохранить'),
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
            Layout::modal('importApartmentModal', [
                Layout::rows([
                    Input::make('file')
                        ->accept('.csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel')
                        ->type('file')
                        ->title('Файл')
                        ->required()
                        ->help('
							<style>
								.help {
									    width: 100%;
                                        border: 1px solid #d3d6da;
								}
								.help th,
								.help td {
									padding: 4px 8px;
									border: 1px solid #d3d6da;
								}
							</style>
							<div class="mt-4">
							  Ключ - название колонки в таблице</br>
							  Обязательность - можно ли оставлять пустым значение поля
                            </div>
							<table class="help mt-2">
								<thead>
									<tr>
										<th>Ключ</th>
										<th>Наименование</th>
										<th>Обязательность</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td>area</td>
										<td>Площадь (число)</td>
										<td>Нет</td>
									</tr>
									<tr>
										<td>deadline</td>
										<td>Дата (строка, формат - 2025-01-31)</td>
										<td>Нет</td>
									</tr>
									<tr>
										<td>description</td>
										<td>Описание (строка)</td>
										<td>Нет</td>
									</tr>
									<tr>
										<td>discount</td>
										<td>Скидка (%) (число)</td>
										<td>Нет</td>
									</tr>
									<tr>
										<td>entrance</td>
										<td>Подъезд (число)</td>
										<td>Нет</td>
									</tr>
									<tr>
										<td>finishing_type</td>
										<td>Тип отделки (строка)</td>
										<td>Нет</td>
									</tr>
									<tr>
										<td>is_active</td>
										<td>Активность (число - 0,1)</td>
										<td>Нет</td>
									</tr>
									<tr>
										<td>is_promotional</td>
										<td>Акция (число - 0,1)</td>
										<td>Нет</td>
									</tr>
									<tr>
										<td>name</td>
										<td>Название (строка)</td>
										<td>Нет</td>
									</tr>
									<tr>
										<td>number</td>
										<td>Номер (число)</td>
										<td>Да</td>
									</tr>
									<tr>
										<td>order</td>
										<td>Порядковый номер (число)</td>
										<td>Нет</td>
									</tr>
									<tr>
										<td>plan_type</td>
										<td>Тип планировки (строка)</td>
										<td>Нет</td>
									</tr>
									<tr>
										<td>price</td>
										<td>Цена (число)</td>
										<td>Нет</td>
									</tr>
									<tr>
										<td>price_per_meter</td>
										<td>Цена за м² (число)</td>
										<td>Нет</td>
									</tr>
									<tr>
										<td>room_count</td>
										<td>Количество комнат (число)</td>
										<td>Нет</td>
									</tr>
									<tr>
										<td>status</td>
										<td>Статус (строка)</td>
										<td>Нет</td>
									</tr>
								</tbody>
							</table>'
                        )
                ])
            ])
                ->applyButton('Импортировать'),
            ApartmentSelection::class,
            Layout::tabs([
                'Шахматка' => Layout::view('orchid.layouts.building_grid', [
                    'apartments_by_entrances' => $this->getApartmentsByEntrances(),
                    'building_id' => $this->building?->id,
                ]),
                'Помещения' => Layout::table('apartments', [
                    TD::make('is_active', '')
                        ->usingComponent(Boolean::class)
                        ->width(10),
                    TD::make('name', 'Название')
                        ->render(function ($apartment) {
                            $name = $apartment->name;
                            if ($apartment->group_id) {
                                $name .= ' ← ';
                                $name .= $apartment->parent()->first()?->name ?? $apartment->parent()->first()->getName();
                            }
                            return Link::make($name)
                                ->icon('box-arrow-in-right')
                                ->route('catalog.apartment.edit', [$this->building?->id, $apartment->id]);
                        }),
                    TD::make('number', 'Номер')
                        ->alignRight()
                        ->sort()
                        ->width(150),
                    TD::make('area', 'Площадь')
                        ->alignRight()
                        ->sort()
                        ->width(150),
                    TD::make('price', 'Цена')
                        ->alignRight()
                        ->sort()
                        ->usingComponent(Currency::class, decimals: 0, decimal_separator: '', thousands_separator: ' ', after: '₽')
                        ->width(150),
                    TD::make('id', 'Действия')
                        ->render(function ($apartment) {
                            return Group::make([
                                Button::make('Удалить')
                                    ->confirm("Уверены, что хотите удалить \"{$apartment->getName()}\"?")
                                    ->icon('trash')
                                    ->method('removeApartment')
                                    ->parameters([
                                        'id' => $apartment->id
                                    ]),
                                Button::make('Клонировать')
                                    ->icon('copy')
                                    ->method('cloneApartment')
                                    ->parameters([
                                        'id' => $apartment->id
                                    ])
                            ]);
                        })
                        ->alignRight()
                        ->width(10)
                ]),
                'Коммерческие помещения' => Layout::table('commerce', [
                    TD::make('name', 'Название')
                        ->render(function ($apartment) {
                            return Link::make($apartment->getName())
                                ->icon('box-arrow-in-right')
                                ->route('catalog.apartment.edit', [$this->building->id, $apartment->id]);
                        }),
                    TD::make('number', 'Номер')
                        ->alignRight()
                        ->width(150),
                    TD::make('price', 'Цена')
                        ->alignRight()
                        ->usingComponent(Currency::class, decimals: 0, decimal_separator: '', thousands_separator: ' ', after: '₽')
                        ->width(150),
                ]),
                'Паркинг' => Layout::table('parking', [
                    TD::make('name', 'Название')
                        ->render(function ($apartment) {
                            return Link::make($apartment->getName())
                                ->icon('box-arrow-in-right')
                                ->route('catalog.apartment.edit', [$this->building->id, $apartment->id]);
                        }),
                    TD::make('number', 'Номер')
                        ->alignRight()
                        ->width(150),
                    TD::make('price', 'Цена')
                        ->alignRight()
                        ->usingComponent(Currency::class, decimals: 0, decimal_separator: '', thousands_separator: ' ', after: '₽')
                        ->width(150),
                ]),
                'Кладовые' => Layout::table('storeroom', [
                    TD::make('name', 'Название')
                        ->render(function ($apartment) {
                            return Link::make($apartment->getName())
                                ->icon('box-arrow-in-right')
                                ->route('catalog.apartment.edit', [$this->building->id, $apartment->id]);
                        }),
                    TD::make('number', 'Номер')
                        ->alignRight()
                        ->width(150),
                    TD::make('price', 'Цена')
                        ->alignRight()
                        ->usingComponent(Currency::class, decimals: 0, decimal_separator: '', thousands_separator: ' ', after: '₽')
                        ->width(150),
                ]),
            ]),
        ];
    }

    private function getApartmentsByEntrances(): array
    {
        $ordered_apartments = Apartment::where('building_id', $this->building?->id)
            ->select(['id', 'entrance', 'floor', 'name', 'number', 'price', 'discount', 'area', 'room_count', 'status', 'type'])
            ->orderBy('entrance')
            ->orderBy('floor', 'desc')
            ->orderBy('number')
            ->get();

        $apartments_by_entrances = [];

        foreach ($ordered_apartments as $apartment) {
            $apartments_by_entrances[$apartment->entrance][$apartment->floor][] = $apartment;
        }

        return $apartments_by_entrances;
    }
    public function asyncGetApartment(Request $request):array
    {
        $this->type = $request->get('type');

        $this->name = match ($this->type) {
            'apartment' => 'квартиры',
            'commerce' => 'коммерческого помещения',
            'parking' => 'паркинга',
            'storeroom' => 'кладовой',
            default => '',
        };

        return [];
    }

    public function addApartment(Request $request): void
    {
        $apartment = $request->has('id') ? Apartment::find($request->get('id')) : new Apartment();
        $apartment->fill($request->get('apartment'));
        $apartment->type = $request->get('type');
        $apartment->building_id = $this->building->id;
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

    public function cloneApartment(Request $request): void
    {
        $apartment = Apartment::find($request->get('id'));

        $cloneApartment = $apartment->replicate();
        $cloneApartment->name = $apartment->getName() . '(копия)';
        $cloneApartment->save();

        $name = $apartment->getName();
        $message = match ($apartment->type) {
            'apartment', 'storeroom' => $name . ' успешно клонирована',
            'commerce' => $name . ' успешно клонировано',
            'default' => $name . ' успешно клонирован',
        };
        Alert::success($message);
    }

    public function updateFeedParams(Request $request): void
    {
        $this->building?->feed()->updateOrCreate([], $request->get('feed', []));
    }

    public function importApartment(Request $request): void
    {
        if ($request->file('file')) {
            $spreadsheet = IOFactory::load($request->file('file'));

            $worksheet  = $spreadsheet->getActiveSheet();
            $rows       = $worksheet->toArray();
            $headers    = array_shift($rows);
            $processed  = 0;

            if (in_array('number', $headers) === false) {
                Alert::error('В файле не найдена колонка с номером - "number"');
            } else {
                $area_index = array_search('area', $headers);
                $deadline_index = array_search('deadline', $headers);
                $description_index = array_search('description', $headers);
                $discount_index = array_search('discount', $headers);
                $entrance_index = array_search('entrance', $headers);
                $finishing_type_index = array_search('finishing_type', $headers);
                $floor_index = array_search('floor', $headers);
                $is_active_index = array_search('is_active', $headers);
                $is_promotional_index = array_search('is_promotional', $headers);
                $number_index = array_search('number', $headers);
                $order_index = array_search('order', $headers);
                $plan_type_index = array_search('plan_type', $headers);
                $price_index = array_search('price', $headers);
                $price_per_meter_index = array_search('price_per_meter', $headers);
                $room_count_index = array_search('room_count', $headers);
                $status_index = array_search('status', $headers);

                foreach ($rows as $row) {
                    if ($number_index >= 0 && $row[$number_index]) {
                        $area = (($area_index || $area_index == 0) && $row[$area_index]) ? preg_replace("/[^0-9]/", '', $row[$area_index]) : 0;
                        $deadline = (($deadline_index || $deadline_index == 0) && $row[$deadline_index]) ?  Carbon::parse($row[$deadline_index])->format('Y-m-d') : null;
                        $description = (($description_index || $description_index == 0) && $row[$description_index]) ?  $row[$description_index] : null;
                        $discount = (($discount_index || $discount_index == 0) && $row[$discount_index]) ? preg_replace("/[^0-9]/", '', $row[$discount_index]) : 0;
                        $entrance = (($entrance_index || $entrance_index == 0) && $row[$entrance_index]) ? preg_replace("/[^0-9]/", '', $row[$entrance_index]) : null;
                        $finishing_type = (($finishing_type_index || $finishing_type_index == 0) && $row[$finishing_type_index]) ?  $row[$finishing_type_index] : null;
                        $floor = (($floor_index || $floor_index == 0) && $row[$floor_index]) ? preg_replace("/[^0-9]/", '', $row[$floor_index]) : 0;
                        $is_active = ($is_active_index || $is_active_index == 0) && (int)$row[$is_active_index] ?? null;
                        $is_promotional = ($is_promotional_index || $is_promotional_index == 0) && (int)$row[$is_promotional_index] ?? null;
                        $number = preg_replace("/[^0-9]/", '', $row[$floor_index]) ?? null;
                        $order = (($order_index || $order_index == 0) && $row[$order_index]) ? preg_replace("/[^0-9]/", '', $row[$order_index]) : 0;
                        $plan_type = (($plan_type_index || $plan_type_index == 0) && $row[$plan_type_index]) ?  $row[$plan_type_index] : null;
                        $price = (($price_index || $price_index == 0) && $row[$price_index]) ? preg_replace("/[^0-9]/", '', $row[$price_index]) : 0;
                        $price_per_meter = (($price_per_meter_index || $price_per_meter_index == 0) && $row[$price_per_meter_index]) ? preg_replace("/[^0-9]/", '', $row[$price_per_meter_index]) : 0;
                        $room_count = (($room_count_index || $room_count_index == 0) && $row[$room_count_index]) ? preg_replace("/[^0-9]/", '', $row[$room_count_index]) : 0;
                        $status = (($status_index || $status_index == 0) && $row[$status_index]) ?  $row[$status_index] : null;

                        Apartment::create([
                            'area' => $area,
                            'building_id' => $this->building->id,
                            'deadline' => $deadline,
                            'description' => $description,
                            'discount' => $discount,
                            'entrance' => $entrance,
                            'finishing_type' => $finishing_type,
                            'floor' => $floor,
                            'is_active' => $is_active,
                            'is_promotional' => $is_promotional,
                            'number' => $number,
                            'order' => $order,
                            'plan_type' => $plan_type,
                            'price' => $price,
                            'price_per_meter' => $price_per_meter,
                            'room_count' => $room_count,
                            'status' => $status,
                            'type' => $request->get('type'),
                        ]);

                        $processed++;
                    }
                }
            }

            if ($processed) {
                $type = match ($request->get('type')) {
                    'apartment' => 'квартир',
                    'commerce'  => 'комерческих помещений',
                    'parking'   => 'паркингов',
                    'storeroom' => 'кладовых',
                };
                Alert::success("Импорт успешно завершён. Импортировано {$type} - {$processed}");
            }
        }
    }

    public function removeApartment(Request $request):void
    {
        $apartment = Apartment::find($request->get('id'));

        $name = $apartment->getName();
        $message = match ($apartment->type) {
          'apartment', 'storeroom' => $name . ' успешно удалена',
          'commerce' => $name . ' успешно удалено',
          'default' => $name . ' успешно удалён',
        };

        $apartment->delete();

        Alert::success($message);
    }
}
