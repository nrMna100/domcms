<?php

namespace App\Orchid\Screens\Pages\Main;

use App\Models\Field;
use App\Orchid\Fields\ColorNullable;
use App\Orchid\Layouts\Page\ButtonColorsLayout;
use App\Orchid\Layouts\Page\ModalLayout;
use Illuminate\Http\Request;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Quill;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Screen;
use Orchid\Screen\Sight;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;

class NonResidentialScreen extends Screen
{
    public string $page_slug = 'non_residential';

    /**
     * Список полей, которые передаются в контроллер для Vue
     * При добавлении в экран новых полей обязательно добавить их в этот массив
     * @var array|string[]
     */
    public static array $additional_fields = [
        'block_title' => 'string_value',
        'block_menu_label' => 'string_value',
        'block_bottom_margin' => 'bool_value',
        'accent_color' => 'string_value',
        'modal_button_background_color' => 'string_value',
        'modal_button_label_color' => 'string_value',
        'modal_button_border_color' => 'string_value',
        'modal_button_icon_fill_color' => 'string_value',
        'modal_button_icon_border_color' => 'string_value',
        'modal_button_background_hover_color' => 'string_value',
        'modal_button_label_hover_color' => 'string_value',
        'modal_button_border_hover_color' => 'string_value',
        'modal_button_icon_fill_hover_color' => 'string_value',
        'modal_button_icon_border_hover_color' => 'string_value',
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

        // Карточки
        $data['cards'] = $parent->fields()->where('name', 'card_title')->orderBy('order')->get();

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
        return 'Нежилые помещения';
    }

    /**
     * The screen's action buttons.
     *
     * @return Action[]
     */
    public function commandBar(): iterable
    {
        return [
            ModalToggle::make('Добавить карточку')
                ->icon('plus-square')
                ->method('addOrEditCard')
                ->modal('addOrEditCardModal'),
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
            Layout::modal('addOrEditCardModal', [
                Layout::rows([
                    Input::make('card_title')
                        ->title('Заголовок'),
                    Input::make('card_price')
                        ->title('Цена'),
                    Quill::make('card_description')
                        ->title('Описание'),
                    Input::make('card_button_label')
                        ->title('Лейбл кнопки открытия модального окна')
                ]),
                (new ModalLayout())
                    ->prefix('card')
                    ->title('Модальное окно')
            ])
                ->applyButton('Сохранить')
                ->async('asyncGetCard')
                ->title('Добавление карточки')
                ->withoutCloseButton(),
            Layout::split([
                [
                    Layout::sortable('cards', [
                        Sight::make()->render(function ($field) {
                            $name = $field->string_value;
                            $description = strip_tags($field->fields()->where('name', 'card_description')->first()?->text_value);
                            $price = $field->fields()->where('name', 'card_price')->first()?->string_value;

                            return "
                                    <div>$name</div>
                                    <div><small class='text-muted'>$description</small></div>
                                    <div><small class='text-muted'>$price</small></div>
                                ";
                        }),
                        Sight::make()->render(function ($card) {
                            return ModalToggle::make('Редактировать карточку')
                                ->class('btn btn-default gap-2 icon-link text-decoration-none text-nowrap')
                                ->icon('pencil')
                                ->method('addOrEditCard')
                                ->modal('addOrEditCardModal')
                                ->parameters([
                                    'id' => $card->id
                                ]);
                        }),
                        Sight::make()->render(function ($card) {
                            return Button::make('Удалить карточку')
                                ->class('btn btn-default gap-2 icon-link text-decoration-none text-nowrap')
                                ->icon('trash')
                                ->method('deleteCard')
                                ->parameters([
                                    'id' => $card->id
                                ]);
                        }),
                    ])->title('Список карточек'),
                    (new ButtonColorsLayout())
                        ->prefix('modal_button')
                        ->title('Цвет кнопки открытия модального окна')
                ],
                Layout::rows([
                    Input::make('block_title')
                        ->title('Заголовок блока'),
                    Input::make('block_menu_label')
                        ->title('Лейбл в меню'),
                    Switcher::make('block_bottom_margin')
                        ->placeholder('Добавлять нижний отступ')
                        ->sendTrueOrFalse(),
                    ColorNullable::make('accent_color')
                        ->title('Акцентный цвет')
                ])->title('Настройки')
            ])->ratio('70/30')
        ];
    }

    public function asyncGetCard(Request $request):array
    {
        $card = $request->has('id') ? Field::find($request->get('id')) : new Field();
        if ($card) {
            $fields = $card->fields()->get();

            return [
                'card_title' => $card->string_value,
                'card_price' => $fields->where('name', 'card_price')->first()?->string_value,
                'card_description' => $fields->where('name', 'card_description')->first()?->text_value,
                'card_button_label' => $fields->where('name', 'card_button_label')->first()?->string_value,
                'card_form_title' => $fields->where('name', 'card_form_title')->first()?->string_value,
                'card_form_subtitle' => $fields->where('name', 'card_form_subtitle')->first()?->string_value,
                'card_form_submit_label' => $fields->where('name', 'card_form_submit_label')->first()?->string_value,
                'card_form_yandex_goal' => $fields->where('name', 'card_form_yandex_goa')->first()?->string_value
            ];
        }
        return [];
    }

    public function addOrEditCard(Request $request):void
    {
        $parent = Field::where([
            'page' => 'main',
            'string_value' => $this->page_slug
        ])->first();
        $card = $request->has('id') ? Field::find($request->get('id')) : new Field();

        $card->fill([
            'field_id' => $parent->id,
            'name' => 'card_title',
            'page' => $this->page_slug,
            'string_value' => $request->get('card_title')
        ])->save();

        foreach ([
            'card_form_title',
            'card_price',
            'card_button_label',
            'card_form_subtitle',
            'card_form_submit_label',
            'card_form_yandex_goal'
        ] as $name) {
            $card->fields()->updateOrCreate([
                'field_id' => $card->id,
                'page' => $this->page_slug,
                'name' => $name,
            ], [
                'string_value' => $request->get($name)
            ]);
        }

        $card->fields()->updateOrCreate([
            'field_id' => $card->id,
            'page' => $this->page_slug,
            'name' => 'card_description',
        ], [
            'text_value' => $request->get('card_description')
        ]);

        Toast::success('Информация успешно сохранена');
    }

    public function deleteCard(Request $request):void
    {
        Field::find($request->get('id'))->delete();
        Toast::success('Информация успешно сохранена');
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
