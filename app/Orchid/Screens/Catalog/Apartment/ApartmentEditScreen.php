<?php

namespace App\Orchid\Screens\Catalog\Apartment;

use App\Jobs\ConvertImages;
use App\Models\Apartment;
use App\Models\ApartmentLabel;
use App\Models\ApartmentTag;
use App\Models\Building;
use App\Models\Label;
use App\Models\Media;
use App\Models\Tag;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Quill;
use Orchid\Screen\Fields\Relation;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Screen;
use Orchid\Screen\Sight;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Alert;
use Orchid\Support\Facades\Layout;

class ApartmentEditScreen extends Screen
{
    public $building;
    public $apartment;
    public $fields_show;

    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(Building $building, Apartment $apartment): iterable
    {
        $fields_show = (object)[
            'entrance' => in_array($apartment->type, ['apartment', 'commerce', 'parking', 'storeroom']),
            'floor' => in_array($apartment->type, ['apartment', 'commerce', 'parking', 'storeroom']),
            'room_count' => in_array($apartment->type, ['apartment']),
            'plan_type' => in_array($apartment->type, ['apartment']),
            'number' => in_array($apartment->type, ['apartment', 'commerce', 'parking', 'storeroom']),
            'name' => in_array($apartment->type, ['apartment', 'commerce', 'parking', 'storeroom']),
            'area' => in_array($apartment->type, ['apartment', 'commerce', 'parking', ]),
            'description' => in_array($apartment->type, ['apartment', 'commerce', 'parking', 'storeroom']),
            'status' => in_array($apartment->type, ['apartment', 'commerce', 'parking', 'storeroom']),
            'price' => in_array($apartment->type, ['apartment', 'commerce', 'parking', 'storeroom']),
            'price_per_meter' => in_array($apartment->type, ['apartment', 'commerce', 'parking', 'storeroom']),
            'discount' => in_array($apartment->type, ['apartment', 'commerce', 'parking', 'storeroom']),
            'deadline' => in_array($apartment->type, ['apartment', 'commerce', 'parking', 'storeroom']),
            'finishing_type' => in_array($apartment->type, ['apartment']),
            'plan' => in_array($apartment->type, ['apartment', 'commerce', 'parking', 'storeroom']),
            'order' => in_array($apartment->type, ['apartment', 'commerce', 'parking', 'storeroom']),
            'external_id' => in_array($apartment->type, ['apartment', 'commerce', 'parking', 'storeroom']),
            'label' => in_array($apartment->type, ['apartment', 'commerce', 'parking', 'storeroom']),
            'tag' => in_array($apartment->type, ['apartment', 'commerce', 'parking', 'storeroom']),
            'avito_feed_params' => in_array($apartment->type, ['apartment']),
        ];

        return [
            'building' => $building,
            'apartment' => $apartment,
            'fields_show' => $fields_show,
            'plans' => Media::where('apartment_id', $apartment->id)
                ->where('group', 'original')
                ->where('extension', '!=', 'webp')
                ->sorted()
                ->get(),
            'labels' => $apartment->labels()->get(),
            'feed' =>$apartment->feed,
            'tags' => $apartment->tags()->get(),
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return $this->apartment->getName();
    }

    /**
     * The screen's action buttons.
     *
     * @return Action[]
     */
    public function commandBar(): iterable
    {
        return [
            DropDown::make('Добавить')
                ->icon('plus-square')
                ->list([
                    ModalToggle::make('Картинки')
                        ->canSee($this->fields_show->plan)
                        ->icon('image')
                        ->method('addMedia')
                        ->modal('addMediaModal'),
                    ModalToggle::make('Лейблы')
                        ->canSee($this->fields_show->label)
                        ->icon('bookmarks')
                        ->method('addLabel')
                        ->modal('addLabelModal'),
                    ModalToggle::make('Теги')
                        ->canSee($this->fields_show->tag)
                        ->icon('tags')
                        ->method('addTag')
                        ->modal('addTagModal'),
                ]),
            Button::make('Сохранить')
                ->icon('save')
                ->method('save'),
            Link::make('Перейти')
                ->icon('arrow-right-square')
                ->target('_blank')
                ->route('apartment', ['apartment' => $this->apartment->id]),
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
            Layout::modal('addMediaModal', [
                Layout::rows([
                    Input::make('media')
                        ->accept('image/*')
                        ->multiple()
                        ->help('Максимальный вес 10мб.')
                        ->type('file'),
                ])
            ])
                ->applyButton('Загрузить')
                ->title('Добавить картинки'),
            Layout::modal('addLabelModal', [
                Layout::rows([
                    Relation::make('label')
                        ->fromModel(Label::class, 'name', 'id')
                        ->applyScope($this->apartment->type)
                        ->multiple()
                        ->title('Список лейблов')
                ])
            ])
                ->applyButton('Добавить')
                ->title('Добавить лейблы'),
            Layout::modal('addTagModal', [
                Layout::rows([
                    Relation::make('tag')
                        ->fromModel(Tag::class, 'name', 'id')
                        ->applyScope($this->apartment->type)
                        ->multiple()
                        ->title('Список тегов')
                ])
            ])
                ->applyButton('Добавить')
                ->title('Добавить теги'),
            Layout::split([
                Layout::rows([
                    Group::make([
                        Switcher::make('apartment.is_active')
                            ->sendTrueOrFalse()
                            ->title('Активность'),
                        Switcher::make('apartment.is_promotional')
                            ->sendTrueOrFalse()
                            ->title('Акция'),
                    ]),
                    Input::make('apartment.name')
                        ->canSee($this->fields_show->name)
                        ->title('Название'),
                    Group::make([
                        Input::make('apartment.entrance')
                            ->canSee($this->fields_show->entrance)
                            ->min(1)
                            ->max(100)
                            ->title('Подъезд')
                            ->type('number'),
                        Input::make('apartment.floor')
                            ->canSee($this->fields_show->floor)
                            ->min(-100)
                            ->max(100)
                            ->required()
                            ->title('Этаж')
                            ->type('number'),
                        Input::make('apartment.number')
                            ->canSee($this->fields_show->number)
                            ->min(1)
                            ->max(10000)
                            ->title('Номер')
                            ->type('number'),
                    ]),
                    Group::make([
                        Input::make('apartment.area')
                            ->canSee($this->fields_show->area)
                            ->min(0)
                            ->max(1000)
                            ->required()
                            ->step(0.01)
                            ->title('Площадь')
                            ->type('number'),
                        Input::make('apartment.room_count')
                            ->canSee($this->fields_show->room_count)
                            ->min(0)
                            ->max(100)
                            ->required()
                            ->title('Количество комнат')
                            ->type('number')
                            ->value(0)
                            ->help('Для студии укажите 0'),
                    ]),
                    Group::make([
                        Input::make('apartment.price')
                            ->canSee($this->fields_show->price)
                            ->min(0)
                            ->max(1000000000)
                            ->required()
                            ->title('Цена  (₽)')
                            ->type('number')
                            ->value(0),
                        Input::make('apartment.price_per_meter')
                            ->canSee($this->fields_show->price_per_meter)
                            ->min(0)
                            ->max(10000000)
                            ->required()
                            ->title('Цена за м²  (₽)')
                            ->type('number')
                            ->value(0),
                        Input::make('apartment.discount')
                            ->canSee($this->fields_show->discount)
                            ->min(0)
                            ->max(100)
                            ->title('Скидка (%)')
                            ->type('number'),
                    ]),
                    Group::make([
                        Relation::make('apartment.plan_type')
                            ->canSee($this->fields_show->plan_type)
                            ->allowAdd()
                            ->allowEmpty()
                            ->fromModel(Apartment::class, 'plan_type', 'plan_type')
                            ->title('Тип планировки'),
                        Select::make('apartment.status')
                            ->canSee($this->fields_show->status)
                            ->options([
                                'В продаже',
                                'Забронировано',
                                'Продано',
                            ])
                            ->title('Статус')
                    ]),
                    Group::make([
                        Input::make('apartment.deadline')
                            ->canSee($this->fields_show->deadline)
                            ->title('Срок сдачи')
                            ->type('date'),
                        Relation::make('apartment.finishing_type')
                            ->canSee($this->fields_show->finishing_type)
                            ->allowAdd()
                            ->fromModel(Apartment::class, 'finishing_type', 'finishing_type')
                            ->title('Тип отделки'),
                    ]),
                    Group::make([
                        Input::make('apartment.order')
                            ->canSee($this->fields_show->order)
                            ->min(0)
                            ->max(100000)
                            ->required()
                            ->title('Порядковый номер')
                            ->type('number'),
                        Input::make('apartment.external_id')
                            ->canSee($this->fields_show->external_id)
                            ->title('ID'),
                    ]),
                    Relation::make('apartment.group_id')
                        ->allowEmpty()
                        ->applyScope('other', $this->apartment->id, $this->building->id)
                        ->fromModel(Apartment::class, 'name', 'id')
                        ->canSee($this->fields_show->external_id)
                        ->title('Общая планировка')
                        ->help('Для группировки квартир в каталоге'),
                    Input::make('apartment.id')
                        ->title('Уникальный ID')
                        ->disabled(),
                ]),
                Layout::tabs([
                    'Картинки' => Layout::sortable('plans', [
                        Sight::make('')->render(function ($media) {
                            $resize = $media->url('400') ?? $media->url('original');
                            return "<a href='{$media->url('original')}' data-fancybox><img src='{$resize}' class='img-thumbnail' style='max-width:100px;min-width:100px;max-height:50px' alt='{$this->apartment->getName()}'></a>";
                        }),
                        Sight::make('')->render(function ($media) {
                            return $media->name;
                        }),
                        Sight::make('')->render(function ($media) {
                            return Button::make('Удалить')
                                ->icon('trash')
                                ->method('deleteMedia')
                                ->parameters([
                                    'media_id' => $media->id
                                ])
                                ->style('text-decoration: none');
                        }),
                    ]),
                    'Лейблы' => Layout::table('labels', [
                        TD::make('', 'Название')
                            ->render(function (Label $label) {
                                $html = "<span class='badge' style='background-color:{$label->bg_color}; color:{$label->text_color}'>";
                                $html .= $label->name;
                                $html .= "</span>";
                                return $html;
                            }),
                        TD::make('id', 'Действия')
                            ->render(function (Label $label) {
                                return Button::make('Удалить')
                                    ->icon('trash')
                                    ->method('deleteLabel')
                                    ->parameters([
                                        'id' => $label->id
                                    ]);
                            })->alignRight()
                    ]),
                    'Теги' => Layout::table('tags', [
                        TD::make('', 'Название')
                            ->render(function (Tag $tag) {
                                $html = "<span class='badge' style='background-color:{$tag->bg_color}; color:{$tag->text_color}'>";
                                $html .= $tag->name;
                                $html .= "</span>";
                                return $html;
                            }),
                        TD::make('id', 'Действия')
                            ->render(function (Tag $tag) {
                                return Button::make('Удалить')
                                    ->icon('trash')
                                    ->method('deleteTag')
                                    ->parameters([
                                        'id' => $tag->id
                                    ]);
                            })->alignRight()
                    ]),
                    'Описание' => Layout::rows([
                        Quill::make('apartment.description')
                            ->canSee($this->fields_show->description)
                            ->title('Описание')
                            ->toolbar(["text", "color", "header", "list"]),
                    ]),
                    'Данные для фидов' =>
                        $this->fields_show->avito_feed_params ?
                            Layout::accordion([
                                'Авито' => Layout::rows([
                                    Quill::make('feed.avito_descr')
                                        ->title('Описание')
                                        ->help('Строка не более 7500 символов.'),
                                    Select::make('feed.avito_decoration')
                                        ->options([
                                            'Без отделки' => 'Без отделки',
                                            'Предчистовая' => 'Предчистовая',
                                            'Чистовая' => 'Чистовая'
                                        ])
                                        ->title('Отделка помещения'),
                                    Select::make('feed.avito_status')
                                        ->options([
                                            'Квартира' => 'Квартира',
                                            'Апартаменты' => 'Апартаменты'
                                        ])
                                        ->title('Статус недвижимости')
                                ]),
                                'Циан' => Layout::rows([
                                    Input::make('feed.cian_external_id')
                                        ->title('Внешний идентификатор объявления')
                                        ->help('Уникальный номер объекта в фиде / <a href="https://promo.cian.site/crm" target="_blank">CRM-системе</a>.'),
                                    Select::make('feed.cian_booking_status')
                                        ->options([
                                            'free' => 'Свободно',
                                            'booked' => 'Забронировано',
                                        ])
                                        ->title('Статус бронирования'),
                                    Input::make('feed.cian_flat_rooms_count')
                                        ->title('Количество комнат')
                                        ->type('number')
                                        ->help('Варианты заполнения:<br>
                                            от 1 до 5 – комнатность квартиры<br>
                                            6 – многокомнатная квартира (более 5 комнат)<br>
                                            7 – свободная планировка<br>
                                            9 – студия<br>
                                            Можно указать до 5 комнат. В объявлении будет «Многокомнатная квартира».'),
                                    Input::make('feed.cian_floor_number')
                                        ->title('Этаж реализуемого объекта')
                                        ->type('number')
                                        ->help('Если цокольный этаж, укажите: –1, если подвал: –2.'),
                                ]),
                                'Яндекс недвижимость' => Layout::rows([
                                    Select::make('feed.yandex_deal_status')
                                        ->options([
                                            'первичная продажа' => 'первичная продажа',
                                            'продажа от застройщика' => 'продажа от застройщика',
                                            'прямая продажа' => 'прямая продажа',
                                            'переуступка' => 'переуступка',
                                            'reassignment' => 'reassignment',
                                            '214ФЗ' => '214ФЗ',
                                            'ФЗ 214' => 'ФЗ 214',
                                            '214 ФЗ' => '214 ФЗ',
                                            'ФЗ214<' => 'ФЗ214<',
                                            '214' => '214',
                                            'по 214 фз' => 'по 214 фз',
                                        ])
                                        ->title('Тип сделки')
                                        ->help('Возможные значения:<br>
                                          * <strong>первичная продажа</strong>, <strong>продажа от застройщика</strong> — объект продает застройщик;<br>
                                          * <strong>прямая продажа</strong> — право собственности на объект принадлежит не застройщику;<br>
                                          * <strong>переуступка</strong>, <strong>reassignment</strong> — объект продает частное лицо или агентство, но права собственности еще нет;<br>
                                          * <strong>214ФЗ</strong>, <strong>ФЗ 214</strong>, <strong>214 ФЗ</strong>, <strong>ФЗ214<</strong>, <strong>214</strong>, <strong>по 214 фз</strong> — объект продается по федеральному закону № 214-ФЗ.
                                        '),
                                    Input::make('feed.yandex_living_space')
                                        ->min(0)
                                        ->max(1000)
                                        ->step(0.01)
                                        ->title('Жилая площадь')
                                        ->type('number'),
                                ])
                            ])
                            :
                            Layout::view('orchid.layouts.empty_feed_params')
                ]),
            ])->ratio('40/60')
        ];
    }

    public function addMedia(Request $request): void
    {
        if ($request->file('media')) {
            foreach ($request->file('media') as $file) {
                if (!$this->apartment->media()->where('hash', md5_file($file->getRealPath()))->exists()) {
                    $file_name = Str::slug(explode('.'.$file->getClientOriginalExtension(), $file->getClientOriginalName())[0]);

                    Storage::putFileAs('apartments/' . $this->apartment->id . '/original/', $file, $file_name . '.' . $file->getClientOriginalExtension());
                    $media = Media::create([
                        'name' => $file_name,
                        'original_name' => $file_name . '.' . $file->getClientOriginalExtension(),
                        'mime' => $file->getClientMimeType(),
                        'extension' => $file->getClientOriginalExtension(),
                        'size' => $file->getSize(),
                        'path' => 'apartments/' . $this->apartment->id . '/original/',
                        'user_id' => Auth::id(),
                        'hash' => md5_file($file->getRealPath()),
                        'apartment_id' => $this->apartment->id,
                        'group' => 'original'
                    ]);

                    if ($media->extension !== 'svg') ConvertImages::dispatch($media->id);
                }
            }

            Alert::success('Картинки успешно загружены');
        }
    }

    public function deleteMedia(Request $request): void
    {
        $media = Media::find($request->get('media_id'));
        $media->children()->get()->each->delete();
        $media->delete();

        Alert::success('Картинка успешно удалена');
    }

    public function addLabel(Request $request): void
    {
        if ($request->get('label')) {
            foreach ($request->get('label') as $label) {
                ApartmentLabel::create([
                    'apartment_id' => $this->apartment->id,
                    'label_id' => $label
                ]);
            }

            Alert::success('Лейблы успешно добавлены');
        }
    }

    public function deleteLabel(Request $request): void
    {
        ApartmentLabel::where('apartment_id', $this->apartment->id)
            ->where('label_id', $request->get('id'))
            ->first()?->delete();

        Alert::success('Лейбл успешно удалён');
    }

    public function addTag(Request $request): void
    {
        if ($request->get('tag')) {
            foreach ($request->get('tag') as $tag) {
                ApartmentTag::create([
                    'apartment_id' => $this->apartment->id,
                    'tag_id' => $tag
                ]);
            }

            Alert::success('Теги успешно добавлены');
        }
    }

    public function deleteTag(Request $request): void
    {
        ApartmentTag::where('apartment_id', $this->apartment->id)
            ->where('tag_id', $request->get('id'))
            ->first()?->delete();

        Alert::success('Тег успешно удалён');
    }

    public function save(Request $request): void
    {
        $this->apartment->fill($request->get('apartment'))->save();
        $this->apartment?->feed()->updateOrCreate([], $request->get('feed', []));

        $this->building?->fill(['floors' => $this->getFloorsAmount()])->save();

        $message = $this->apartment->getName() . ' успешно ';
        switch ($this->apartment->type) {
            case 'apartment':
            case 'storeroom':
                $message .= 'обновлена';
                break;
            case 'commerce':
                $message .= 'обновлено';
                break;
            case 'parking':
                $message .= 'обновлён';
                break;
        }

        Alert::success($message);
    }

    public function getFloorsAmount(): int
    {
        $maxFloor = Apartment::where("type", $this->apartment?->type)
            ->where("building_id", $this->building?->id)
            ->max('floor');

        return $maxFloor ?? 0;
    }
}
