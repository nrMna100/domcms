<?php

namespace App\Orchid\Screens\Pages;

use App\Helpers\SeoHelper;
use App\Models\Field;
use App\Orchid\Layouts\Page\SeoRows;
use Illuminate\Http\Request;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Quill;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;

class PolicyScreen extends Screen
{
    public string $page_slug = 'policy';

    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        $fields = Field::where('page', $this->page_slug)->get();
        $seo_fields = Field::where('page', 'policy_seo')->get();

        return [
            'title' => $fields->where( 'name', 'title')->first()?->string_value,
            'content' => $fields->where( 'name', 'content')->first()?->text_value,
            'seo_fields' => SeoHelper::seoFields($seo_fields)
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return 'Политика конфиденциальности';
    }

    /**
     * The screen's action buttons.
     *
     * @return Action[]
     */
    public function commandBar(): iterable
    {
        return [
            Button::make('Сохранить')
                ->icon('save')
                ->method('save'),
            Link::make('Перейти')
                ->icon('arrow-right-square')
                ->target('_blank')
                ->route('policy')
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
            Layout::split([
                Layout::rows([
                    Input::make('title')->title("Заголовок"),
                    Quill::make('content')->title("Контент"),
                ]),
                SeoRows::class
            ])->ratio('70/30'),
        ];
    }

    public function save(Request $request): void
    {
        Field::updateOrCreate([
            'page' => $this->page_slug,
            'name' => 'title',
        ], [
            'string_value' => $request->get('title'),
        ]);
        Field::updateOrCreate([
            'page' => $this->page_slug,
            'name' => 'content',
        ], [
            'text_value' => $request->get('content'),
        ]);
        SeoHelper::save($request, 'policy_seo');

        Toast::success('Информация успешно сохранена');
    }
}
