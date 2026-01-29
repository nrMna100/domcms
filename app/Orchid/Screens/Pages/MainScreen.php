<?php

namespace App\Orchid\Screens\Pages;

use App\Helpers\SeoHelper;
use App\Http\Middleware\ShareCommonData;
use App\Models\Field;
use App\Orchid\Layouts\Page\SeoRows;
use Illuminate\Http\Request;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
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
        $seo_fields = Field::where('page', 'main_seo')->get();

        return [
            'fields' => Field::where(['page' => 'main', 'field_id' => null])->sorted()->get(),
            'seo_fields' => SeoHelper::seoFields($seo_fields)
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
            Button::make('Сохранить')->icon('save')->method('save'),
            Link::make('Перейти')
                ->icon('arrow-right-square')
                ->target('_blank')
                ->route('main')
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
            Layout::split([
                Layout::sortable('fields', [
                    Sight::make('name')->render(function ($field) {
                        return Link::make($field->name)
                            ->route('site.pages.main.' . $field->string_value)
                            ->style('text-decoration: none');
                    }),
                    Sight::make('show_in_menu')->render(function ($field) {
                        $label = $field->int_value ? 'Показан в меню' : 'Не показан в меню';
                        $icon = $field->int_value ? 'toggle-on' : 'toggle-off';

                        return Button::make($label)
                            ->icon($icon)
                            ->class('btn border gap-2')
                            ->method('showInMenu')
                            ->parameters([
                                'id' => $field->id,
                            ]);
                    }),
                    Sight::make('status')->render(function ($field) {
                        $label = $field->bool_value ? 'Включен' : 'Выключен';
                        $icon = $field->bool_value ? 'toggle-on' : 'toggle-off';

                        return Button::make($label)
                            ->icon($icon)
                            ->class('btn border gap-2')
                            ->method('changeBlockStatus')
                            ->parameters([
                                'id' => $field->id,
                            ]);
                    })
                ])->title('Список блоков'),
                SeoRows::class
            ])->ratio('70/30'),

        ];
    }

    public function createDefaultStructure(): void
    {
        $fields = [
            'slider' => (object)[
                'name' => 'Слайдер',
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
            ],
            'video' => (object)[
                'name' => 'Видео о ЖК',
                'order' => 12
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
                    'bool_value' => true,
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

        ShareCommonData::clearCache();

        Toast::warning('Статус изменен успешно');
    }

    public function showInMenu(Request $request):void
    {
        $field = Field::find($request->get('id'));

        $field->update(['int_value' => !$field->int_value]);

        ShareCommonData::clearCache();

        Toast::warning('Статус изменен успешно');
    }

    public function save(Request $request):void
    {
        SeoHelper::save($request, 'main_seo');

        ShareCommonData::clearCache();

        Toast::success('Информация успешно сохранена');
    }

}
