<?php

namespace App\Orchid\Layouts\Page;

use App\Orchid\Fields\ColorNullable;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Http\Request;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Layouts\Listener;
use Orchid\Screen\Repository;
use Orchid\Support\Facades\Layout;

class DataSourceListener extends Listener
{
    /**
     * List of field names for which values will be listened.
     *
     * @var string[]
     */
    protected $targets = [
        'data_source'
    ];

    /**
     * The screen's layout elements.
     *
     * @return Layout[]|string[]
     * @throws BindingResolutionException
     */
    protected function layouts(): iterable
    {
        return [
            Layout::rows([
                Input::make('block_title')
                    ->title('Заголовок блока'),
                Input::make('block_menu_label')
                    ->title('Лейбл в меню'),
                Switcher::make('block_bottom_margin')
                    ->placeholder('Добавлять нижний отступ')
                    ->sendTrueOrFalse(),
                Select::make('data_source')
                    ->empty('Источник не указан')
                    ->options([
                        'domcms' => 'DomCMS',
                        'domoplaner' => 'Домопланер'
                    ])
                    ->title('Источник данных'),
                Input::make('domoplaner_feed_id')
                    ->canSee($this->query->get('data_source') === 'domoplaner')
                    ->title('ID фида'),
                ColorNullable::make('main_color')
                    ->title('Основной цвет (переопределяет настройки)')
            ])->title('Настройки')
        ];
    }

    /**
     * Update state
     *
     * @param Repository $repository
     * @param Request $request
     *
     * @return Repository
     */
    public function handle(Repository $repository, Request $request): Repository
    {
        return $repository
            ->set('block_title', $request->input('block_title'))
            ->set('block_menu_label', $request->input('block_menu_label'))
            ->set('block_bottom_margin', $request->input('block_bottom_margin'))
            ->set('data_source', $request->input('data_source'));
    }
}
