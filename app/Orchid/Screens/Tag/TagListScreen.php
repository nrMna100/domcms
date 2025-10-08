<?php

namespace App\Orchid\Screens\Tag;

use App\Models\ResidentialComplex;
use App\Models\ResidentialComplexLabel;
use App\Models\ResidentialComplexTag;
use App\Models\Tag;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Http\Request;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Relation;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Screen;
use Orchid\Screen\Sight;
use Orchid\Support\Facades\Alert;
use Orchid\Support\Facades\Layout;

class TagListScreen extends Screen
{
    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        $user = auth()->user();
        $tag_ids = null;

        if (!auth()->user()->hasAccess('platform.access.admin')) {
            $available_complexes = [];
            foreach (auth()->user()->permissions as $key => $value) {
                if (str_starts_with($key, 'complex') && $value === '1') {
                    $available_complexes[] = explode('.', $key)[1];
                }
            }

            $tag_ids = ResidentialComplexTag::whereIn('residential_complex_id', $available_complexes)
                ->pluck('label_id')
                ->toArray();
        }

        $query = Tag::query();
        $query->when(!$user->hasAccess('platform.access.admin'), function($query) use ($tag_ids) {
            return $query->whereIn('id', $tag_ids);
        });

        return [
            'apartment_tags' => $query
                ->where('apartment_type', 'apartment')
                ->sorted()->get(),
            'commerce_tags' => $query
                ->where('apartment_type', 'commerce')
                ->sorted()->get(),
            'parking_tags' => $query
                ->where('apartment_type', 'parking')
                ->sorted()->get(),
            'storeroom_tags' => $query
                ->where('apartment_type', 'storeroom')
                ->sorted()->get(),
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return 'Список тегов';
    }

    /**
     * The screen's action buttons.
     *
     * @return Action[]
     */
    public function commandBar(): iterable
    {
        return [
            ModalToggle::make('Добавить')
                ->icon('plus-square')
                ->method('addOrEditTag')
                ->modal('addOrEditTagModal')
                ->modalTitle('Добавление тега')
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
            Layout::modal('addOrEditTagModal', [
                Layout::rows([
                    Input::make('tag.name')
                        ->title('Название'),
                    Input::make('tag.text_color')
                        ->title('Цвет текста')
                        ->type('color'),
                    Input::make('tag.bg_color')
                        ->title('Цвет фона')
                        ->type('color'),
                    Select::make('tag.apartment_type')
                        ->options([
                            'apartment' => 'Квартира',
                            'commerce' => 'Коммерческое помещение',
                            'parking' => 'Паркинг',
                            'storeroom' => 'Кладовая',
                        ])
                        ->title('Тип помещения'),
                    Relation::make('residential_complex')
                        ->fromModel(ResidentialComplex::class, 'name', 'id')
                        ->applyScope('user')
                        ->multiple()
                        ->title('Список жилых комплексов')
                ])
            ])
                ->async('asyncGetTag'),
            Layout::tabs([
                'Квартиры' => Layout::sortable('apartment_tags', [
                    Sight::make('')
                        ->render(function (Tag $tag) {
                            $html = "<span class='badge' style='background-color:{$tag->bg_color}; color:{$tag->text_color}'>";
                            $html .= $tag->name;
                            $html .= "</span>";
                            return $html;
                        }),
                    Sight::make('')
                        ->render(function (Tag $tag) {
                            $html = '<div>';
                            foreach ($tag->residential_complexes() as $complex) {
                                $html .= "<span class='badge me-1' style='background-color:gray;'>";
                                $html .= $complex->name;
                                $html .= "</span>";
                            }
                            $html .= '</div>';
                            return $html;
                        }),
                    Sight::make('')
                        ->render(fn ($tag) => ModalToggle::make('Редактировать')
                            ->icon('pencil')
                            ->method('addOrEditTag')
                            ->modal('addOrEditTagModal')
                            ->modalTitle('Редактирование лейбла')
                            ->asyncParameters(['id' => $tag->id])
                            ->style('text-decoration: none'),
                        ),
                    Sight::make('')
                        ->render(fn ($tag) => Button::make('Удалить')
                            ->icon('trash')
                            ->method('deleteTag')
                            ->parameters(['id' => $tag->id])
                            ->style('text-decoration: none'),
                        ),
                ]),
                'Комерческие помещения' => Layout::sortable('commerce_tags', [
                    Sight::make('')
                        ->render(function (Tag $tag) {
                            $html = "<span class='badge' style='background-color:{$tag->bg_color}; color:{$tag->text_color}'>";
                            $html .= $tag->name;
                            $html .= "</span>";
                            return $html;
                        }),
                    Sight::make('')
                        ->render(fn ($tag) => ModalToggle::make('Редактировать')
                            ->icon('pencil')
                            ->method('addOrEditTag')
                            ->modal('addOrEditTagModal')
                            ->modalTitle('Редактирование лейбла')
                            ->asyncParameters(['id' => $tag->id])
                            ->style('text-decoration: none'),
                        ),
                    Sight::make('')
                        ->render(fn ($tag) => Button::make('Удалить')
                            ->icon('trash')
                            ->method('deleteTag')
                            ->parameters(['id' => $tag->id])
                            ->style('text-decoration: none'),
                        ),
                ]),
                'Паркинги' => Layout::sortable('parking_tags', [
                    Sight::make('')
                        ->render(function (Tag $tag) {
                            $html = "<span class='badge' style='background-color:{$tag->bg_color}; color:{$tag->text_color}'>";
                            $html .= $tag->name;
                            $html .= "</span>";
                            return $html;
                        }),
                    Sight::make('')
                        ->render(fn ($tag) => ModalToggle::make('Редактировать')
                            ->icon('pencil')
                            ->method('addOrEditTag')
                            ->modal('addOrEditTagModal')
                            ->modalTitle('Редактирование лейбла')
                            ->asyncParameters(['id' => $tag->id])
                            ->style('text-decoration: none'),
                        ),
                    Sight::make('')
                        ->render(fn ($tag) => Button::make('Удалить')
                            ->icon('trash')
                            ->method('deleteTag')
                            ->parameters(['id' => $tag->id])
                            ->style('text-decoration: none'),
                        ),
                ]),
                'Кладовые' => Layout::sortable('storeroom_tags', [
                    Sight::make('')
                        ->render(function (Tag $tag) {
                            $html = "<span class='badge' style='background-color:{$tag->bg_color}; color:{$tag->text_color}'>";
                            $html .= $tag->name;
                            $html .= "</span>";
                            return $html;
                        }),
                    Sight::make('')
                        ->render(fn ($tag) => ModalToggle::make('Редактировать')
                            ->icon('pencil')
                            ->method('addOrEditTag')
                            ->modal('addOrEditTagModal')
                            ->modalTitle('Редактирование лейбла')
                            ->asyncParameters(['id' => $tag->id])
                            ->style('text-decoration: none'),
                        ),
                    Sight::make('')
                        ->render(fn ($tag) => Button::make('Удалить')
                            ->icon('trash')
                            ->method('deleteTag')
                            ->parameters(['id' => $tag->id])
                            ->style('text-decoration: none'),
                        ),
                ]),
            ]),
        ];
    }

    public function asyncGetTag(Request $request): array
    {
        if ($request->get('id')) {
            $tag = Tag::find($request->get('id'));

            return [
                'tag' => $tag->toArray(),
                'residential_complex' => ResidentialComplexTag::where('tag_id', $tag->id)
                    ->pluck('residential_complex_id')
                    ->toArray(),
            ];
        } else {
            return [];
        }
    }

    public function addOrEditTag(Request $request): void
    {
        $tag = $request->get('id') ? Tag::find($request->get('id')) : new Tag();
        $tag->fill($request->get('tag'))->save();

        if ($request->get('residential_complex')) {
            ResidentialComplexTag::where('tag_id', $tag->id)->get()->each->delete();

            foreach ($request->get('residential_complex') as $residential_complex) {
                ResidentialComplexTag::create([
                    'tag_id' => $tag->id,
                    'residential_complex_id' => $residential_complex,
                ]);
            }
        }

        $message = 'Тег успешно ';
        $message .= $request->get('id') ? 'обновлён' : 'добавлен';
        Alert::success($message);
    }

    public function deleteTag(Request $request): void
    {
        if ($request->get('id')) {
            Tag::destroy($request->get('id'));

            Alert::success('Тег успешно удалён');
        }
    }
}
