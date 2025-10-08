<?php

namespace App\Orchid\Screens\Label;

use App\Models\Label;
use App\Models\ResidentialComplex;
use App\Models\ResidentialComplexLabel;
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

class LabelListScreen extends Screen
{
    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        $label_ids = null;

        $available_complexes = [];
        if (!auth()->user()->hasAccess('platform.access.admin')) {
            foreach (auth()->user()->permissions as $key => $value) {
                if (str_starts_with($key, 'complex') && $value === '1') {
                    $available_complexes[] = explode('.', $key)[1];
                }
            }

            $label_ids = ResidentialComplexLabel::whereIn('residential_complex_id', $available_complexes)
                ->pluck('label_id')
                ->toArray();
        }

        $query = Label::query();
        $query->when(!auth()->user()->hasAccess('platform.access.admin'), function($query) use ($label_ids) {
            return $query->whereIn('id', $label_ids);
        });

        return [
            'apartment_labels' => $query
                ->where('apartment_type', 'apartment')
                ->sorted()->get(),
            'commerce_labels' => $query
                ->where('apartment_type', 'commerce')
                ->sorted()->get(),
            'parking_labels' => $query
                ->where('apartment_type', 'parking')
                ->sorted()->get(),
            'storeroom_labels' => $query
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
        return 'Список лейблов';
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
                ->method('addOrEditLabel')
                ->modal('addOrEditLabelModal')
                ->modalTitle('Добавление лейбла')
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
            Layout::modal('addOrEditLabelModal', [
                Layout::rows([
                    Input::make('label.name')
                        ->title('Название'),
                    Input::make('label.text_color')
                        ->title('Цвет текста')
                        ->type('color'),
                    Input::make('label.bg_color')
                        ->title('Цвет фона')
                        ->type('color'),
                    Select::make('label.apartment_type')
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
                ->async('asyncGetLabel'),
            Layout::tabs([
                'Квартиры' => Layout::sortable('apartment_labels', [
                    Sight::make('')
                        ->render(function (Label $label) {
                            $html = "<span class='badge' style='background-color:{$label->bg_color}; color:{$label->text_color}'>";
                            $html .= $label->name;
                            $html .= "</span>";
                            return $html;
                        }),
                    Sight::make('')
                        ->render(function (Label $label) {
                            $html = '<div>';
                            foreach ($label->residential_complexes() as $complex) {
                                $html .= "<span class='badge me-1' style='background-color:gray;'>";
                                $html .= $complex->name;
                                $html .= "</span>";
                            }
                            $html .= '</div>';
                            return $html;
                        }),
                    Sight::make('')
                        ->render(fn ($label) => ModalToggle::make('Редактировать')
                            ->icon('pencil')
                            ->method('addOrEditLabel')
                            ->modal('addOrEditLabelModal')
                            ->modalTitle('Редактирование лейбла')
                            ->asyncParameters(['id' => $label->id])
                            ->style('text-decoration: none'),
                        ),
                    Sight::make('')
                        ->render(fn ($label) => Button::make('Удалить')
                            ->icon('trash')
                            ->method('deleteLabel')
                            ->parameters(['id' => $label->id])
                            ->style('text-decoration: none'),
                        ),
                ]),
                'Комерческие помещения' => Layout::sortable('commerce_labels', [
                    Sight::make('')
                        ->render(function (Label $label) {
                            $html = "<span class='badge' style='background-color:{$label->bg_color}; color:{$label->text_color}'>";
                            $html .= $label->name;
                            $html .= "</span>";
                            return $html;
                        }),
                    Sight::make('')
                        ->render(fn ($label) => ModalToggle::make('Редактировать')
                            ->icon('pencil')
                            ->method('addOrEditLabel')
                            ->modal('addOrEditLabelModal')
                            ->modalTitle('Редактирование лейбла')
                            ->asyncParameters(['id' => $label->id])
                            ->style('text-decoration: none'),
                        ),
                    Sight::make('')
                        ->render(fn ($label) => Button::make('Удалить')
                            ->icon('trash')
                            ->method('deleteLabel')
                            ->parameters(['id' => $label->id])
                            ->style('text-decoration: none'),
                        ),
                ]),
                'Паркинги' => Layout::sortable('parking_labels', [
                    Sight::make('')
                        ->render(function (Label $label) {
                            $html = "<span class='badge' style='background-color:{$label->bg_color}; color:{$label->text_color}'>";
                            $html .= $label->name;
                            $html .= "</span>";
                            return $html;
                        }),
                    Sight::make('')
                        ->render(fn ($label) => ModalToggle::make('Редактировать')
                            ->icon('pencil')
                            ->method('addOrEditLabel')
                            ->modal('addOrEditLabelModal')
                            ->modalTitle('Редактирование лейбла')
                            ->asyncParameters(['id' => $label->id])
                            ->style('text-decoration: none'),
                        ),
                    Sight::make('')
                        ->render(fn ($label) => Button::make('Удалить')
                            ->icon('trash')
                            ->method('deleteLabel')
                            ->parameters(['id' => $label->id])
                            ->style('text-decoration: none'),
                        ),
                ]),
                'Кладовые' => Layout::sortable('storeroom_labels', [
                    Sight::make('')
                        ->render(function (Label $label) {
                            $html = "<span class='badge' style='background-color:{$label->bg_color}; color:{$label->text_color}'>";
                            $html .= $label->name;
                            $html .= "</span>";
                            return $html;
                        }),
                    Sight::make('')
                        ->render(fn ($label) => ModalToggle::make('Редактировать')
                            ->icon('pencil')
                            ->method('addOrEditLabel')
                            ->modal('addOrEditLabelModal')
                            ->modalTitle('Редактирование лейбла')
                            ->asyncParameters(['id' => $label->id])
                            ->style('text-decoration: none'),
                        ),
                    Sight::make('')
                        ->render(fn ($label) => Button::make('Удалить')
                            ->icon('trash')
                            ->method('deleteLabel')
                            ->parameters(['id' => $label->id])
                            ->style('text-decoration: none'),
                        ),
                ]),
            ]),
        ];
    }

    public function asyncGetLabel(Request $request): array
    {
        if ($request->get('id')) {
            $label = Label::find($request->get('id'));

            return [
                'label' => $label->toArray(),
                'residential_complex' => ResidentialComplexLabel::where('label_id', $label->id)
                    ->pluck('residential_complex_id')
                    ->toArray(),
            ];
        } else {
            return [];
        }
    }

    public function addOrEditLabel(Request $request): void
    {
        $label = $request->get('id') ? Label::find($request->get('id')) : new Label();
        $label->fill($request->get('label'))->save();

        if ($request->get('residential_complex')) {
            ResidentialComplexLabel::where('label_id', $label->id)->get()->each->delete();

            foreach ($request->get('residential_complex') as $residential_complex) {
                ResidentialComplexLabel::create([
                    'label_id' => $label->id,
                    'residential_complex_id' => $residential_complex,
                ]);
            }
        }

        $message = 'Лейбл успешно ';
        $message .= $request->get('id') ? 'обновлён' : 'добавлен';
        Alert::success($message);
    }

    public function deleteLabel(Request $request): void
    {
        if ($request->get('id')) {
            Label::destroy($request->get('id'));

            Alert::success('Лейбл успешно удалён');
        }
    }
}
