<?php

namespace App\Orchid\Screens\Pages;

use App\Http\Middleware\ShareCommonData;
use App\Models\Settings;
use App\Orchid\Layouts\Page\ButtonColorsLayout;
use Illuminate\Http\Request;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Attach;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Quill;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;

class SiteSettingsScreen extends Screen
{
    public array $types = [
        // Шапка
        'header_logo' => 'attachment',
        'header_height' => 'int_value',
        'header_logo_max_width' => 'int_value',
        'header_logo_max_height' => 'int_value',
        'header_favicon_512' => 'attachment',
        'header_favicon_192' => 'attachment',
        'header_favicon_180' => 'attachment',
        'header_favicon_100' => 'attachment',
        'header_favicon_32' => 'attachment',

        // Контакты
        'contacts_sale_department_label' => 'string_value',
        'contacts_sale_department_text' => 'string_value',
        'contacts_work_hours_label' => 'string_value',
        'contacts_work_hours_text' => 'string_value',
        'contacts_email_label' => 'string_value',
        'contacts_email_text' => 'string_value',

        // Подвал
        'footer_copyright_text' => 'string_value',
        'footer_policy_link_text' => 'string_value',
        'footer_info_text' => 'text_value',
        'footer_bg_color' => 'string_value',

        // Попап согласия на обработку cookie
        'popup_cookie_agreement_text' => 'text_value',
        'popup_cookie_border_color' => 'string_value',
        'popup_cookie_button_label' => 'string_value',
        'popup_cookie_button_background_color' => 'string_value',
        'popup_cookie_button_label_color' => 'string_value',
        'popup_cookie_button_border_color' => 'string_value',
        'popup_cookie_button_icon_fill_color' => 'string_value',
        'popup_cookie_button_icon_border_color' => 'string_value',
        'popup_cookie_button_background_hover_color' => 'string_value',
        'popup_cookie_button_label_hover_color' => 'string_value',
        'popup_cookie_button_border_hover_color' => 'string_value',
        'popup_cookie_button_icon_fill_hover_color' => 'string_value',
        'popup_cookie_button_icon_border_hover_color' => 'string_value',

        // Настройки форм отправки заявок
        'form_agreement_text' => 'text_value',
        'form_name_placeholder' => 'string_value',
        'form_phone_placeholder' => 'string_value',
        'form_success_title' => 'string_value',
        'form_success_text' => 'string_value',

        // Настройки страницы «404»
        'error_404_text' => 'text_value',
        'error_404_link_text' => 'string_value',

        // Цвета
        'colors_common_site_accent' => 'string_value',
        'colors_slider_pagination_active' => 'string_value',
        'colors_slider_pagination_light_bg' => 'string_value',
        'colors_slider_pagination_dark_bg' => 'string_value',
        'colors_slider_nav_button_border' => 'string_value',
        'colors_slider_nav_button_bg' => 'string_value',
        'colors_slider_nav_button_icon' => 'string_value',
        'colors_button_label_color' => 'string_value',
        'colors_button_border_color' => 'string_value',
        'colors_button_icon_fill_color' => 'string_value',
        'colors_button_icon_border_color' => 'string_value',
        'colors_button_background_hover_color' => 'string_value',
        'colors_button_label_hover_color' => 'string_value',
        'colors_button_border_hover_color' => 'string_value',
        'colors_button_icon_fill_hover_color' => 'string_value',
        'colors_button_icon_border_hover_color' => 'string_value',
        'colors_modal_submit_label_color' => 'string_value',
        'colors_modal_submit_border_color' => 'string_value',
        'colors_modal_submit_icon_fill_color' => 'string_value',
        'colors_modal_submit_icon_border_color' => 'string_value',
        'colors_modal_submit_background_hover_color' => 'string_value',
        'colors_modal_submit_label_hover_color' => 'string_value',
        'colors_modal_submit_border_hover_color' => 'string_value',
        'colors_modal_submit_icon_fill_hover_color' => 'string_value',
        'colors_modal_submit_icon_border_hover_color' => 'string_value',
        'colors_scroll_thumb_bg' => 'string_value',
        'colors_input_bg' => 'string_value',
        'colors_link_active' => 'string_value',
        'colors_404_error' => 'string_value',
        'colors_404_button_bg' => 'string_value',

        // Настройка внешних сервисов
        'leadgets' => 'string_value',
        'yandex_counter' => 'string_value',
        'yandex_default_goal' => 'string_value',
        'yandex_map_api_key' => 'string_value',
    ];

    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        $settings = Settings::all();
        $data = [];

        foreach ($this->types as $name => $type) {
            if ($type === 'attachment') {
                $data[$name] = $settings->where('name', $name)->first()?->attachments()->first()?->id;
            } else {
                $data[$name] = $settings->where('name', $name)->first()?->$type;
            }
        }

        return $data;
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return 'Настройки';
    }

    public function permission(): ?iterable
    {
        return ['platform.access.admin', 'site.settings'];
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
                ->canSee(auth()->user()->hasAnyAccess(['platform.access.admin', 'site.settings']))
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
            Layout::accordion([
                'Шапка' => [
                    Layout::split([
                        Layout::rows([
                            Attach::make('header_logo')
                                ->title('Логотип'),
                        ]),
                        Layout::rows([
                            Input::make('header_height')
                                ->help('Высота в px. Минимум 70, максимум 200')
                                ->min(70)
                                ->max(200)
                                ->placeholder(70)
                                ->title('Высота шапки')
                                ->type('number'),
                            Group::make([
                                Input::make('header_logo_max_width')
                                    ->help('Ширина в px. Минимум 20, максимум 200')
                                    ->min(20)
                                    ->max(200)
                                    ->placeholder(20)
                                    ->title('Ширина логотипа')
                                    ->type('number'),
                                Input::make('header_logo_max_height')
                                    ->help('Высота в px. Минимум 20, максимум 200')
                                    ->min(20)
                                    ->max(200)
                                    ->placeholder(20)
                                    ->title('Высота логотипа')
                                    ->type('number'),
                                ])
                        ])
                    ])->ratio('20/80'),
                    Layout::rows([
                        Group::make([
                            Attach::make('favicon_512')
                                ->accept('.png')
                                ->title('512x512 (png)'),
                            Attach::make('favicon_192')
                                ->accept('.png')
                                ->title('192x192 (png)'),
                            Attach::make('favicon_180')
                                ->accept('.png')
                                ->title('180x180 (png)'),
                            Attach::make('favicon_100')
                                ->accept('.svg')
                                ->title('100x100 (svg)'),
                            Attach::make('favicon_32')
                                ->accept('.ico')
                                ->title('32x32 (ico)')
                        ])
                    ])->title('Фавиконки')
                ],
                'Контакты' => Layout::columns([
                    Layout::rows([
                        Input::make('contacts_sale_department_label')
                            ->placeholder('Офис продаж')
                            ->title('Заголовок'),
                        Input::make('contacts_sale_department_text')
                            ->placeholder('Москва, Красная площадь, 1')
                            ->title('Значение')
                    ])->title('Офис продаж'),
                    Layout::rows([
                        Input::make('contacts_work_hours_label')
                            ->placeholder('График работы')
                            ->title('Заголовок'),
                        Quill::make('contacts_work_hours_text')
                            ->height('100px')
                            ->placeholder("Будни: с 10:00 до 20:00\nВыходные: с 11:00 до 17:00")
                            ->title('Значение')
                            ->toolbar(['text'])
                    ])->title('Режим работы'),
                    Layout::rows([
                        Input::make('contacts_email_label')
                            ->placeholder('Email')
                            ->title('Заголовок'),
                        Input::make('contacts_email_text')
                            ->placeholder('login@mail.ru')
                            ->title('Значение')
                    ])->title('Email'),
                ]),
                'Подвал' => Layout::rows([
                    Input::make('footer_copyright_text')
                        ->placeholder('ООО "Ваша компания" @ Все права защищены')
                        ->title('Текст копирайта'),
                    Input::make('footer_policy_link_text')
                        ->placeholder('политику конфиденциальности и даю согласие на обработку персональных данных')
                        ->title('Текст ссылки на страницу политики конфиденциальности'),
                    Quill::make('footer_info_text')
                        ->height('100px')
                        ->title('Информационный текст')
                        ->toolbar(['text', 'color', 'list', 'format']),
                    Input::make('footer_bg_color')
                        ->title('Цвет фона')
                        ->type('color'),
                ]),
                'Попап согласия на обработку cookie' => [
                    Layout::rows([
                        Quill::make('popup_cookie_agreement_text')
                            ->title('Текст об использовании Cookie на сайте')
                            ->toolbar(['text', 'color', 'list', 'format']),
                        Input::make('popup_cookie_border_color')
                            ->title('Цвет рамки попапа')
                            ->type('color'),
                        Input::make('popup_cookie_button_label')
                            ->title('Текст кнопки согласия'),
                    ]),
                    (new ButtonColorsLayout())->title('Цвета кнопки')
                        ->prefix('')
                ],
                'Настройки форм отправки заявок' => [
                    Layout::rows([
                        Quill::make('form_agreement_text')
                            ->title('Текст согласия на обработку персональных данных')
                            ->toolbar(['text', 'color', 'list', 'format']),
                        Input::make('form_name_placeholder')
                            ->title('Плейсхолдер поля ввода имени'),
                        Input::make('form_phone_placeholder')
                            ->title('Плейсхолдер поля ввода телефона'),
                    ]),
                    Layout::rows([
                        Input::make('form_success_title')
                            ->title('Заголовок'),
                        Quill::make('form_success_text')
                            ->title('Текст')
                            ->toolbar(['text', 'color', 'list', 'format']),
                    ])->title('Успешная отправка')
                ],
                'Настройки страницы «404»' => Layout::rows([
                    Quill::make('error_404_text')
                        ->height('120px')
                        ->placeholder("Страница, которую вы ищете, не существует, либо устарела.\nВы можете перейти на главную страницу")
                        ->title('Текстовое описание')
                        ->toolbar(['text', 'color', 'list', 'format']),
                    Input::make('error_404_link_text')
                        ->placeholder('Вернуться на главную')
                        ->title('Текст кнопки редиректа на главную страницу')
                ]),
                'Цвета' => [
                    Layout::rows([
                        Input::make('colors_common_site_accent')
                            ->title('Акцент всего сайта')
                            ->type('color'),
                        Input::make('colors_slider_pagination_active')
                            ->title('Активный элемент пагинации слайдера')
                            ->type('color'),
                        Input::make('colors_slider_pagination_light_bg')
                            ->title('Неактивный элемент пагинации на светлом фоне')
                            ->type('color'),
                        Input::make('colors_slider_pagination_dark_bg')
                            ->title('Неактивный элемент пагинации на темном фоне')
                            ->type('color'),
                        Input::make('colors_slider_nav_button_border')
                            ->title('Рамка кнопки навигации')
                            ->type('color'),
                        Input::make('colors_slider_nav_button_bg')
                            ->title('Фон кнопки навигации')
                            ->type('color'),
                        Input::make('colors_slider_nav_button_icon')
                            ->title('Иконка кнопки навигации')
                            ->type('color'),
                    ]),
                    (new ButtonColorsLayout())
                        ->title('Кнопка')
                        ->prefix('colors_button'),
                    (new ButtonColorsLayout())
                        ->title('Кнопка отправки в модальном окне')
                        ->prefix('colors_modal_submit'),
                    Layout::rows([
                        Input::make('colors_scroll_thumb_bg')
                            ->title('Скролл')
                            ->type('color'),
                        Input::make('colors_input_bg')
                            ->title('Фон поля ввода')
                            ->type('color'),
                        Input::make('colors_link_active')
                            ->title('Активная ссылка')
                            ->type('color'),
                    ]),
                    Layout::rows([
                        Input::make('colors_404_error')
                            ->title('Номер ошибки')
                            ->type('color'),
                        Input::make('colors_404_button_bg')
                            ->title('Фон кнопки')
                            ->type('color'),
                    ])->title('404 страница')
                ],
                'Настройка внешних сервисов' => Layout::rows([
                    Group::make([
                        Input::make('leadgets')
                            ->title('Обработчик заявок Leadgets (код проекта)'),
                        Input::make('yandex_counter')
                            ->title('Номер счётчика в Яндекс метрике'),
                        Input::make('yandex_default_goal')
                            ->title('Общая цель Яндекс метрики'),
                        Input::make('yandex_map_api_key')
                            ->title('API ключ яндекс карт'),
                    ])
                ])
            ]),
        ];
    }

    public function save(Request $request): void
    {
        foreach ($this->types as $name => $type) {
            $settings = Settings::firstOrCreate(['name' => $name]);

            if ($this->getSettingsType($name) === 'attachment') {
                $settings->attachments()->sync($request->input($name, []));
            } else {
                $settings->fill([
                    'name' => $name,
                    $this->getSettingsType($name) => $request->get($name),
                ])->save();
            }
        }

        ShareCommonData::clearCache();
    }

    private function getSettingsType($name): ?string
    {
        return $this->types[$name] ?? null;
    }
}
