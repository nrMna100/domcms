<?php

namespace App\Orchid\Screens\Pages\Main;

use App\Models\Field;
use Illuminate\Http\Request;
use Orchid\Attachment\Models\Attachment;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\Upload;
use Orchid\Screen\Screen;
use Orchid\Screen\Sight;
use Orchid\Support\Facades\Alert;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;

class MainScreen extends Screen
{
    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        $parent = Field::where([
            'page' => 'main',
            'string_value' => 'main'
        ])->first();

        return [
            'slides' => $parent->fields()->where('name', 'slide_image')->orderBy('order')->get(),
            'add_bottom_margin' => $parent->fields()->where('name', 'add_bottom_margin')->first()?->bool_value
        ];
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
                    Upload::make('image')->title('Картинка')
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
                            $url = $slide->attachments()->first()?->url();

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
        if ($request->has('image')) {
            $parent = Field::where([
                'page' => 'main',
                'string_value' => 'main'
            ])->first();
            $slide = $request->has('id')
                ? Field::find($request->get('id'))
                : new Field();

            $slide->fill([
                'field_id' => $parent->id,
                'name' => 'slide_image',
                'page' => 'main',
            ])->save();
            $slide->attachments()->sync($request->input('image', []));

            Toast::success('Информация успешно сохранена');
        } else {
            if ($request->has('id')) {
                Field::find($request->get('id'))->delete();
            }
            Alert::error('Картинка обязательна');
        }
     }

    public function deleteSlide(Request $request): void
    {
        $field = Field::find($request->get('id'));
        Attachment::destroy($field->int_value);
        $field->delete();

        Toast::success('Слайд успешно удален');
    }

    public function save(Request $request): void
    {
        $parent = Field::where([
            'page' => 'main',
            'string_value' => 'main'
        ])->first();

        Field::updateOrCreate([
            'field_id' => $parent->id,
            'page' => 'main',
            'name' => 'add_bottom_margin',
        ], [
            'bool_value' => $request->get('add_bottom_margin')
        ]);

        Toast::success('Информация успешно сохранена');
    }
}
