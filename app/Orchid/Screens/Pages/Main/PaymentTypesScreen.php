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
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\Upload;
use Orchid\Screen\Screen;
use Orchid\Screen\Sight;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;

class PaymentTypesScreen extends Screen
{
    public string $page_slug = 'payment_types';


    /**
     * Список полей, которые передаются в контроллер для Vue
     * При добавлении в экран новых полей обязательно добавить их в этот массив
     * @var array|string[]
     */
    public static array $additional_fields = [
        'block_title' => 'string_value',
        'block_menu_label' => 'string_value',
        'block_bottom_margin' => 'bool_value',
        'text_block_title_color' => 'string_value',
        'text_block_title' => 'string_value',
        'text_block_credit_percent_label' => 'string_value',
        'text_block_payment_percent_label' => 'string_value',
        'text_block_payment_label' => 'string_value',
        'text_block_credit_percent_text' => 'string_value',
        'text_block_payment_percent_text' => 'string_value',
        'text_block_payment_text' => 'string_value',
        'text_block_image' => 'attachment',
        'text_block_button_label' => 'string_value',
        'text_block_button_background_color' => 'string_value',
        'text_block_button_label_color' => 'string_value',
        'text_block_button_border_color' => 'string_value',
        'text_block_button_icon_fill_color' => 'string_value',
        'text_block_button_icon_border_color' => 'string_value',
        'text_block_button_background_hover_color' => 'string_value',
        'text_block_button_label_hover_color' => 'string_value',
        'text_block_button_border_hover_color' => 'string_value',
        'text_block_button_icon_fill_hover_color' => 'string_value',
        'text_block_button_icon_border_hover_color' => 'string_value',
        'text_block_modal_form_title' => 'string_value',
        'text_block_modal_form_subtitle' => 'string_value',
        'text_block_modal_form_submit_label' => 'string_value',
        'text_block_modal_form_yandex_goal' => 'string_value',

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
        return 'Способы покупки';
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
                    Layout::accordion([
                        'Текстовый блок' => [
                            Layout::rows([
                                Input::make('text_block_title')
                                    ->placeholder('Ипотека')
                                    ->title('Заголовок'),
                                Group::make([
                                    Input::make('text_block_credit_percent_label')
                                        ->placeholder('От 6%')
                                        ->title('Лейбл'),
                                    Input::make('text_block_payment_percent_label')
                                        ->placeholder('от 30%')
                                        ->title('Лейбл'),
                                    Input::make('text_block_payment_label')
                                        ->placeholder('от 20 000₽')
                                        ->title('Лейбл'),
                                ]),
                                Group::make([
                                    Input::make('text_block_credit_percent_text')
                                        ->placeholder('ставка по ипотеке')
                                        ->title('Текст'),
                                    Input::make('text_block_payment_percent_text')
                                        ->placeholder('сумма первоначального взноса')
                                        ->title('Текст'),
                                    Input::make('text_block_payment_text')
                                        ->placeholder('ежемесячный платеж')
                                        ->title('Текст')
                                ]),
                                Upload::make('text_block_image')
                                    ->title('Изображение'),
                                Input::make('text_block_button_label')
                                    ->placeholder('Рассчитать')
                                    ->title('Лейбл кнопки открытия модального окна')
                            ]),
                            (new ButtonColorsLayout)
                                ->prefix('text_block_button')
                                ->title('Цвета кнопки открытия модального окна'),
                            (new ModalLayout())
                                ->prefix('text_block_modal')
                                ->title('Модальное окно')
                        ],
                        'Карточки' => Layout::sortable('cards', [
                            Sight::make('string_value'),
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
                    ])
                ],
                Layout::rows([
                    Input::make('block_title')
                        ->title('Заголовок блока'),
                    Input::make('block_menu_label')
                        ->title('Лейбл в меню'),
                    Switcher::make('block_bottom_margin')
                        ->placeholder('Добавлять нижний отступ')
                        ->sendTrueOrFalse(),
                    ColorNullable::make('text_block_title_color')
                        ->title('Цвет заголовков')
                ])->title('Настройки')
            ])->ratio('70/30')
        ];
    }

    public function asyncGetCard(Request $request):array
    {
        $card = $request->has('id') ? Field::find($request->get('id')) : null;
        if ($card) {
            return [
                'card_title' => $card->string_value,
                'card_form_title' => $card->fields()->where('name', 'card_form_title')->first()?->string_value,
                'card_form_subtitle' => $card->fields()->where('name', 'card_form_subtitle')->first()?->string_value,
                'card_form_submit_label' => $card->fields()->where('name', 'card_form_submit_label')->first()?->string_value,
                'card_form_yandex_goal' => $card->fields()->where('name', 'card_form_yandex_goa')->first()?->string_value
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

        foreach (['card_form_title', 'card_form_subtitle', 'card_form_submit_label', 'card_form_yandex_goal'] as $name) {
            $card->fields()->updateOrCreate([
                'field_id' => $card->id,
                'page' => $this->page_slug,
                'name' => $name,
            ], [
                'string_value' => $request->get($name)
            ]);
        }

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
