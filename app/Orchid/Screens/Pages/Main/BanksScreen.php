<?php

namespace App\Orchid\Screens\Pages\Main;

use App\Models\Field;
use Illuminate\Http\Request;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Quill;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\Upload;
use Orchid\Screen\Screen;
use Orchid\Screen\Sight;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;

class BanksScreen extends Screen
{
    public string $page_slug = 'banks';

    /**
     * Список полей, которые передаются в контроллер для Vue
     * При добавлении в экран новых полей обязательно добавить их в этот массив
     * @var array|string[]
     */
    public static array $additional_fields = [
        'block_title' => 'string_value',
        'block_menu_label' => 'string_value',
        'block_bottom_margin' => 'bool_value',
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
        $data = [];

        $data['banks'] = $parent->fields()->where('name', 'bank_logo')->orderBy('order')->get();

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
        return 'Банки партнеры';
    }

    /**
     * The screen's action buttons.
     *
     * @return Action[]
     */
    public function commandBar(): iterable
    {
        return [
            ModalToggle::make('Добавить банк')
                ->icon('plus-square')
                ->method('addOrEditBank')
                ->modal('addOrEditBankModal')
                ->modalTitle('Добавление банка'),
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
            Layout::modal('addOrEditBankModal', [
                Layout::rows([
                    Upload::make('bank_logo')
                        ->required()
                        ->title('Логотип'),
                    Quill::make('bank_description')
                        ->title('Описание'),
                ])
            ])
                ->applyButton('Сохранить')
                ->async('asyncGetBank')
                ->title('Редактирование банка')
                ->withoutCloseButton(),
            Layout::split([
                Layout::sortable('banks', [
                    Sight::make()->render(function ($bank) {
                        $logo = $bank->attachments()->first()?->url();

                        return "<img src='{$logo}' style='max-height: 50px' alt='logo'>";
                    }),
                    Sight::make()->render(function ($bank) {
                        return ModalToggle::make('Редактировать банк')
                            ->class('btn btn-default gap-2 icon-link text-decoration-none')
                            ->icon('pencil')
                            ->method('addOrEditBank')
                            ->modal('addOrEditBankModal')
                            ->parameters([
                                'id' => $bank->id
                            ]);
                    }),
                    Sight::make()->render(function ($bank) {
                        return Button::make('Удалить банк')
                            ->class('btn btn-default gap-2 icon-link text-decoration-none')
                            ->icon('trash')
                            ->method('deleteBank')
                            ->parameters([
                                'id' => $bank->id
                            ]);
                    }),
                ]),
                Layout::rows([
                    Input::make('block_title')
                        ->title('Заголовок блока'),
                    Input::make('block_menu_label')
                        ->title('Лейбл в меню'),
                    Switcher::make('block_bottom_margin')
                        ->placeholder('Добавлять нижний отступ')
                        ->sendTrueOrFalse(),
                ])->title('Настройки')
            ])->ratio('70/30')
        ];
    }

    public function asyncGetBank(Request $request):array
    {
        $bank = $request->has('id') ? Field::find($request->get('id')) : null;
        if ($bank) {
            return [
                'bank_logo' => $bank->attachments()->first()?->id,
                'bank_description' => $bank->fields()->where('name', 'bank_description')->first()?->text_value,
            ];
        }

        return [];
    }

    public function addOrEditBank(Request $request): void
    {
        $parent = Field::where([
            'page' => 'main',
            'string_value' => $this->page_slug
        ])->first();
        $bank = $request->has('id') ? Field::find($request->get('id')) : new Field();

        $bank->fill([
            'field_id' => $parent->id,
            'name' => 'bank_logo',
            'page' => $this->page_slug
        ])->save();
        $bank->attachments()->sync($request->input('bank_logo', []));

        Field::updateOrCreate([
            'field_id' => $bank->id,
            'page' => $this->page_slug,
            'name' => 'bank_description',
        ], [
            'text_value' => $request->get('bank_description')
        ]);

        Toast::success('Информация успешно сохранена');
    }

    public function deleteBank(Request $request): void
    {
        Field::find($request->get('id'))?->delete();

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
