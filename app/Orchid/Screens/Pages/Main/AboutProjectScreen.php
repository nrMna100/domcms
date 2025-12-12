<?php

namespace App\Orchid\Screens\Pages\Main;

use App\Models\Field;
use App\Orchid\Layouts\Page\ButtonColorsLayout;
use App\Orchid\Layouts\Page\SliderLayout;
use Illuminate\Http\Request;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Fields\Attach;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Quill;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\Upload;
use Orchid\Screen\Layouts\Modal;
use Orchid\Screen\Screen;
use Orchid\Screen\Sight;
use Orchid\Support\Facades\Alert;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;

class AboutProjectScreen extends Screen
{
    public string $page_slug = 'about_project';

    /**
     * Список полей, которые передаются в контроллер для Vue
     * При добавлении в экран новых полей обязательно добавить их в этот массив
     * @var array|string[]
     */
    public static array $additional_fields = [
        'block_title' => 'string_value',
        'add_bottom_margin' => 'bool_value',
        'description' => 'text_value',
        'file_button_label' => 'string_value',
        'file_button_attachment' => 'attachment',
        'file_button_background_color' => 'string_value',
        'file_button_label_color' => 'string_value',
        'file_button_border_color' => 'string_value',
        'file_button_icon_fill_color' => 'string_value',
        'file_button_icon_border_color' => 'string_value',
        'file_button_background_hover_color' => 'string_value',
        'file_button_label_hover_color' => 'string_value',
        'file_button_border_hover_color' => 'string_value',
        'file_button_icon_fill_hover_color' => 'string_value',
        'file_button_icon_border_hover_color' => 'string_value',
        'widget_left_icon' => 'attachment',
        'widget_left_title' => 'string_value',
        'widget_left_text' => 'string_value',
        'widget_right_icon' => 'attachment',
        'widget_right_title' => 'string_value',
        'widget_right_text' => 'string_value',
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

        // Базовые данные
        $data = [
            'slides' => $parent->fields()->where('name', 'slide')->orderBy('order')->get(),
            'widget_cards' => $parent->fields()->where('name', 'widget_card')->orderBy('order')->get(),
        ];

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
        return 'О проекте';
    }

    /**
     * The screen's action buttons.
     *
     * @return Action[]
     */
    public function commandBar(): iterable
    {
        return [
            ModalToggle::make('Добавить слайд')
                ->icon('plus-square')
                ->method('addOrEditSlide')
                ->modal('addOrEditSlideModal'),
            ModalToggle::make('Добавить карточку в виджет')
                ->icon('plus-square')
                ->method('addOrEditWidgetCard')
                ->modal('addOrEditWidgetCardModal'),
            Button::make('Сохранить')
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
            Layout::modal('addOrEditSlideModal', [
                Layout::rows([
                    Upload::make('image')
                        ->title('Изображение'),
                    Input::make('string_value')
                        ->title('Заголовок'),
                    Quill::make('text_value')
                        ->title('Текст')
                        ->help('Рекомендуемое кол-во строк на десктопной версии не должно превышать 7'),
                ])
            ])
                ->applyButton('Сохранить')
                ->async('asyncGetSlide')
                ->title('Добавление слайда')
                ->size(Modal::SIZE_XL)
                ->withoutCloseButton(),
            Layout::modal('addOrEditWidgetCardModal', [
                Layout::rows([
                    Input::make('string_value')
                        ->required()
                        ->title('Заголовок'),
                    Input::make('text_value')
                        ->title('Подзаголовок'),
                    Attach::make('icon')
                        ->title('Иконка'),
                ])
            ])
                ->title('Добавление карточки в виджет')
                ->applyButton('Сохранить')
                ->async('asyncGetWidgetCard')
                ->withoutCloseButton(),
            Layout::split([
                Layout::tabs([
                    'Информационный блок' => [
                        [
                            Layout::rows([
                                Quill::make('description')
                                    ->title('Описание'),
                            ]),
                            Layout::rows([
                                Input::make('file_button_label')
                                    ->title('Лейбл кнопки'),
                                Attach::make('file_button_attachment')
                                    ->title('Файл')
                            ])
                                ->title('Кнопка для скачиваемого файла'),
                            (new ButtonColorsLayout())
                                ->prefix('file_button')
                                ->title('Цвета кнопки')
                        ],
                        Layout::sortable('widget_cards', [
                            Sight::make('')->render(function ($field) {
                                $card = '';

                                if ($field->attachments()->exists()) {
                                    $url = $field->attachments()->first()->url();
                                    $card = "<img src='$url' class='img-thumbnail' style='max-height: 50px' alt='card'/>";
                                }
                                $card .= "<div>$field->string_value</div>";
                                if ($field->text_value) {
                                    $card .= "<div><small>$field->text_value</small></div>";
                                }
                                return $card;
                            }),
                            Sight::make('')->render(function ($slide) {
                                return Button::make('')->class('btn border gap-2')
                                    ->icon('trash')
                                    ->method('deleteField')
                                    ->parameters([
                                        'id' => $slide->id
                                    ]);
                            })
                        ])->title('Виджет'),
                    ],
                    'Слайды' => SliderLayout::class,
                ]),
                Layout::rows([
                    Input::make('block_title')
                        ->title('Заголовок блока'),
                    Switcher::make('add_bottom_margin')
                        ->placeholder('Добавлять нижний отступ')
                        ->sendTrueOrFalse(),
                ])->title('Настройки')
            ])->ratio('70/30')
        ];
    }

    public function asyncGetSlide(Request $request):array
    {
        if ($request->has('id')) {
            $field = Field::find($request->get('id'))
                ->load('attachments')
                ->toArray();

            $field['image'] = $field['attachments'][0]['id'] ?? null;

            return $field;
        }

        return [];
    }

    public function asyncGetWidgetCard(Request $request):array
    {
        $field = $request->has('id') ? Field::find($request->get('id')) : null;

        if ($field) {
            return [
                'string_value' => $field->string_value,
                'text_value' => $field->text_value,
                'icon' => $field->attachments()->first()?->id,
            ];
        } else {
            return [];
        }
    }

    public function addOrEditSlide(Request $request): void
    {
        $parent = Field::where([
            'page' => 'main',
            'string_value' => $this->page_slug
        ])->first();
        $slide = $request->has('id')
            ? Field::find($request->get('id'))
            : new Field();

        $slide->fill([
            'field_id' => $parent->id,
            'name' => 'slide',
            'page' => 'main',
            'string_value' => $request->get('string_value'),
            'text_value' => $request->get('text_value'),
        ])->save();

        $slide->attachments()->sync($request->input('image', []));

        Toast::success('Информация успешно сохранена');
    }

    public function addOrEditWidgetCard(Request $request): void
    {
        $parent = Field::where([
            'page' => 'main',
            'string_value' => $this->page_slug
        ])->first();
        if ($parent->fields()->where('name', 'widget_card')->count() === 2) {
            Alert::warning('Нельзя создавать больше двух карточек');
        } else {
            $widget_card = $request->has('id') ? Field::find($request->get('id')) : new Field();
            $widget_card->fill([
                'field_id' => $parent->id,
                'name' => 'widget_card',
                'page' => 'main',
                'string_value' => $request->get('string_value'),
                'text_value' => $request->get('text_value'),
            ])->save();

            $widget_card->attachments()->sync($request->input('icon', []));

            Toast::success('Информация успешно сохранена');
        }
    }

    public function deleteField(Request $request): void
    {
        $field = Field::find($request->get('id'));
        $field->delete();

        Toast::success('Данные успешно удалены');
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
