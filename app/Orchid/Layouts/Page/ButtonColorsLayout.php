<?php

	namespace App\Orchid\Layouts\Page;

	use App\Orchid\Fields\ColorNullable;
    use Orchid\Screen\Field;
    use Orchid\Screen\Fields\Group;
    use Orchid\Screen\Layouts\Rows;

    class ButtonColorsLayout extends Rows
	{
        protected $prefix;

        public function prefix(?string $prefix): self
        {
            $this->prefix = $prefix;

            return $this;
        }

        /**
         * Get the fields elements to be displayed.
         *
         * @return Field[]
         */
        protected function fields(): iterable
        {
            return [
                Group::make([
                    ColorNullable::make($this->prefix . '_background_color')
                        ->help('Фон')
                        ->title('Цвета без наведения'),
                    ColorNullable::make($this->prefix . '_label_color')
                        ->help('Лейбл'),
                    ColorNullable::make($this->prefix . '_border_color')
                        ->help('Обводка'),
                    ColorNullable::make($this->prefix . '_icon_fill_color')
                        ->help('Фон иконки'),
                    ColorNullable::make($this->prefix . '_icon_border_color')
                        ->help('Обводка иконки'),
                ])->alignEnd(),
                Group::make([
                    ColorNullable::make($this->prefix . '_background_hover_color')
                        ->help('Фон')
                        ->title('Цвета при наведении'),
                    ColorNullable::make($this->prefix . '_label_hover_color')
                        ->help('Лейбл'),
                    ColorNullable::make($this->prefix . '_border_hover_color')
                        ->help('Обводка'),
                    ColorNullable::make($this->prefix . '_icon_fill_hover_color')
                        ->help('Фон иконки'),
                    ColorNullable::make($this->prefix . '_icon_border_hover_color')
                        ->help('Обводка иконки'),
                ])->alignEnd(),
            ];
        }
	}
