<?php

    namespace App\Orchid\Layouts\Page;

    use Orchid\Screen\Field;
    use Orchid\Screen\Fields\Attach;
    use Orchid\Screen\Fields\Input;
    use Orchid\Screen\Fields\TextArea;
    use Orchid\Screen\Layouts\Rows;

    class SeoRows extends Rows
    {
        /**
         * Used to create the title of a group of form elements.
         *
         * @var string|null
         */
        protected $title = 'SEO';

        /**
         * Get the fields elements to be displayed.
         *
         * @return Field[]
         */
        protected function fields(): iterable
        {
            return [
                Input::make('seo_fields.title')
                    ->title('Заголовок'),
                Input::make('seo_fields.title')
                    ->title('Заголовок'),
                TextArea::make('seo_fields.description')
                    ->rows(5)
                    ->title('Описание (meta)'),
                TextArea::make('seo_fields.keywords')
                    ->rows(3)
                    ->title('Ключевые слова (meta)'),
                Input::make('seo_fields.og_title')
                    ->title('OG:Заголовок'),
                TextArea::make('seo_fields.og_description')
                    ->rows(5)
                    ->title('OG:Описание (meta)'),
                Attach::make('seo_fields.og_image')
                    ->accept('.gif,.jpg,.jpeg,.png,.svg,.webp')
                    ->errorMaxSizeMessage('Размер файла слишком большой, разрешается не более 20 мб.')
                    ->errorTypeMessage('Некорректный тип файла, разрешается только .gif, .jpg, .jpeg, .png, .svg, .webp')
                    ->help('Рекомендуемый размер 1200×628')
                    ->maxSize(20)
                    ->title('OG:Картинка (meta)'),
            ];
        }
    }
