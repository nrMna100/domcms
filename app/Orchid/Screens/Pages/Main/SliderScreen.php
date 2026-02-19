<?php

namespace App\Orchid\Screens\Pages\Main;

use App\Jobs\ConvertSlideImages;
use App\Models\Field;
use App\Models\Media;
use App\Orchid\Fields\ColorNullable;
use App\Orchid\Layouts\Page\ButtonColorsLayout;
use App\Orchid\Layouts\Page\SliderLayout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Screen;
use Orchid\Screen\Sight;
use Orchid\Support\Facades\Alert;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;

class SliderScreen extends Screen
{
    /**
     * Список полей, которые передаются в контроллер для Vue
     * При добавлении в экран новых полей обязательно добавить их в этот массив
     * @var array|string[]
     */
    public static array $additional_fields = [
        'block_menu_label' => 'string_value',
        'block_bottom_margin' => 'bool_value',
        'info_block_background_color' => 'string_value',
        'slider_full_screen' => 'bool_value',
        'label_value' => 'string_value',
        'label_color' => 'string_value',
        'label_background_color' => 'string_value',

        'title_value' => 'string_value',
        'title_color' => 'string_value',

        'subtitle_value' => 'string_value',
        'subtitle_color' => 'string_value',
        'button_value' => 'string_value',

        'open_modal_button_background_color' => 'string_value',
        'open_modal_button_label_color' => 'string_value',
        'open_modal_button_border_color' => 'string_value',
        'open_modal_button_icon_fill_color' => 'string_value',
        'open_modal_button_icon_border_color' => 'string_value',
        'open_modal_button_background_hover_color' => 'string_value',
        'open_modal_button_label_hover_color' => 'string_value',
        'open_modal_button_border_hover_color' => 'string_value',
        'open_modal_button_icon_fill_hover_color' => 'string_value',
        'open_modal_button_icon_border_hover_color' => 'string_value',

        'modal_title' => 'string_value',
        'modal_subtitle' => 'string_value',
        'modal_submit_label' => 'string_value',
        'modal_submit_yandex_goal' => 'string_value',
        'widget_text_color' => 'string_value',
        'widget_subtitle_color_on_tablet' => 'string_value',
        'widget_background_color' => 'string_value',
        'widget_divider_color' => 'string_value',
        'widget_background_transparency' => 'int_value',
    ];
    public string $page_slug = 'slider';

    public static function getAdditionalFields(): array
    {
        return self::$additional_fields;
    }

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
            'slides' => $parent->fields()->where('name', 'slide_image')->orderBy('order')->get(),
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
        return 'Слайдер';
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
     * @return Layout[]|string[]
     */
    public function layout(): iterable
    {
        return [
            Layout::modal('addOrEditSlideModal', [
                Layout::rows([
                    Input::make('media')
                        ->accept('image/*')
                        ->help('Максимальный вес 10мб.')
                        ->type('file'),
                ])
            ])
                ->title('Добавление слайда')
                ->applyButton('Сохранить')
                ->async('asyncGetSlide')
                ->withoutCloseButton(),
            Layout::modal('addOrEditWidgetCardModal', [
                Layout::rows([
                    Input::make('string_value')
                        ->required()
                        ->title('Заголовок'),
                    Input::make('text_value')
                        ->title('Подзаголовок'),
                ])
            ])
                ->title('Добавление карточки в виджет')
                ->applyButton('Сохранить')
                ->async('asyncGetWidgetCard')
                ->withoutCloseButton(),
            Layout::split([
                Layout::tabs([
                    'Слайды' => SliderLayout::class,
                    'Информационный блок' => Layout::accordion([
                        'Цвета' => Layout::rows([
                            ColorNullable::make('info_block_background_color')
                                ->title('Цвет фона'),
                        ]),
                        'Лейбл' => Layout::rows([
                            Input::make('label_value')
                                ->title('Значение'),
                            Group::make([
                                ColorNullable::make('label_color')->title('Цвет текста'),
                                ColorNullable::make('label_background_color')->title('Цвет фона'),
                            ])
                        ]),
                        'Заголовок' => Layout::rows([
                            Group::make([
                                Input::make('title_value')
                                    ->title('Значение'),
                                ColorNullable::make('title_color')
                                    ->title('Цвет заголовка'),
                            ])
                        ]),
                        'Подзаголовок' => Layout::rows([
                            Group::make([
                                Input::make('subtitle_value')
                                    ->title('Значение'),
                                ColorNullable::make('subtitle_color')->title('Цвет подзаголовка'),
                            ])
                        ]),
                        'Кнопка вызова модального окна' => [
                            Layout::rows([
                                Input::make('button_value')
                                    ->title('Лейбл'),
                            ]),
                            (new ButtonColorsLayout())
                                ->prefix('open_modal_button'),
                        ],
                        'Модальное окно' => Layout::rows([
                            Input::make('modal_title')->title('Заголовок'),
                            Input::make('modal_subtitle')->title('Подзаголовок'),
                            Input::make('modal_submit_label')->title('Лейбл кнопки "Отправить"'),
                            Input::make('modal_submit_yandex_goal')->title('Код цели для Яндекс Метрики'),
                        ])
                    ]),
                    'Виджет' => [
                        Layout::sortable('widget_cards', [
                            Sight::make('')->render(function ($field) {
                                $card = "<div>$field->string_value</div>";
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
                        ])->title('Список карточек'),
                        Layout::rows([
                            Group::make([
                                ColorNullable::make('widget_text_color')
                                    ->title('Цвет текста'),
                                ColorNullable::make('widget_subtitle_color_on_tablet')
                                    ->title('Цвет подзаголовков на планшете'),
                                ColorNullable::make('widget_divider_color')
                                    ->title('Цвет разделителя'),
                                ColorNullable::make('widget_background_color')
                                    ->title('Цвет фона'),
                            ]),
                            Input::make('widget_background_transparency')
                                ->min(0)
                                ->max(100)
                                ->title('Прозрачность фона')
                                ->type('number')
                                ->help("Минимальное значение 0, максимальное 100"),
                        ]),
                    ]
                ]),
                Layout::rows([
                    Input::make('block_menu_label')
                        ->title('Лейбл в меню'),
                    Switcher::make('block_bottom_margin')
                        ->placeholder('Добавлять нижний отступ')
                        ->sendTrueOrFalse(),
                    Switcher::make('slider_full_screen')
                        ->placeholder('Полноэкранный слайдер')
                        ->sendTrueOrFalse(),
                ])->title('Настройки')
            ])->ratio('70/30')
        ];
    }

    public function asyncGetSlide(Request $request): array
    {
        return $request->has('id')
            ? ['image' => Field::find($request->get('id'))?->attachments()->first()?->id]
            : [];
    }

    public function asyncGetWidgetCard(Request $request): array
    {
        return $request->has('id')
            ? Field::find($request->get('id'))->toArray()
            : [];
    }

    public function addOrEditSlide(Request $request): void
    {
        if ($request->has('media')) {
            $parent = Field::where([
                'page' => 'main',
                'string_value' => $this->page_slug
            ])->first();
            $slide = $request->has('id')
                ? Field::find($request->get('id'))
                : new Field();
            $slide->fill([
                'field_id' => $parent->id,
                'name' => 'slide_image',
                'page' => 'main',
            ])->save();

            $file = $request->file('media');

            if (!$slide->media()->where('hash', md5_file($file->getRealPath()))->exists()) {
                $file_name = Str::slug(explode('.' . $file->getClientOriginalExtension(), $file->getClientOriginalName())[0]);

                Storage::putFileAs('slides/' . $slide->id . '/original/', $file, $file_name . '.' . $file->getClientOriginalExtension());
                $media = Media::create([
                    'name' => $file_name,
                    'original_name' => $file_name . '.' . $file->getClientOriginalExtension(),
                    'mime' => $file->getClientMimeType(),
                    'extension' => $file->getClientOriginalExtension(),
                    'size' => $file->getSize(),
                    'path' => 'slides/' . $slide->id . '/original/',
                    'user_id' => Auth::id(),
                    'hash' => md5_file($file->getRealPath()),
                    'field_id' => $slide->id,
                    'group' => 'original'
                ]);

                if ($media->extension !== 'svg') ConvertSlideImages::dispatch($media->id);
            }

            Toast::success('Информация успешно сохранена');
        } else {
            if ($request->has('media')) {
                Field::find($request->get('id'))->delete();
            }
            Alert::error('Картинка обязательна');
        }
    }

    public function save(Request $request): void
    {
        $parent = Field::where([
            'page' => 'main',
            'string_value' => $this->page_slug
        ])->first();

        foreach (self::$additional_fields as $name => $type) {
            Field::updateOrCreate([
                'field_id' => $parent->id,
                'page' => $this->page_slug,
                'name' => $name,
            ], [
                $type => $request->get($name)
            ]);
        }

        Toast::success('Информация успешно сохранена');
    }

    public function addOrEditWidgetCard(Request $request): void
    {
        $parent = Field::where([
            'page' => 'main',
            'string_value' => $this->page_slug
        ])->first();
        if ($parent->fields()->where('name', 'widget_card')->count() === 3) {
            Alert::warning('Нельзя создавать больше трех карточек');
        } else {
            $widget_card = $request->has('id') ? Field::find($request->get('id')) : new Field();
            $widget_card->fill([
                'field_id' => $parent->id,
                'name' => 'widget_card',
                'page' => 'main',
                'string_value' => $request->get('string_value'),
                'text_value' => $request->get('text_value'),
            ])->save();

            Toast::success('Информация успешно сохранена');
        }
    }

    public function deleteField(Request $request): void
    {
        $field = Field::find($request->get('id'));
        $field->delete();

        Toast::success('Данные успешно удалены');
    }
}
