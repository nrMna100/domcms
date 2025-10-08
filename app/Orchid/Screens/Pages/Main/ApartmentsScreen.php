<?php

namespace App\Orchid\Screens\Pages\Main;

use App\Models\Field;
use App\Orchid\Layouts\Page\ButtonColorsLayout;
use App\Orchid\Layouts\Page\DataSourceListener;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Http\Request;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;

class ApartmentsScreen extends Screen
{

    /**
     * Список полей, которые передаются в контроллер для Vue
     * При добавлении в экран новых полей обязательно добавить их в этот массив
     * @var array|string[]
     */
    public static array $additional_fields = [
        'title' => 'string_value',
        'data_source' => 'string_value',
        'residential_complex_id' => 'string_value',
        'domoplaner_feed_id' => 'string_value',
        'rooms_count_label' => 'string_value',
        'building_number_label' => 'string_value',
        'area_label' => 'string_value',
        'cost_label' => 'string_value',
        'floors_label' => 'string_value',
        'action_filter_label' => 'string_value',
        'clear_filter_label' => 'string_value',
        'search_results_prefix' => 'string_value',
        'close_menu_label' => 'string_value',
        'filter_title_label' => 'string_value',
        'modal_title' => 'string_value',
        'modal_subtitle' => 'string_value',
        'modal_submit_label' => 'string_value',
        'modal_submit_background_color' => 'string_value',
        'modal_submit_label_color' => 'string_value',
        'modal_submit_border_color' => 'string_value',
        'modal_submit_icon_fill_color' => 'string_value',
        'modal_submit_icon_border_color' => 'string_value',
        'yandex_goal' => 'string_value',
        'action_button_label' => 'string_value',
        'discount_label' => 'string_value',
        'show_more_label' => 'string_value',
        'filter_submit_label' => 'string_value',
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
            'string_value' => 'apartments'
        ])->first();

        // Базовые данные
        $data = [];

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
        return 'Квартиры';
    }

    /**
     * The screen's action buttons.
     *
     * @return Action[]
     */
    public function commandBar(): iterable
    {
        return [
            Button::make('Сохранить')
                ->icon('save')
                ->method('save'),
        ];
    }

    /**
     * The screen's layout elements.
     *
     * @return Layout[]|string[]
     * @throws BindingResolutionException
     */
    public function layout(): iterable
    {
        return [
            Layout::split([
                [
                    (new ButtonColorsLayout())->prefix('modal_submit'),
                    Layout::rows([

                    ]),
                ],
                DataSourceListener::class
            ])->ratio('70/30')
        ];
    }

    public function save(Request $request): void
    {
        $parent = Field::where([
            'page' => 'main',
            'string_value' => 'apartments'
        ])->first();

        foreach (self::$additional_fields as $name => $type) {
            Field::updateOrCreate([
                'field_id' => $parent->id,
                'page' => 'apartments',
                'name' => $name,
            ], [
                $type => $request->get($name)
            ]);
        }

        Toast::success('Информация успешно сохранена');
    }

    public static function getAdditionalFields():array
    {
        return self::$additional_fields;
    }
}
