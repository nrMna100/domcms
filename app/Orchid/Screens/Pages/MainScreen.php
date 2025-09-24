<?php

namespace App\Orchid\Screens\Pages;

use App\Models\Field;
use Illuminate\Http\Request;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Fields\RadioButtons;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Screen;
use Orchid\Screen\Sight;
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
        return [
            'fields' => Field::where('page', 'main')->sorted()->get()
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return 'Главная';
    }

    /**
     * The screen's action buttons.
     *
     * @return Action[]
     */
    public function commandBar(): iterable
    {
        return [
            Button::make('Создать стандартные блоки')
                ->icon('plus-square-dotted')
                ->method('createDefaultStructure'),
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
            Layout::sortable('fields', [
                Sight::make('name')->render(function ($field) {
                    return Link::make($field->name)
                        ->route('site.pages.main.' . $field->string_value)
                        ->style('text-decoration: none');
                }),
                Sight::make('status')->render(function ($field) {
                    $label = $field->bool_value ? 'Выключить' : 'Включить';
                    $icon = $field->bool_value ? 'toggle-on' : 'toggle-off';

                    return Button::make($label)
                        ->icon($icon)
                        ->class('btn border gap-2')
                        ->method('changeBlockStatus')
                        ->parameters([
                            'id' => $field->id,
                        ]);
                })
            ])->title('Список блоков')
        ];
    }

    public function createDefaultStructure(): void
    {
        $fields = [
            'main' => (object)[
                'name' => 'Главный экран',
                'order' => 0,
            ],
            'about_project' => (object)[
                'name' => 'О проекте',
                'order' => 1
            ],
            'apartments' => (object)[
                'name' => 'Квартиры',
                'order' => 2
            ],
            'gallery' => (object)[
                'name' => 'Галерея',
                'order' => 3
            ],
            'infrastructure' => (object)[
                'name' => 'Инфраструктура',
                'order' => 4
            ],
            'payment_types' => (object)[
                'name' => 'Способы покупки',
                'order' => 5
            ],
            'banks' => (object)[
                'name' => 'Банки партнеры',
                'order' => 6
            ],
            'non_residential' => (object)[
                'name' => 'Нежилые помещения',
                'order' => 7
            ],
            'building_steps' => (object)[
                'name' => 'Ход строительства',
                'order' => 8
            ],
            'about_developer' => (object)[
                'name' => 'О застройщике',
                'order' => 9
            ],
            'contacts' => (object)[
                'name' => 'Контакты',
                'order' => 10
            ],
            'form' => (object)[
                'name' => 'Полноразмерная форма',
                'order' => 11
            ]
        ];

        foreach ($fields as $key => $field) {
            if (!Field::where([
                'page' => 'main',
                'string_value' => $key,
            ])->exists()) {
                Field::create([
                    'page' => 'main',
                    'string_value' => $key,
                    'name' =>   $field->name,
                    'order' => $field->order,
                ]);
            }
        }
    }

    public function changeBlockStatus(Request $request):void
    {
        $field = Field::find($request->get('id'));

        $field->update(['bool_value' => !$field->bool_value]);

        Toast::warning('Статус изменен успешно');
    }
}
