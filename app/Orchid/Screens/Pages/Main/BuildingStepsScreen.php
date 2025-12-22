<?php

namespace App\Orchid\Screens\Pages\Main;

use App\Jobs\ConvertSlideImages;
use App\Models\Field;
use App\Models\Media;
use App\Orchid\Fields\ColorNullable;
use App\Orchid\Layouts\Page\GeotagLayout;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;

class BuildingStepsScreen extends Screen
{
    public string $page_slug = 'building_steps';

    /**
     * Список полей, которые передаются в контроллер для Vue
     * При добавлении в экран новых полей обязательно добавить их в этот массив
     * @var array|string[]
     */
    public static array $additional_fields = [
        'block_title' => 'string_value',
        'block_menu_label' => 'string_value',
        'block_bottom_margin' => 'bool_value',
        'select_label' => 'string_value',
    ];

    public $groups;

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
        foreach($parent->fields()->where('name', 'group_year')->orderByDesc('int_value')->get() as $group) {
            $this->groups[$group->int_value] = $group;
        }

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
        return 'Ход строительства';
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

            foreach($this->groups as $name => $group) {
                $months = $group->fields()->where('name', 'group_month')->orderByDesc('int_value')->get();
                $groups_layout_data["$name год"] = Layout::view('orchid.layouts.building_steps', [
                    'months' => $months,
                ]);
            }

            $groups_layout = Layout::accordion($groups_layout_data);
        } else {
            $groups_layout = Layout::rows([]);
        }

        return [
            Layout::modal('addOrEditGroupModal', [
                Layout::rows([
                    Select::make('group_year')
                        ->options(array_combine($years = range(now()->year - 3, now()->year + 3), $years))
                        ->title('Год'),
                    Select::make('group_month')
                        ->options([
                            1 => 'Январь',
                            2 => 'Февраль',
                            3 => 'Март',
                            4 => 'Апрель',
                            5 => 'Май',
                            6 => 'Июнь',
                            7 => 'Июль',
                            8 => 'Август',
                            9 => 'Сентябрь',
                            10 => 'Октябрь',
                            11 => 'Ноябрь',
                            12 => 'Декабрь'
                        ])
                        ->title('Месяц'),
                ])
            ])
                ->applyButton('Сохранить')
                ->async('asyncGetGroup')
                ->title('Редактирование группы')
                ->withoutCloseButton(),
            Layout::modal('addOrEditMediaModal', [
                Layout::rows([
                    Input::make('media')
                        ->type('file'),
                ])
            ])
                ->applyButton('Сохранить')
                ->async('asyncGetMedia')
                ->title('Редактирование картинки')
                ->withoutCloseButton(),
            Layout::split([
                $groups_layout,
                Layout::rows([
                    Input::make('block_title')
                        ->title('Заголовок блока'),
                    Input::make('block_menu_label')
                        ->title('Лейбл в меню'),
                    Input::make('select_label')
                        ->title('Лейбл выпадающего меню'),
                    Switcher::make('block_bottom_margin')
                        ->placeholder('Добавлять нижний отступ')
                        ->sendTrueOrFalse(),
                ])->title('Настройки')
            ])->ratio('70/30')
        ];
    }

    public function asyncGetGroup(Request $request): array
    {
        $group = $request->has('id') ? Field::find($request->get('id')) : null;

        if ($group) {
            return [
                'group_year' => $group->int_value,
                'group_month' => $group->fields()->where('name', 'group_month')->first()->string_value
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
        if ($request->has('id')) {
            $group = Field::find($request->get('id'));
        } else {
            if ($parent->fields()->where(['name' => 'group_year', 'int_value' => $request->get('group_year')])->exists()) {
                $group = $parent->fields()->where(['name' => 'group_year', 'int_value' => $request->get('group_year')])->first();
            } else {
                $group = new Field();
            }
        }

        $group->fill([
            'field_id' => $parent->id,
            'name' => 'group_year',
            'page' => $this->page_slug,
            'int_value' => $request->get('group_year'),
        ])->save();

        foreach (['group_month'] as $name) {
            $group->fields()->updateOrCreate([
                'field_id' => $group->id,
                'page' => $this->page_slug,
                'name' => $name,
                'int_value' => $request->get($name)
            ], [
                'int_value' => $request->get($name)
            ]);
        }

        Toast::success('Информация успешно сохранена');

        return redirect()->route('site.pages.main.building_steps');
    }

    public function deleteGroup(Request $request): RedirectResponse
    {
        $group = Field::find($request->get('id'));
        $group->fields()->each(function ($field) {
            $field->media()->each(fn($f) => $f->delete());
            Storage::deleteDirectory('building_steps/' . $field->id . '/');
            $field->delete();
        });
        $group->delete();

        Toast::success('Информация успешно удалена');

        return redirect()->route('site.pages.main.building_steps');
    }

    public function asyncGetMedia(Request $request): array
    {
        return [];
    }

    public function addOrEditMedia(Request $request): void
    {
        if ($request->file('media')) {
            $parent = Field::find($request->get('parent_id'));
            $field = $request->has('id') ? Field::find($request->get('id')) : new Field();

            $field->fill([
                'field_id' => $parent->id,
                'name' => 'group_month_photo',
                'page' => $this->page_slug,
            ])->save();

            $file = $request->file('media');

            $field->media()->each(fn($f) => $f->delete());
            Storage::deleteDirectory('building_steps/' . $field->id . '/');

            $file_name = Str::slug(explode('.' . $file->getClientOriginalExtension(), $file->getClientOriginalName())[0]);

            Storage::putFileAs('building_steps/' . $field->id . '/original/', $file, $file_name . '.' . $file->getClientOriginalExtension());
            $media = Media::create([
                'name' => $file_name,
                'original_name' => $file_name . '.' . $file->getClientOriginalExtension(),
                'mime' => $file->getClientMimeType(),
                'extension' => $file->getClientOriginalExtension(),
                'size' => $file->getSize(),
                'path' => 'building_steps/' . $field->id . '/original/',
                'user_id' => Auth::id(),
                'hash' => md5_file($file->getRealPath()),
                'field_id' => $field->id,
                'group' => 'original'
            ]);

            if ($media->extension !== 'svg') ConvertSlideImages::dispatch($media->id);

            Toast::success('Информация успешно сохранена');
        } else {
            Toast::warning('Файл не выбран');
        }
    }

    public function deleteMedia(Request $request): void
    {
        $field = Field::find($request->get('id'));
        $field->media()->each(fn($f) => $f->delete());
        Storage::deleteDirectory('building_steps/' . $field->id . '/');
        $field->delete();

        Toast::success('Информация успешно удалена');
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
