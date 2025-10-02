<?php

namespace App\Orchid\Screens\Pages\Main;

use App\Models\Field;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Quill;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\Upload;
use Orchid\Screen\Layouts\Modal;
use Orchid\Screen\Screen;
use Orchid\Screen\Sight;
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
        'title' => 'string_value',
        'description' => 'text_value',
        'file_button_label' => 'string_value',
        'file_button_attachment' => 'attachment',
        'file_button_background_color' => 'string_value',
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
            'slides' => $parent->fields()->where('name', 'slide')->orderBy('order')->get()
        ];

        // Дополнительные поля
        foreach (self::$additional_fields as $name) {
            $data[$name] = $parent->fields()->where('name', $name)->first()?->string_value;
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
     * @return \Orchid\Screen\Action[]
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
                        ->help('Рекомендуемое кол-во строк на десктопной версии не должно превышать 7')
                ])
            ])
                ->applyButton('Сохранить')
                ->async('asyncGetSlide')
                ->title('Добавление слайда')
                ->size(Modal::SIZE_XL)
                ->withoutCloseButton(),
            Layout::split([
                Layout::tabs([
                    'Информационный блок' => [
                        Layout::rows([
                            Input::make('title')
                                ->title('Заголовок блока'),
                            Quill::make('description')
                                ->title('Описание'),
                        ]),
                        Layout::rows([
                            Group::make([
                                Upload::make('widget_left_icon')
                                    ->title('Левая иконка'),
                                Upload::make('widget_right_icon')
                                    ->title('Правая иконка'),
                            ]),
                            Group::make([
                                Input::make('widget_left_title')
                                    ->title('Левый заголовок'),
                                Input::make('widget_right_title')
                                    ->title('Правый заголовок'),
                            ]),
                            Group::make([
                                Input::make('widget_left_text')
                                    ->title('Левый подзаголовок'),
                                Input::make('widget_right_text')
                                    ->title('Правый подзаголовок'),
                            ]),
                            Group::make([]),
                        ])->title('Виджет'),
                    ],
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
                ]),
                Layout::rows([
                    Input::make('title')
                        ->title('Заголовок блока'),
                ])->title('Настройки')
            ])->ratio('70/30')
        ];
    }

    public function asyncGetSlide(Request $request):array
    {
        return $request->has('id')
            ? Field::find($request->get('id'))->toArray()
            : [];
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
