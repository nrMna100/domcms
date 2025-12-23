<?php

namespace App\Orchid\Screens\Pages\Main;

use App\Models\Field;
use App\Orchid\Fields\ColorNullable;
use App\Orchid\Layouts\Page\ButtonColorsLayout;
use Illuminate\Http\Request;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\Upload;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;

class ContactsScreen extends Screen
{
    public string $page_slug = 'contacts';

    /**
     * Список полей, которые передаются в контроллер для Vue
     * При добавлении в экран новых полей обязательно добавить их в этот массив
     * @var array|string[]
     */
    public static array $additional_fields = [
        'block_title' => 'string_value',
        'block_menu_label' => 'string_value',
        'block_bottom_margin' => 'bool_value',
        'modal_open_button_label' => 'string_value',
        'modal_open_button_label_color' => 'string_value',
        'modal_open_button_border_color' => 'string_value',
        'modal_open_button_icon_fill_color' => 'string_value',
        'modal_open_button_icon_border_color' => 'string_value',
        'modal_open_button_background_hover_color' => 'string_value',
        'modal_open_button_background_color' => 'string_value',
        'modal_open_button_label_hover_color' => 'string_value',
        'modal_open_button_border_hover_color' => 'string_value',
        'modal_open_button_icon_fill_hover_color' => 'string_value',
        'modal_open_button_icon_border_hover_color' => 'string_value',
        'modal_title' => 'string_value',
        'modal_subtitle' => 'string_value',
        'modal_submit_label' => 'string_value',
        'modal_submit_yandex_goal' => 'string_value',
        'map_icon' => 'attachment',
        'map_marker_name' => 'string_value',
        'map_latitude' => 'float_value',
        'map_longitude' => 'float_value',
        'map_open_button_label' => 'string_value',
        'map_open_button_color' => 'string_value',
        'map_scale' => 'int_value',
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
            'string_value' => $this->page_slug
        ])->first();

        $data = [];

        // Дополнительные поля
        foreach (self::$additional_fields as $name => $type) {
            if ($type !== 'attachment') {
                $data[$name] = $parent->fields()->where('name', $name)->first()?->$type;
            } else {
                $data[$name] = $parent->fields()->where('name', $name)->first()?->attachments()->first()?->id;
            }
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
        return 'Контакты';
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
                Layout::accordion([
                    'Модальное окно' => [
                        Layout::rows([
                            Input::make('modal_title')
                                ->title('Заголовок'),
                            Input::make('modal_subtitle')
                                ->title('Подзаголовок'),
                            Input::make('modal_submit_label')
                                ->title('Лейбл кнопки отправить'),
                            Input::make('modal_submit_yandex_goal')
                                ->title('Цель Яндекс метрики'),
                            Input::make('modal_open_button_label')
                                ->title('Лейбл кнопки открытия'),
                        ]),
                        (new ButtonColorsLayout())
                            ->prefix('modal_open_button')
                            ->title('Цвета кнопки открытия'),
                    ],
                    'Яндекс карты' => Layout::rows([
                        Input::make('map_marker_name')
                            ->placeholder('Название маркера на карте'),
                        Input::make('map_open_button_label')
                            ->placeholder('Смотреть на карте')
                            ->title('Лейбл кнопки открытия'),
                        ColorNullable::make('map_open_button_color')
                            ->title('Цвет кнопки открытия'),
                        Input::make('map_scale')
                            ->min(1)
                            ->max(21)
                            ->title('Масштаб')
                            ->type('number'),
                        Group::make([
                            Input::make('map_latitude')
                                ->max(90)
                                ->min(-90)
                                ->step(0.000001)
                                ->title('Широта')
                                ->type('number'),
                            Input::make('map_longitude')
                                ->max(90)
                                ->min(-90)
                                ->step(0.000001)
                                ->title('Долгота')
                                ->type('number'),
                        ]),
                        Upload::make('map_icon')
                            ->title('Иконка')
                    ])
                ]),
                Layout::rows([
                    Input::make('block_title')
                        ->title('Заголовок блока'),
                    Input::make('block_menu_label')
                        ->title('Лейбл в меню'),
                    Switcher::make('block_bottom_margin')
                        ->placeholder('Добавлять нижний отступ')
                        ->sendTrueOrFalse(),
                ])
            ])->ratio('70/30')
        ];
    }

    public function save(Request $request): void
    {
        $parent = Field::where([
            'page' => 'main',
            'string_value' => $this->page_slug
        ])->first();

        foreach (self::$additional_fields as $name => $type) {
            if ($type !== 'attachment') {
                Field::updateOrCreate([
                    'field_id' => $parent->id,
                    'page' => $this->page_slug,
                    'name' => $name,
                ], [
                    $type => $request->get($name)
                ]);
            } else {
                $field = Field::updateOrCreate([
                    'field_id' => $parent->id,
                    'page' => $this->page_slug,
                    'name' => $name,
                ]);

                $field->attachments()->sync($request->input($name, []));
            }
        }

        Toast::success('Информация успешно сохранена');
    }

    public static function getAdditionalFields():array
    {
        return self::$additional_fields;
    }
}
