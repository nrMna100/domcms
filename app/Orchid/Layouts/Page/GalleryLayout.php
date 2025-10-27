<?php

	namespace App\Orchid\Layouts\Page;

	use Orchid\Screen\Actions\Button;
    use Orchid\Screen\Actions\ModalToggle;
    use Orchid\Screen\Layouts\Sortable;
    use Orchid\Screen\Sight;

    class GalleryLayout extends Sortable
	{
        protected $target;

        public function __construct(string $target)
        {
            $this->target = $target;
        }

        protected function columns(): iterable
        {
            return [
                Sight::make()->render(function ($slide) {
                    $url = $slide->media()->first()?->url() ?? $slide->attachments()->first()?->url();

                    return "<img src='{$url}' alt='Слайд' class='img-thumbnail' style='max-height: 50px'/>";
                }),
                Sight::make()->render(function ($slide) {
                    return ModalToggle::make('')
                        ->class('btn border gap-2')
                        ->icon('pencil')
                        ->method('addOrEditMedia')
                        ->modal('addOrEditMediaModal')
                        ->parameters([
                            'id' => $slide->id,
                            'parent_id' => $this->target,
                        ])
                        ->modalTitle('Редактирование картинки');
                }),
                Sight::make()->render(function ($slide) {
                    return Button::make()->class('btn border gap-2')
                        ->icon('trash')
                        ->method('deleteMedia')
                        ->parameters([
                            'id' => $slide->id
                        ]);
                })
            ];
        }
	}
