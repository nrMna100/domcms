<?php

namespace App\Orchid\Screens\Pages\Main;

use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\Upload;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;

class MainScreen extends Screen
{
    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        return [];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return 'Главный экран';
    }

    /**
     * The screen's action buttons.
     *
     * @return Action[]
     */
    public function commandBar(): iterable
    {
        return [
            ModalToggle::make('Добавить слайд')
                ->icon('plus-square')
                ->method('addOrEditSlide')
                ->modal('addOrEditSlideModal'),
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
            Layout::modal('addOrEditSlideModal', [
                Layout::rows([
                    Upload::make('image')->title('Картинка')
                ])
            ])
                ->title('Добавление слайда')
                ->applyButton('Сохранить')
                ->withoutCloseButton(),
            Layout::split([
                Layout::sortable('slides', [])
                    ->title('Слайды'),
                Layout::rows([
                    Switcher::make('show_in_menu')
                        ->placeholder('Показывать в меню'),
                    Switcher::make('add_bottom_margin')
                        ->placeholder('Добавлять нижний отступ'),
                ])->title('Настройки')
            ])->ratio('70/30')
        ];
    }
}
