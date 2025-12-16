<?php

namespace App\Orchid\Screens\Pages\Main;

use App\Models\Field;
use App\Orchid\Layouts\Page\ButtonColorsLayout;
use App\Orchid\Layouts\Page\DataSourceListener;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Http\Request;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;

class ApartmentsScreen extends Screen
{

    /**
     * Список полей, которые передаются в контроллер для Vue
     * При добавлении в экран новых полей обязательно добавить их в этот массив
     * @var array|string[]
     */
    public static array $additional_fields = [
        'block_title' => 'string_value',
        'block_menu_label' => 'string_value',
        'block_bottom_margin' => 'bool_value',

        'data_source' => 'string_value',
        'domoplaner_feed_id' => 'string_value',
        'main_color' => 'string_value',
        'rooms_count_label' => 'string_value',
        'building_number_label' => 'string_value',
        'area_label' => 'string_value',
        'cost_label' => 'string_value',
        'floors_label' => 'string_value',
        'action_filter_label' => 'string_value',
        'clear_filter_label' => 'string_value',
        'search_results_prefix' => 'string_value',
        'close_menu_label' => 'string_value',
        'filter_title_label' => 'string_value',
        'clear_filter_mobile_label' => 'string_value',

        'open_filter_label' => 'string_value',
        'open_filter_background_color' => 'string_value',
        'open_filter_label_color' => 'string_value',
        'open_filter_border_color' => 'string_value',
        'open_filter_icon_fill_color' => 'string_value',
        'open_filter_icon_border_color' => 'string_value',
        'open_filter_background_hover_color' => 'string_value',
        'open_filter_label_hover_color' => 'string_value',
        'open_filter_border_hover_color' => 'string_value',
        'open_filter_icon_fill_hover_color' => 'string_value',
        'open_filter_icon_border_hover_color' => 'string_value',

        'modal_title' => 'string_value',
        'modal_subtitle' => 'string_value',
        'modal_submit_label' => 'string_value',
        'modal_submit_yandex_goal' => 'string_value',
        'modal_action_button_label' => 'string_value',

        'modal_submit_background_color' => 'string_value',
        'modal_submit_label_color' => 'string_value',
        'modal_submit_border_color' => 'string_value',
        'modal_submit_icon_fill_color' => 'string_value',
        'modal_submit_icon_border_color' => 'string_value',
        'modal_submit_background_hover_color' => 'string_value',
        'modal_submit_label_hover_color' => 'string_value',
        'modal_submit_border_hover_color' => 'string_value',
        'modal_submit_icon_fill_hover_color' => 'string_value',
        'modal_submit_icon_border_hover_color' => 'string_value',

        'discount_label' => 'string_value',
        'filter_submit_label' => 'string_value',

        'open_modal_background_color' => 'string_value',
        'open_modal_label_color' => 'string_value',
        'open_modal_border_color' => 'string_value',
        'open_modal_icon_fill_color' => 'string_value',
        'open_modal_icon_border_color' => 'string_value',
        'open_modal_background_hover_color' => 'string_value',
        'open_modal_label_hover_color' => 'string_value',
        'open_modal_border_hover_color' => 'string_value',
        'open_modal_icon_fill_hover_color' => 'string_value',
        'open_modal_icon_border_hover_color' => 'string_value',

        'submit_filter_background_color' => 'string_value',
        'submit_filter_label_color' => 'string_value',
        'submit_filter_border_color' => 'string_value',
        'submit_filter_icon_fill_color' => 'string_value',
        'submit_filter_icon_border_color' => 'string_value',
        'submit_filter_background_hover_color' => 'string_value',
        'submit_filter_label_hover_color' => 'string_value',
        'submit_filter_border_hover_color' => 'string_value',
        'submit_filter_icon_fill_hover_color' => 'string_value',
        'submit_filter_icon_border_hover_color' => 'string_value',

        'show_more_label' => 'string_value',
        'show_more_background_color' => 'string_value',
        'show_more_label_color' => 'string_value',
        'show_more_border_color' => 'string_value',
        'show_more_icon_fill_color' => 'string_value',
        'show_more_icon_border_color' => 'string_value',
        'show_more_background_hover_color' => 'string_value',
        'show_more_label_hover_color' => 'string_value',
        'show_more_border_hover_color' => 'string_value',
        'show_more_icon_fill_hover_color' => 'string_value',
        'show_more_icon_border_hover_color' => 'string_value',
    ];

    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        $parent = Field::where([
            'page' => 'main',
            'string_value' => 'apartments'
        ])->first();

        // Базовые данные
        $data = [];

        // Дополнительные поля
        foreach (self::$additional_fields as $name => $type) {
            $data[$name] = $parent->fields()->where('name', $name)->first()?->$type;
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
        return 'Квартиры';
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
                [
                    Layout::accordion([
                        'Лейблы' => Layout::rows([
                            Group::make([
                                Input::make('rooms_count_label')
                                    ->title('Количество комнат'),
                                Input::make('building_number_label')
                                    ->title('Номер дома'),
                                Input::make('area_label')
                                    ->title('Площадь'),
                                Input::make('cost_label')
                                    ->title('Стоимость'),
                                Input::make('floors_label')
                                    ->title('Этажи'),
                            ]),
                            Group::make([
                                Input::make('action_filter_label')
                                    ->title('Фильтр «Только по акции»'),
                                Input::make('clear_filter_label')
                                    ->title('Кнопка сброса фильтра (desktop)'),
                                Input::make('search_results_prefix')
                                    ->title('Префикс количества найденных квартир'),
                            ]),
                            Group::make([
                                Input::make('close_menu_label')
                                    ->title('Кнопка закрытия меню'),
                                Input::make('filter_title_label')
                                    ->title('Заголовок в мобильной версии'),
                                Input::make('clear_filter_mobile_label')
                                    ->title('Кнопка сброса фильтра (mobile)'),
                            ]),
                        ]),
                        'Карточка квартиры' => [
                            Layout::rows([
                                Group::make([
                                    Input::make('modal_action_button_label')
                                        ->title('Лейбл кнопки модального окна'),
                                    Input::make('modal_submit_yandex_goal')
                                        ->title('Уникальная цель Яндекс метрики'),
                                ]),
                                Group::make([
                                Input::make('modal_title')
                                    ->title('Заголовок модального окна'),
                                Input::make('modal_subtitle')
                                    ->title('Подзаголовок модального окна'),
                                Input::make('modal_submit_label')
                                    ->title('Лейбл кнопки «Отправить»')
                            ]),

                            ]),
                            (new ButtonColorsLayout())
                                ->prefix('open_modal')
                                ->title('Цвета кнопки открытия модального окна'),
                            (new ButtonColorsLayout())
                                ->prefix('modal_submit')
                                ->title('Цвета кнопки модального окна'),
                        ],
                        'Кнопка открытия фильтра' => [
                            Layout::rows([
                                Input::make('open_filter_label')
                                    ->title('Лейбл')
                            ]),
                            (new ButtonColorsLayout())
                                ->prefix('open_filter')
                                ->title('Цвета'),
                        ],
                        'Кнопка применения фильтра' => (new ButtonColorsLayout())
                            ->prefix('submit_filter'),
                        'Кнопка «Показать еще»' => [
                            Layout::rows([
                                Input::make('show_more_label')
                                    ->title('Лейбл')
                            ]),
                            (new ButtonColorsLayout())
                                ->prefix('show_more')
                                ->title('Цвета'),
                        ]
                    ]),

                ],
                DataSourceListener::class
            ])->ratio('70/30')
        ];
    }

    public function save(Request $request): void
    {
        $parent = Field::where([
            'page' => 'main',
            'string_value' => 'apartments'
        ])->first();

        foreach (self::$additional_fields as $name => $type) {
            Field::updateOrCreate([
                'field_id' => $parent->id,
                'page' => 'apartments',
                'name' => $name,
            ], [
                $type => $request->get($name)
            ]);
        }

        Toast::success('Информация успешно сохранена');
    }

    public static function getAdditionalFields():array
    {
        return self::$additional_fields;
    }
}
