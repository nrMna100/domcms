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
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;

class FormScreen extends Screen
{
    public string $page_slug = 'form';

    /**
     * Список полей, которые передаются в контроллер для Vue
     * При добавлении в экран новых полей обязательно добавить их в этот массив
     * @var array|string[]
     */
    public static array $additional_fields = [
        'block_title' => 'string_value',
        'block_menu_label' => 'string_value',
        'block_bottom_margin' => 'bool_value',

        'title' => 'string_value',
        'subtitle' => 'string_value',

        'form_submit_label' => 'string_value',
        'form_yandex_metrika_goal' => 'string_value',

        'form_submit_label_color' => 'string_value',
        'form_submit_border_color' => 'string_value',
        'form_submit_icon_fill_color' => 'string_value',
        'form_submit_icon_border_color' => 'string_value',
        'form_submit_background_hover_color' => 'string_value',
        'form_submit_label_hover_color' => 'string_value',
        'form_submit_border_hover_color' => 'string_value',
        'form_submit_icon_fill_hover_color' => 'string_value',
        'form_submit_icon_border_hover_color' => 'string_value',

        'form_input_error_color' => 'string_value',

        'background_color' => 'string_value',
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
        return 'Полноразмерная форма';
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
                    Layout::rows([
                        Input::make('title')
                            ->title('Заголовок'),
                        Input::make('subtitle')
                            ->title('Подзаголовок'),
                        Input::make('form_submit_label')
                            ->title('Лейбл кнопки отправить'),
                        Input::make('form_yandex_metrika_goal')
                            ->title('Цель Яндекс метрики'),
                        Group::make([
                            ColorNullable::make('form_input_error_color')
                                ->title('Цвет ошибки инпута'),
                            ColorNullable::make('background_color')
                                ->title('Цвет фона блока'),
                        ])
                    ]),
                    (new ButtonColorsLayout())
                        ->prefix('form_submit')
                        ->title('Цвета кнопки отправить')
                ],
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
