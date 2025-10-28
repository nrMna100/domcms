<?php

	namespace App\Orchid\Layouts\Page;

	use Orchid\Screen\Fields\Input;
    use Orchid\Screen\Layouts\Rows;

    class ModalLayout extends Rows
	{
        protected $prefix;

        public function prefix(?string $prefix): self
        {
            $this->prefix = $prefix;

            return $this;
        }

        public function fields(): array
        {
            return [
                Input::make($this->prefix . '_form_title')
                    ->placeholder('Получить консультацию по ипотеке')
                    ->title('Заголовок формы'),
                Input::make($this->prefix . '_form_subtitle')
                    ->placeholder('Оставьте контактные данные, и мы свяжемся с вами в ближайшее время')
                    ->title('Подзаголовок формы'),
                Input::make($this->prefix . '_form_submit_label')
                    ->placeholder('Отправить')
                    ->title('Лейбл кнопки отправки'),
                Input::make($this->prefix . '_form_yandex_goal')
                    ->title('Уникальная цель Яндекс метрики'),
            ];
        }
	}
