<?php

namespace App\Orchid\Layouts\Page;

use Illuminate\Http\Request;
use Orchid\Screen\Fields\Attach;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layouts\Listener;
use Orchid\Screen\Repository;
use Orchid\Support\Facades\Layout;

class VideoSourceListener extends Listener
{
    /**
     * List of field names for which values will be listened.
     *
     * @var string[]
     */
    protected $targets = [
        'video_source'
    ];

    /**
     * The screen's layout elements.
     *
     * @return Layout[]|string[]
     */
    protected function layouts(): iterable
    {
        return [
            Layout::rows([
                Attach::make('preview')
                    ->title('Превью'),
                Select::make('video_source')
                    ->empty('Источник не указан')
                    ->options([
                        'local' => 'Видеофайл',
                        'dzen' => 'Yandex Dzen',
                        'rutube' => 'Rutube',
                        'vk' => 'VK',
                    ])
                    ->title('Источник данных'),
                Attach::make('video')
                    ->accept('video/*')
                    ->errorTypeMessage('Некорректный формат, разрешён только .mp4')
                    ->errorMaxSizeMessage('Некорректный размер, максимум 50 мб')
                    ->maxSize(50)
                    ->canSee($this->query->get('video_source') === 'local')
                    ->title('Видеофайл'),
                Input::make('dzen_id')
                    ->canSee($this->query->get('video_source') === 'dzen')
                    ->help("
                        Шаги для получения ID видео:
                        <br>* Перейти на страницу видео
                        <br>* Нажать на три точки
                        <br>* Нажать на «Поделиться»
                        <br>* Нажать на «Встроить»
                        <br>* Забрать ID видео из ссылки в коде публикации.
                        <br>Пример ссылки видео: https://dzen.ru/embed/XXXX?from_block=partner&from=zen&mute=0&autoplay=0&tv=0
                    ")
                    ->placeholder('XXXX')
                    ->title('ID видео'),
                Input::make('rutube_id')
                    ->canSee($this->query->get('video_source') === 'rutube')
                    ->help("Пример ссылки видео: https://rutube.ru/video/XXXX")
                    ->placeholder('XXXX')
                    ->title('ID видео'),
                Group::make([
                    Input::make('vk_id')
                        ->canSee($this->query->get('video_source') === 'vk')
                        ->help("Пример ссылки видео: https://vkvideo.ru/videoXXXX")
                        ->placeholder('XXXX')
                        ->title('ID видео'),
                    Select::make('vk_domain')
                        ->canSee($this->query->get('video_source') === 'vk')
                        ->help('Используйте com домен, если видео не работает на ru')
                        ->options([
                            'vkvideo.ru' => 'vkvideo.ru',
                            'vk.com' => 'vk.com',
                        ])
                        ->title('Домен')
                ])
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
            ->set('preview', $request->get('preview'))
            ->set('video_source', $request->input('video_source'));
    }
}
