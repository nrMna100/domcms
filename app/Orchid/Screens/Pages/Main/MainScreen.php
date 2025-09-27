<?php

namespace App\Orchid\Screens\Pages\Main;

use App\Models\Field;
use Illuminate\Http\Request;
use Orchid\Attachment\Models\Attachment;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\ModalToggle;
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
                Layout::sortable('slides', [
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
                ])
                    ->title('Слайды'),
                Layout::rows([
                    Switcher::make('add_bottom_margin')
                        ->placeholder('Добавлять нижний отступ')
                        ->sendTrueOrFalse(),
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
