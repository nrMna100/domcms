<?php

	namespace App\Orchid\Layouts\Page;

	use Orchid\Screen\Actions\Button;
    use Orchid\Screen\Actions\ModalToggle;
    use Orchid\Screen\Layouts\Sortable;
    use Orchid\Screen\Sight;

    class GeotagLayout extends Sortable
	{
        protected $target;

        public function __construct(string $target)
        {
            $this->target = $target;
        }

        protected function columns(): iterable
        {
            return [
                Sight::make()->render(function ($geotag) {
                    $latitude = $geotag->fields()->where('name', 'geotag_latitude')->first()?->float_value;
                    $longitude = $geotag->fields()->where('name', 'geotag_longitude')->first()?->float_value;
                    $name = "<div>$geotag->string_value</div>";
                    $name .= "<small class='form-text text-muted'>[$latitude, $longitude]</small>";

                    return $name;
                }),
                Sight::make()->render(function ($slide) {
                    return ModalToggle::make('')
                        ->class('btn border gap-2')
                        ->icon('pencil')
                        ->method('addOrEditGeotag')
                        ->modal('addOrEditGeotagModal')
                        ->parameters([
                            'id' => $slide->id,
                            'parent_id' => $this->target,
                        ])
                        ->modalTitle('Редактирование геотега');
                }),
                Sight::make()->render(function ($slide) {
                    return Button::make()->class('btn border gap-2')
                        ->icon('trash')
                        ->method('deleteGeotag')
                        ->parameters([
                            'id' => $slide->id
                        ]);
                })
            ];
        }
	}
