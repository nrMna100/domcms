<?php

namespace App\Orchid\Screens\Catalog;

use App\Http\Middleware\ShareCommonData;
use App\Models\Settings;
use Illuminate\Http\Request;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;

class SettingsScreen extends Screen
{
    public static array $types = [
        'avito_new_development_id' => 'int_value',
        'feed_generation_schedule' => 'string_value',
        'cian_development_name' => 'string_value',
        'cian_development_id' => 'int_value',
        'yandex_building_district' => 'string_value',
        'yandex_building_locality_name' => 'string_value',
        'yandex_building_name' => 'string_value',
        'yandex_building_id' => 'int_value',
        'yandex_sales_agent_phone' => 'string_value',
    ];
    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        $settings = Settings::all();
        $data = [];

        foreach (self::$types as $name => $type) {
            $data[$name] = $settings->where('name', $name)->first()?->$type;
        }

        return $data;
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
                ->canSee(auth()->user()->hasAnyAccess(['platform.access.admin', 'site.settings']))
                ->icon('save')
                ->method('save'),
        ];
    }

    /**
     * The screen's layout elements.
     *
     * @return \Orchid\Screen\Layout[]|string[]
     */
    public function layout(): iterable
    {
        return [
            Layout::accordion([
                "Параметры фидов" => [
                    Layout::rows([
                        Select::make('feed_generation_schedule')
                            ->options([
                                null => 'Не генерировать фиды',
                                'hourly' => 'Каждый час',
                                'everyTwoHours' => 'Каждые 2 часа',
                                'everyThreeHours' => 'Каждые 3 часа',
                                'everyFourHours' => 'Каждые 4 часа',
                                'everySixHours' => 'Каждые 6 часов',
                                'daily' => 'Каждый день',
                            ])
                            ->title('Частота автоматического обновления фидов'),
                    ]),
                    Layout::rows([
                        Input::make('avito_new_development_id')
                            ->help('ID объекта из XML-справочника')
                            ->title('Объект новостройки')
                            ->placeholder('23597')
                            ->type('number'),
                    ])->title("Авито"),
                    Layout::rows([
                        Input::make('cian_development_name')
                            ->help('<a href="https://feedteam.cian.tech/public/complexes-and-houses-list" target="_blank">Справочник идентификаторов ЖК и корпусов</a>.')
                            ->title('Название ЖК'),
                        Input::make('cian_development_id')
                            ->type('number')
                            ->title('Код ЖК')
                    ])->title("Циан"),
                    Layout::rows([
                        Input::make('yandex_building_district')
                            ->placeholder('Одинцовский район')
                            ->title('Район'),
                        Input::make('yandex_building_locality_name')
                            ->placeholder('Одинцово')
                            ->title('Населенный пункт'),
                        Input::make('yandex_building_name')
                            ->placeholder('Северая жемчужина')
                            ->title('Название'),
                        Input::make('yandex_building_id')
                            ->title('Идентификатор жилого комплекса в базе Яндекса')
                            ->help('Нужен чтобы объявления соответствовали правильному корпусу в ЖК.<br>
                                Указан в третьем столбце списка <a href="https://realty.yandex.ru/newbuildings.tsv" target="_blank">yandex-building-id</a>.<br>
                                Будет виден в URL карточки вашего ЖК.')
                            ->placeholder('164014')
                            ->type('number'),
                        Input::make('yandex_sales_agent_phone')
                            ->placeholder('+74951234567')
                            ->title('Номер телефона продавца')
                            ->help('Должен начинаться с +7, номера с 880 не подходят.'),
                    ])->title("Яндекс недвижимость")
                ]
            ])
        ];
    }

    public function save(Request $request): void
    {
        foreach (self::$types as $name => $type) {
            $settings = Settings::firstOrCreate(['name' => $name]);

            $settings->fill([
                'name' => $name,
                $type => $request->get($name),
            ])->save();
        }

        Toast::success('Информация успешно сохранена');
    }
}
