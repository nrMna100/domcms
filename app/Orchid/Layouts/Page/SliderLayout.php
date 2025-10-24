<?php

	namespace App\Orchid\Layouts\Page;

    use Orchid\Screen\Actions\Button;
    use Orchid\Screen\Actions\ModalToggle;
    use Orchid\Screen\Layouts\Sortable;
    use Orchid\Screen\Sight;

    class SliderLayout extends Sortable
	{

        protected $target = 'slides';

        protected function columns(): iterable
        {
            return [
                Sight::make('image')->render(function ($slide) {
                    $url = $slide->media()->first()?->url() ?? $slide->attachments()->first()?->url();

                    return "<img src='{$url}' alt='Слайд' class='img-thumbnail' style='max-height: 50px'/>";
                }),
                Sight::make('')->render(function ($slide) {
                    return ModalToggle::make('')
                        ->class('btn border gap-2')
                        ->icon('pencil')
                        ->method('addOrEditSlide')
                        ->modal('addOrEditSlideModal')->parameters([
                            'id' => $slide->id
                        ])
                        ->modalTitle('Редактирование слайда');
                }),
                Sight::make('')->render(function ($slide) {
                    return Button::make('')->class('btn border gap-2')
                        ->icon('trash')
                        ->method('deleteSlide')
                        ->parameters([
                            'id' => $slide->id
                        ]);
                })
            ];
        }
	}
