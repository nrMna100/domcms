<?php

namespace App\Orchid\Screens\Pages\Main;

use App\Jobs\ConvertSlideImages;
use App\Models\Field;
use App\Models\Media;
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
    public static array $controller_fields = [
        'add_bottom_margin',
        'label_value',
        'label_color',
        'label_background_color',
        'title_value',
        'title_color',
        'subtitle_value',
        'subtitle_color',
        'button_value',
        'button_background_color',
        'button_label_color',
        'button_border_color',
        'button_icon_fill_color',
        'button_icon_border_color',
        'button_background_hover_color',
        'button_label_hover_color',
        'button_border_hover_color',
        'button_icon_fill_hover_color',
        'button_icon_border_hover_color',
        'modal_title',
        'modal_subtitle',
        'modal_submit_label',
        'modal_submit_yandex_goal',
        'widget_left_title',
        'widget_left_subtitle',
        'widget_right_title',
        'widget_right_subtitle',
        'widget_text_color',
        'widget_background_color',
        'widget_background_transparency',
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
            'string_value' => 'slider'
        ])->first();

        // Базовые данные
        $data = [
            'slides' => $parent->fields()->where('name', 'slide_image')->orderBy('order')->get()
        ];

        // Динамически добавляем поля из controller_fields
        foreach (self::$controller_fields as $name) {
            $field = $parent->fields()->where('name', $name)->first();
            $data[$name] = $field?->string_value;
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
        return 'Главный экран';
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
            Layout::split([
                Layout::tabs([
                    'Слайды' => Layout::sortable('slides', [
                        Sight::make('image')->render(function ($slide) {
                            $url = $slide->media()->first()?->url();

                            return "<img src='{$url}' alt='Слайд' class='img-thumbnail' style='max-height: 50px'/>";
                        }),
                        Sight::make('')->render(function ($slide) {
                            return ModalToggle::make('')
                                ->class('btn border gap-2')
                                ->icon('pencil')
                                ->method('addOrEditSlide')
                                ->modal('addOrEditSlideModal')->parameters([
                                    'id' => $slide->id
                                ]);
                        }),
                        Sight::make('')->render(function ($slide) {
                            return Button::make('')->class('btn border gap-2')
                                ->icon('trash')
                                ->method('deleteSlide')
                                ->parameters([
                                    'id' => $slide->id
                                ]);
                        }),
                    ]),
                    'Информационный блок' => Layout::accordion([
                        'Лейбл' => Layout::rows([
                            Input::make('label_value')
                                ->title('Значение'),
                            Group::make([
                                Input::make('label_color')
                                    ->title('Цвет текста')
                                    ->type('color'),
                                Input::make('label_background_color')
                                    ->title('Цвет фона')
                                    ->type('color'),
                            ])
                        ]),
                        'Заголовки' => Layout::rows([
                            Group::make([
                                Input::make('title_value')
                                    ->title('Заголовок'),
                                Input::make('title_color')
                                    ->title('Цвет заголовка')
                                    ->type('color'),
                            ]),
                            Group::make([
                                Input::make('subtitle_value')
                                    ->title('Подзаголовок'),
                                Input::make('subtitle_color')
                                    ->title('Цвет подзаголовка')
                                    ->type('color'),
                            ])
                        ]),
                        'Кнопка вызова модального окна' => Layout::rows([
                            Input::make('button_value')
                                ->title('Лейбл'),
                            Group::make([
                                Input::make('button_background_color')
                                    ->help('Фон')
                                    ->title('Цвета')
                                    ->type('color'),
                                Input::make('button_label_color')
                                    ->help('Лейбл')
                                    ->type('color'),
                                Input::make('button_border_color')
                                    ->help('Обводка')
                                    ->type('color'),
                                Input::make('button_icon_fill_color')
                                    ->help('Фон иконки')
                                    ->type('color'),
                                Input::make('button_icon_border_color')
                                    ->help('Обводка иконки')
                                    ->type('color'),
                            ])->alignEnd(),
                            Group::make([
                                Input::make('button_background_hover_color')
                                    ->help('Фон')
                                    ->title('Цвета при наведении')
                                    ->type('color'),
                                Input::make('button_label_hover_color')
                                    ->help('Лейбл')
                                    ->type('color'),
                                Input::make('button_border_hover_color')
                                    ->help('Обводка')
                                    ->type('color'),
                                Input::make('button_icon_fill_hover_color')
                                    ->help('Фон иконки')
                                    ->type('color'),
                                Input::make('button_icon_border_hover_color')
                                    ->help('Обводка иконки')
                                    ->type('color'),
                            ])->alignEnd(),
                        ]),
                        'Модальное окно' => Layout::rows([
                            Input::make('modal_title')->title('Заголовок'),
                            Input::make('modal_subtitle')->title('Подзаголовок'),
                            Input::make('modal_submit_label')->title('Лейбл кнопки "Отправить"'),
                            Input::make('modal_submit_yandex_goal')->title('Код цели для Яндекс Метрики'),
                        ])
                    ]),
                    'Виджет' => Layout::rows([
                        Group::make([
                            Input::make('widget_left_title')->title('Левый заголовок'),
                            Input::make('widget_right_title')->title('Правый заголовок'),
                        ]),
                        Group::make([
                            Input::make('widget_left_subtitle')->title('Левый подзаголовок'),
                            Input::make('widget_right_subtitle')->title('Правый подзаголовок'),
                        ]),
                        Group::make([
                            Input::make('widget_text_color')
                                ->title('Цвет текста')
                                ->type('color'),
                            Input::make('widget_background_color')
                                ->title('Цвет фона')
                                ->type('color'),
                            Input::make('widget_background_transparency')
                                ->min(0)
                                ->max(100)
                                ->title('Прозрачность фона')
                                ->type('number'),
                        ])
                    ])
                ]),
                Layout::rows([
                    Switcher::make('add_bottom_margin')
                        ->placeholder('Добавлять нижний отступ')
                        ->sendTrueOrFalse(),
                    Input::make('main_color')
                        ->title('Основной цвет фона')
                        ->type('color')
                ])->title('Настройки')
            ])->ratio('70/30')
        ];
    }

    public function asyncGetSlide(Request $request):array
    {
        return $request->has('id')
            ? ['image' => Field::find($request->get('id'))?->attachments()->first()?->id]
            : [];
    }

    public function addOrEditSlide(Request $request): void
    {
        if ($request->has('media')) {
            $parent = Field::where([
                'page' => 'main',
                'string_value' => 'slider'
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
                $file_name = Str::slug(explode('.'.$file->getClientOriginalExtension(), $file->getClientOriginalName())[0]);

                Storage::putFileAs('slides/'.$slide->id.'/original/', $file, $file_name . '.' . $file->getClientOriginalExtension());
                $media = Media::create([
                    'name' => $file_name,
                    'original_name' => $file_name . '.' . $file->getClientOriginalExtension(),
                    'mime' => $file->getClientMimeType(),
                    'extension' => $file->getClientOriginalExtension(),
                    'size' => $file->getSize(),
                    'path' => 'slides/'.$slide->id.'/original/',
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

    public function deleteSlide(Request $request): void
    {
        $field = Field::find($request->get('id'));
        $field->delete();

        Toast::success('Слайд успешно удален');
    }

    public function save(Request $request): void
    {
        $parent = Field::where([
            'page' => 'main',
            'string_value' => 'slider'
        ])->first();

        foreach (self::$controller_fields as $name) {
            Field::updateOrCreate([
                'field_id' => $parent->id,
                'page' => 'slider',
                'name' => $name,
            ], [
                'string_value' => $request->get($name)
            ]);
        }

        Toast::success('Информация успешно сохранена');
    }

    public static function getControllerFields():array
    {
        return self::$controller_fields;
    }
}
