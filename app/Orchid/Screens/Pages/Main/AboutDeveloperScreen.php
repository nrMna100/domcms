<?php

namespace App\Orchid\Screens\Pages\Main;

use App\Models\Field;
use App\Orchid\Fields\ColorNullable;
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

class AboutDeveloperScreen extends Screen
{
    public string $page_slug = 'about_developer';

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
        'description' => 'text_value',
        'accent_color' => 'text_value',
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

        $data['cards'] = $parent->fields()->where('name', 'card_title')->get();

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
        return 'О застройщике';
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
                        ->required()
                        ->title('Заголовок'),
                    Input::make('card_subtitle')
                        ->required()
                        ->title('Подзаголовок'),
                    Quill::make('card_text')
                        ->title('Значение')
                ])
            ])
                ->applyButton('Сохранить')
                ->async('asyncGetCard')
                ->title('Добавление карточки')
                ->withoutCloseButton(),
            Layout::split([
                Layout::accordion([
                    'Текстовый блок' => Layout::rows([
                        Input::make('title')
                            ->title('Заголовок'),
                        Quill::make('description')
                            ->title('Текст')
                    ]),
                    'Карточки' => Layout::sortable('cards', [
                        Sight::make()->render(function ($card) {
                            $subtitle = $card->fields()->where('name', 'card_subtitle')->first()?->string_value;
                            $text = $card->fields()->where('name', 'card_text')->first()?->text_value;

                            $string = "<div>$card->string_value $subtitle</div>";
                            if ($text) {
                                $clear_text = strip_tags($text);
                                $string .= "<div><small class='form-text text-muted'>{$clear_text}</small></div>";
                            }

                            return $string;
                        }),
                        Sight::make()->render(function ($card) {
                            return ModalToggle::make('Редактировать карточку')
                                ->class('btn btn-default gap-2 icon-link text-decoration-none')
                                ->icon('pencil')
                                ->method('addOrEditCard')
                                ->modal('addOrEditCardModal')
                                ->parameters([
                                    'id' => $card->id
                                ]);
                        }),
                        Sight::make()->render(function ($card) {
                            return Button::make('Удалить карточку')
                                ->class('btn btn-default gap-2 icon-link text-decoration-none')
                                ->icon('trash')
                                ->method('deleteCard')
                                ->parameters([
                                    'id' => $card->id
                                ]);
                        }),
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
                    ColorNullable::make('accent_color')
                        ->title('Акцентный цвет')
                ])->title('Настройки')
            ])->ratio('70/30')
        ];
    }

    public function asyncGetCard(Request $request):array
    {
        $card = $request->has('id') ? Field::find($request->get('id')) : null;
        if ($card) {
            return [
                'card_title' =>  $card->string_value,
                'card_subtitle' => $card->fields()->where('name', 'card_subtitle')->first()?->string_value,
                'card_text' => $card->fields()->where('name', 'card_text')->first()?->text_value,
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

        $card->fields()->updateOrCreate([
            'field_id' => $card->id,
            'page' => $this->page_slug,
            'name' => 'card_subtitle',
        ], [
            'string_value' => $request->get('card_subtitle')
        ]);

        $card->fields()->updateOrCreate([
            'field_id' => $card->id,
            'page' => $this->page_slug,
            'name' => 'card_text',
        ], [
            'text_value' => $request->get('card_text')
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
