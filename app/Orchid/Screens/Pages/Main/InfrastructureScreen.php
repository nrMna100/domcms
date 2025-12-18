<?php

namespace App\Orchid\Screens\Pages\Main;

use App\Models\Field;
use App\Orchid\Fields\ColorNullable;
use App\Orchid\Layouts\Page\GeotagLayout;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\Upload;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;

class InfrastructureScreen extends Screen
{

    /**
     * Список полей, которые передаются в контроллер для Vue
     * При добавлении в экран новых полей обязательно добавить их в этот массив
     * @var array|string[]
     */
    public static array $additional_fields = [
        'block_title' => 'string_value',
        'block_menu_label' => 'string_value',
        'block_bottom_margin' => 'bool_value',
        'map_scale' => 'int_value',
        'map_center_latitude' => 'float_value',
        'map_center_longitude' => 'float_value',
        'main_geotag_icon' => 'attachment',
        'main_geotag_latitude' => 'float_value',
        'main_geotag_longitude' => 'float_value',
        'main_geotag_name' => 'string_value',
        'common_label_background_hover_color' => 'string_value',
        'common_label_background_color' => 'string_value',
    ];
    public string $page_slug = 'infrastructure';
    public $groups;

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
        $data = [];

        // Группы
        foreach ($parent->fields()->where('name', 'group_name')->orderBy('int_value')->get() as $group) {
            $this->groups[$group->string_value] = $group;
            $data[$group->id] = $group->fields()->where('name', 'geotag_name')->orderBy('order')->get();
        }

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
        return 'Инфраструктура';
    }

    /**
     * The screen's action buttons.
     *
     * @return Action[]
     */
    public function commandBar(): iterable
    {
        return [
            ModalToggle::make('Добавить группу')
                ->icon('plus-square')
                ->method('addOrEditGroup')
                ->modal('addOrEditGroupModal')
                ->modalTitle('Добавление группы'),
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
        if (is_array($this->groups)) {
            $groups_layout_data = [];

            foreach ($this->groups as $name => $group) {
                $children = $group->fields()->get();
                $bg_color = $children->where('name', 'group_label_background_color')->first()?->string_value ?? '#9d9d9d';
                $order = $group->int_value ?? '1';
                $icon_url = $children->where('name', 'group_label_icon')->first()?->attachments()->first()?->url();
                $icon = $icon_url ?
                    "<img src='$icon_url' style='max-width: 20px; margin: 0 5px 0 10px;' alt='$name'>"
                    : null;
                $groups_layout_data["<span class='badge' style='background-color: $bg_color'>#$order $icon $name</span>"] =
                    [
                        new GeotagLayout($group->id),
                        Layout::rows([
                            Group::make([
                                Input::make('')->type('hidden'),
                                ModalToggle::make('Добавить геотег')
                                    ->class('btn btn-default gap-2 icon-link text-decoration-none')
                                    ->icon('plus-square')
                                    ->method('addOrEditGeotag')
                                    ->modal('addOrEditGeotagModal')
                                    ->modalTitle('Добавление геотега')
                                    ->parameters([
                                        'parent_id' => $group->id
                                    ]),
                                ModalToggle::make('Редактировать группу')
                                    ->class('btn btn-default gap-2 icon-link text-decoration-none')
                                    ->icon('pencil')
                                    ->method('addOrEditGroup')
                                    ->modal('addOrEditGroupModal')
                                    ->parameters([
                                        'id' => $group->id
                                    ]),
                                Button::make('Удалить группу')
                                    ->class('btn btn-default gap-2 icon-link text-decoration-none')
                                    ->icon('trash')
                                    ->method('deleteGroup')
                                    ->parameters([
                                        'id' => $group->id
                                    ]),
                            ])->widthColumns('1fr 171px 214px 164px'),
                        ])
                    ];
            }

            $groups_layout = Layout::accordion($groups_layout_data);
        } else {
            $groups_layout = Layout::sortable('', []);
        }

        return [
            Layout::modal('addOrEditGroupModal', [
                Layout::rows([
                    Input::make('group_name')
                        ->title('Название группы'),
                    Input::make('group_order')
                        ->min(1)
                        ->max(1000)
                        ->title('Порядковый номер')
                        ->type('number'),
                    Group::make([
                        ColorNullable::make('group_label_background_color')
                            ->title('Фон лейбла'),
                        ColorNullable::make('group_label_background_hover_color')
                            ->title('Фон лейбла при наведении'),
                    ]),
                    Group::make([
                        Upload::make('group_label_icon')
                            ->title('Иконка лейбла'),
                        Upload::make('group_geotag_icon')
                            ->title('Иконка геометки'),
                    ])
                ])
            ])
                ->applyButton('Сохранить')
                ->async('asyncGetGroup')
                ->title('Редактирование группы')
                ->withoutCloseButton(),
            Layout::modal('addOrEditGeotagModal', [
                Layout::rows([
                    Input::make('geotag_name')
                        ->required()
                        ->title('Название'),
                    Group::make([
                        Input::make('geotag_latitude')
                            ->help('Ширина')
                            ->max(90)
                            ->min(-90)
                            ->required()
                            ->step(0.000001)
                            ->title('Координаты геотега')
                            ->type('number'),
                        Input::make('geotag_longitude')
                            ->help('Долгота')
                            ->max(180)
                            ->min(-180)
                            ->required()
                            ->step(0.000001)
                            ->type('number')
                    ])->alignEnd(),
                ])
            ])
                ->applyButton('Сохранить')
                ->async('asyncGetGeotag')
                ->title('Редактирование картинки')
                ->withoutCloseButton(),
            Layout::split([
                $groups_layout,
                Layout::rows([
                    Input::make('block_title')
                        ->title('Заголовок блока'),
                    Input::make('block_menu_label')
                        ->title('Лейбл в меню'),
                    Switcher::make('block_bottom_margin')
                        ->placeholder('Добавлять нижний отступ')
                        ->sendTrueOrFalse(),
                    Input::make('map_scale')
                        ->help("Минимальный - 1 <br>Максимальный - 21")
                        ->max(21)
                        ->min(1)
                        ->title('Масштаб карты')
                        ->type('number'),
                    Group::make([
                        Input::make('map_center_latitude')
                            ->help('Ширина')
                            ->max(90)
                            ->min(-90)
                            ->title('Координаты центра карты')
                            ->step(0.000001)
                            ->type('number'),
                        Input::make('map_center_longitude')
                            ->help('Долгота')
                            ->max(180)
                            ->min(-180)
                            ->step(0.000001)
                            ->type('number')
                    ])->alignEnd(),
                    Input::make('main_geotag_name')
                        ->title('Название главной геометки'),
                    Group::make([
                        Input::make('main_geotag_latitude')
                            ->help('Ширина')
                            ->max(90)
                            ->min(-90)
                            ->title('Координаты геометки')
                            ->step(0.000001)
                            ->type('number'),
                        Input::make('main_geotag_longitude')
                            ->help('Долгота')
                            ->max(180)
                            ->min(-180)
                            ->step(0.000001)
                            ->type('number')
                    ])->alignEnd(),
                    Upload::make('main_geotag_icon')
                        ->title('Иконка геометки'),
                    ColorNullable::make('common_label_background_color')
                        ->title('Общий фон лейбла'),
                    ColorNullable::make('common_label_background_hover_color')
                        ->title('Общий фон лейбла при наведении'),
                ])->title('Настройки')
            ])->ratio('70/30')
        ];
    }

    public function asyncGetGroup(Request $request): array
    {
        $group = $request->has('id') ? Field::find($request->get('id')) : null;

        if ($group) {
            return [
                'group_name' => $group->string_value,
                'group_order' => $group->int_value,
                'group_label_background_color' => $group->fields()
                    ->where('name', 'group_label_background_color')->first()?->string_value,
                'group_label_background_hover_color' => $group->fields()
                    ->where('name', 'group_label_background_hover_color')->first()?->string_value,
                'group_geotag_icon' => $group->fields()
                    ->where('name', 'group_geotag_icon')
                    ->first()?->attachments()->first()?->id,
                'group_label_icon' => $group->fields()
                    ->where('name', 'group_label_icon')
                    ->first()?->attachments()->first()?->id
            ];
        }

        return [];
    }

    public function addOrEditGroup(Request $request): RedirectResponse
    {
        $parent = Field::where([
            'page' => 'main',
            'string_value' => $this->page_slug
        ])->first();
        $group = $request->has('id') ? Field::find($request->get('id')) : new Field();

        $group->fill([
            'field_id' => $parent->id,
            'name' => 'group_name',
            'page' => $this->page_slug,
            'string_value' => $request->get('group_name'),
            'int_value' => $request->get('group_order'),
        ])->save();

        foreach (['group_label_background_color', 'group_label_background_hover_color'] as $name) {
            $group->fields()->updateOrCreate([
                'field_id' => $group->id,
                'page' => $this->page_slug,
                'name' => $name,
            ], [
                'string_value' => $request->get($name)
            ]);
        }
        foreach (['group_geotag_icon', 'group_label_icon'] as $name) {
            $field = $group->fields()->updateOrCreate([
                'field_id' => $group->id,
                'page' => $this->page_slug,
                'name' => $name,
            ]);
            $field->attachments()->sync($request->input($name, []));
        }

        Toast::success('Информация успешно сохранена');

        return redirect()->route('site.pages.main.infrastructure');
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

    public function deleteGroup(Request $request): RedirectResponse
    {
        $group = Field::find($request->get('id'));
        $group->fields()->each(function ($field) {
            $field->attachments()->delete();
            $field->media()->each(fn($f) => $f->delete());
            Storage::deleteDirectory('geotags/' . $field->id . '/');
            $field->delete();
        });
        $group->delete();

        Toast::success('Информация успешно удалена');

        return redirect()->route('site.pages.main.infrastructure');
    }

    public function asyncGetGeotag(Request $request): array
    {
        $geotag = $request->has('id') ? Field::find($request->get('id')) : null;

        if ($geotag) {
            return [
                'geotag_name' => $geotag->string_value,
                'geotag_latitude' => $geotag->fields()->where('name', 'geotag_latitude')->first()?->float_value,
                'geotag_longitude' => $geotag->fields()->where('name', 'geotag_longitude')->first()?->float_value,
            ];
        }

        return [];
    }

    public function addOrEditGeotag(Request $request): void
    {
        $parent = Field::find($request->get('parent_id'));
        $field = $request->has('id') ? Field::find($request->get('id')) : new Field();

        $field->fill([
            'field_id' => $parent->id,
            'name' => 'geotag_name',
            'page' => $this->page_slug,
            'string_value' => $request->get('geotag_name'),
        ])->save();

        foreach (['geotag_latitude', 'geotag_longitude'] as $name) {
            $field->fields()->updateOrCreate([
                'field_id' => $field->id,
                'page' => $this->page_slug,
                'name' => $name,
            ], [
                'float_value' => $request->get($name)
            ]);
        }

        Toast::success('Информация успешно сохранена');
    }

    public function deleteGeotag(Request $request): void
    {
        Field::find($request->get('id'))?->delete();

        Toast::success('Информация успешно удалена');
    }
}
