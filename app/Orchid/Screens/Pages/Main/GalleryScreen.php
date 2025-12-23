<?php

namespace App\Orchid\Screens\Pages\Main;

use App\Jobs\ConvertSlideImages;
use App\Models\Field;
use App\Models\Media;
use App\Orchid\Fields\ColorNullable;
use App\Orchid\Layouts\Page\GalleryLayout;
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
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;

class GalleryScreen extends Screen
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
        'common_label_background_hover_color' => 'string_value',
        'common_label_background_color' => 'string_value',
    ];
    public string $page_slug = 'gallery';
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
            $data[$group->id] = $group->fields()->where('name', 'group_media')->orderBy('order')->get();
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
        return 'Галерея';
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
                $groups_layout_data["<span class='badge' style='background-color: $bg_color'>#$order $name</span>"] =
                    [
                        new GalleryLayout($group->id),
                        Layout::rows([
                            Group::make([
                                Input::make('')->type('hidden'),
                                ModalToggle::make('Добавить фото')
                                    ->class('btn btn-default gap-2 icon-link text-decoration-none')
                                    ->icon('plus-square')
                                    ->method('addOrEditMedia')
                                    ->modal('addOrEditMediaModal')
                                    ->modalTitle('Добавление картинки')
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
                            ])->widthColumns('1fr 160px 214px 164px'),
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
                    Switcher::make('block_bottom_margin')
                        ->placeholder('Добавлять нижний отступ')
                        ->sendTrueOrFalse(),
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

        Toast::success('Информация успешно сохранена');

        return redirect()->route('site.pages.main.gallery');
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
            $field->media()->each(fn($f) => $f->delete());
            Storage::deleteDirectory('galleries/' . $field->id . '/');
            $field->delete();
        });
        $group->delete();

        Toast::success('Информация успешно удалена');

        return redirect()->route('site.pages.main.gallery');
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
                'name' => 'group_media',
                'page' => $this->page_slug,
            ])->save();

            $file = $request->file('media');

            $field->media()->each(fn($f) => $f->delete());
            Storage::deleteDirectory('galleries/' . $field->id . '/');

            $file_name = Str::slug(explode('.' . $file->getClientOriginalExtension(), $file->getClientOriginalName())[0]);

            Storage::putFileAs('galleries/' . $field->id . '/original/', $file, $file_name . '.' . $file->getClientOriginalExtension());
            $media = Media::create([
                'name' => $file_name,
                'original_name' => $file_name . '.' . $file->getClientOriginalExtension(),
                'mime' => $file->getClientMimeType(),
                'extension' => $file->getClientOriginalExtension(),
                'size' => $file->getSize(),
                'path' => 'galleries/' . $field->id . '/original/',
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
        Storage::deleteDirectory('galleries/' . $field->id . '/');
        $field->delete();

        Toast::success('Информация успешно удалена');
    }
}
