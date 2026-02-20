<?php

namespace App\Orchid\Screens\Pages;

use App\Http\Middleware\ShareCommonData;
use App\Models\Settings;
use App\Orchid\Fields\ColorNullable;
use App\Orchid\Layouts\Page\ButtonColorsLayout;
use Illuminate\Http\Request;
use Orchid\Screen\Action;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Components\Cells\Boolean;
use Orchid\Screen\Fields\Attach;
use Orchid\Screen\Fields\Code;
use Orchid\Screen\Fields\Group;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Quill;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Alert;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use ReflectionException;

class SiteSettingsScreen extends Screen
{
    public static array $types = [
        // Шапка
        'header_logo' => 'attachment',
        'header_height' => 'int_value',
        'header_logo_max_width' => 'int_value',
        'header_logo_max_height' => 'int_value',
        'header_full_screen' => 'bool_value',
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

        // Настройки страницы ошибки
        'error_page_link_text' => 'string_value',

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
        'colors_button_background_color' => 'string_value',
        'colors_button_background_hover_color' => 'string_value',
        'colors_button_label_hover_color' => 'string_value',
        'colors_button_border_hover_color' => 'string_value',
        'colors_button_icon_fill_hover_color' => 'string_value',
        'colors_button_icon_border_hover_color' => 'string_value',
        'colors_modal_submit_label_color' => 'string_value',
        'colors_modal_submit_border_color' => 'string_value',
        'colors_modal_submit_icon_fill_color' => 'string_value',
        'colors_modal_submit_icon_border_color' => 'string_value',
        'colors_modal_submit_background_color' => 'string_value',
        'colors_modal_submit_background_hover_color' => 'string_value',
        'colors_modal_submit_label_hover_color' => 'string_value',
        'colors_modal_submit_border_hover_color' => 'string_value',
        'colors_modal_submit_icon_fill_hover_color' => 'string_value',
        'colors_modal_submit_icon_border_hover_color' => 'string_value',
        'colors_scroll_thumb_bg' => 'string_value',
        'colors_input_bg' => 'string_value',
        'colors_link_active' => 'string_value',
        'colors_404_error' => 'string_value',

        // Настройка внешних сервисов
        'leadgets' => 'string_value',
        'yandex_counter' => 'string_value',
        'yandex_default_goal' => 'string_value',
        'yandex_map_api_key' => 'string_value',

        // Цифровой каталог
        'price_prefix' => 'string_value',
        'price_postfix' => 'string_value',

        // Детальная страница апартаментов
        'main_screen_apartment_plan_label' => 'string_value',
        'main_screen_apartment_floor_plan_label' => 'string_value',
        'main_screen_apartment_label_background_color' => 'string_value',
        'main_screen_apartment_label_background_hover_color' => 'string_value',

        'apartment_open_modal_button_label' => 'string_value',

        'apartment_open_modal_button_background_color' => 'string_value',
        'apartment_open_modal_button_label_color' => 'string_value',
        'apartment_open_modal_button_border_color' => 'string_value',
        'apartment_open_modal_button_icon_fill_color' => 'string_value',
        'apartment_open_modal_button_icon_border_color' => 'string_value',
        'apartment_open_modal_button_background_hover_color' => 'string_value',
        'apartment_open_modal_button_label_hover_color' => 'string_value',
        'apartment_open_modal_button_border_hover_color' => 'string_value',
        'apartment_open_modal_button_icon_fill_hover_color' => 'string_value',
        'apartment_open_modal_button_icon_border_hover_color' => 'string_value',

        'apartment_modal_title' => 'string_value',
        'apartment_modal_subtitle' => 'string_value',
        'apartment_modal_submit_label' => 'string_value',
        'apartment_modal_submit_yandex_goal' => 'string_value',

        'similar_apartments_title' => 'string_value',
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

        // Базовые данные
        $data['phones'] = $settings->where('name', 'contacts_phone_number');
        $data['snippets'] = $settings->where('name', 'snippet_name');

        foreach (self::$types as $name => $type) {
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
            ModalToggle::make('Добавить телефон')
                ->icon('plus-square')
                ->method('addOrEditPhone')
                ->modal('addOrEditPhoneModal')
                ->modalTitle('Добавление телефона'),
            ModalToggle::make('Добавить сниппет')
                ->icon('plus-square')
                ->method('addOrEditSnippet')
                ->modal('addOrEditSnippetModal')
                ->modalTitle('Добавление сниппета'),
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
     * @throws ReflectionException
     */
    public function layout(): iterable
    {
        return [
            Layout::modal('addOrEditPhoneModal', [
                Layout::rows([
                    Switcher::make('contacts_phone_main')
                        ->title('Основной телефон')
                        ->sendTrueOrFalse(),
                    Input::make('contacts_phone_label')
                        ->title('Загловок'),
                    Input::make('contacts_phone_number')
                        ->placeholder('+7999999999')
                        ->title('Номер'),
                    Attach::make('contacts_phone_icon')
                        ->title('Иконка'),
                    Input::make('contacts_phone_icon_bg')
                        ->title('Цвет фона иконки')
                        ->type('color'),
                    Input::make('contacts_whatsapp_url')
                        ->placeholder('https://wa.me/79999999999')
                        ->title('WhatsApp ссылка'),
                    Attach::make('contacts_whatsapp_icon')
                        ->title('Иконка WhatsApp'),
                    Input::make('contacts_whatsapp_icon_bg')
                        ->title('Цвет фона иконки WhatsApp')
                        ->type('color'),
                    Input::make('contacts_telegram_url')
                        ->placeholder('https://t.me/+79999999999')
                        ->title('Telegram ссылка'),
                    Attach::make('contacts_telegram_icon')
                        ->title('Иконка Telegram'),
                    Input::make('contacts_telegram_icon_bg')
                        ->title('Цвет фона иконки Telegram')
                        ->type('color'),
                    Input::make('contacts_max_url')
                        ->placeholder('https://t.me/+79999999999')
                        ->title('Max ссылка'),
                    Attach::make('contacts_max_icon')
                        ->title('Иконка Max'),
                    Input::make('contacts_max_icon_bg')
                        ->title('Цвет фона иконки Max')
                        ->type('color'),
                ])
            ])
                ->applyButton('Сохранить')
                ->async('asyncGetPhone')
                ->title('Редактирование телефона')
                ->withoutCloseButton(),
            Layout::modal('addOrEditSnippetModal', [
                Layout::rows([
                    Input::make('snippet_name')
                        ->help('Для добавления Яндекс.Метрики укажите код счетчика в секции "Настройка внешних сервисов"')
                        ->title('Название'),
                    Switcher::make('snippet_status')
                        ->title('Состояние')
                        ->sendTrueOrFalse(),
                    Select::make('snippet_place')
                        ->help("
                            Шапка - перед закрывающим тегом </head>
                            <br>Подвал - перед закрывающим тегом </footer>
                        ")
                        ->options([
                            'header' => 'Шапка',
                            'footer' => 'Подвал'
                        ])
                        ->title('Место вставки'),
                    Code::make('snippet_code')
                        ->title('Код')
                ])
            ])
                ->applyButton('Сохранить')
                ->async('asyncGetSnippet')
                ->title('Редактирование сниппета')
                ->withoutCloseButton(),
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
                                    ->placeholder(150)
                                    ->title('Ширина логотипа')
                                    ->type('number'),
                                Input::make('header_logo_max_height')
                                    ->help('Высота в px. Минимум 20, максимум 200')
                                    ->min(20)
                                    ->max(200)
                                    ->placeholder(40)
                                    ->title('Высота логотипа')
                                    ->type('number'),
                                ]),
                            Switcher::make('header_full_screen')
                                ->placeholder('Полноэкранная шапка')
                                ->sendTrueOrFalse(),
                        ])
                    ])->ratio('20/80'),
                    Layout::rows([
                        Group::make([
                            Attach::make('header_favicon_512')
                                ->accept('.png')
                                ->title('512x512 (png)'),
                            Attach::make('header_favicon_192')
                                ->accept('.png')
                                ->title('192x192 (png)'),
                            Attach::make('header_favicon_180')
                                ->accept('.png')
                                ->title('180x180 (png)'),
                            Attach::make('header_favicon_100')
                                ->accept('.svg')
                                ->title('100x100 (svg)'),
                            Attach::make('header_favicon_32')
                                ->accept('.ico')
                                ->title('32x32 (ico)')
                        ])
                    ])->title('Фавиконки')
                ],
                'Контакты' => [
                    Layout::columns([
                        Layout::rows([
                            Input::make('contacts_sale_department_label')
                                ->placeholder('Офис продаж')
                                ->title('Заголовок'),
                            Input::make('contacts_sale_department_text')
                                ->placeholder('Москва, Красная площадь, 1')
                                ->title('Значение')
                        ])->title('Офис продаж'),
                        Layout::rows([
                            Input::make('contacts_email_label')
                                ->placeholder('Email')
                                ->title('Заголовок'),
                            Input::make('contacts_email_text')
                                ->placeholder('login@mail.ru')
                                ->title('Значение')
                        ])->title('Email'),
                        Layout::rows([
                            Input::make('contacts_work_hours_label')
                                ->placeholder('Режим работы')
                                ->title('Заголовок'),
                            Quill::make('contacts_work_hours_text')
                                ->height('100px')
                                ->placeholder("Будни: с 10:00 до 20:00\nВыходные: с 11:00 до 17:00")
                                ->title('Значение')
                                ->toolbar(['text'])
                        ])->title('Режим работы'),
                    ]),
                    Layout::table('phones', [
                        TD::make('bool_value', 'Основной')
                            ->usingComponent(Boolean::class)
                            ->width(50),
                        TD::make('', 'Загловок')
                            ->render(function($phone) {
                                return $phone->children()->where('name', 'contacts_phone_label')->first()?->string_value;
                            })->width(150),
                        TD::make('string_value', 'Номер телефона')->width(200),
                        TD::make('', 'Социальные сети')->render(function($phone) {
                            $icons = "";

                            $whatsapp_icon = $phone->children()
                                ->where('name', 'contacts_whatsapp_icon')
                                ->first()?->attachments()
                                ->first()?->url();
                            $telegram_icon = $phone->children()
                                ->where('name', 'contacts_telegram_icon')
                                ->first()?->attachments()
                                ->first()?->url();
                            $max_icon = $phone->children()
                                ->where('name', 'contacts_max_icon')
                                ->first()?->attachments()
                                ->first()?->url();

                            if ($whatsapp_icon) {
                                $bg_color = $phone->children()
                                    ->where('name', 'contacts_whatsapp_icon_bg')
                                    ->first()?->string_value ?? '#666666';
                                $icons .= "<span style='width: 30px; height: 30px; background-color: $bg_color; border-radius: 50%; font-size: 0' class='d-inline-block me-3 p-2'><img src='$whatsapp_icon' class='img-fluid' alt='whatsapp'/></span>";
                            }
                            if ($telegram_icon) {
                                $bg_color = $phone->children()
                                    ->where('name', 'contacts_telegram_icon_bg')
                                    ->first()?->string_value ?? '#666666';
                                $icons .= "<span style='width: 30px; height: 30px; background-color: $bg_color; border-radius: 50%; font-size: 0' class='d-inline-block me-3 p-2'><img src='$telegram_icon' class='img-fluid' alt='telegram'/></span>";
                            }
                            if ($max_icon) {
                                $bg_color = $phone->children()
                                    ->where('name', 'contacts_max_icon_bg')
                                    ->first()?->string_value ?? '#666666';
                                $icons .= "<span style='width: 30px; height: 30px; background-color: $bg_color; border-radius: 50%; font-size: 0' class='d-inline-block me-3 p-2'><img src='$max_icon' class='img-fluid' alt='telegram'/></span>";
                            }

                            return $icons;
                        }),
                        TD::make()
                            ->render(function ($phone) {
                            return DropDown::make()
                                ->icon('three-dots-vertical')
                                ->list([
                                    ModalToggle::make('Редактировать')
                                        ->icon('pencil')
                                        ->method('addOrEditPhone')
                                        ->modal('addOrEditPhoneModal')
                                        ->modalTitle('Редактирование телефона')
                                        ->parameters([
                                            'id' => $phone->id,
                                        ]),
                                    Button::make('Удалить')
                                        ->icon('trash')
                                        ->method('deletePhone')
                                        ->parameters([
                                            'id' => $phone->id,
                                        ])
                                ]);
                        })
                            ->alignRight()->width(50)
                    ])->title('Телефоны')
                ],
                'Подвал' => Layout::rows([
                    Input::make('footer_copyright_text')
                        ->placeholder('ООО "Ваша компания". Все права защищены')
                        ->title('Текст копирайта'),
                    Input::make('footer_policy_link_text')
                        ->placeholder('Политика конфиденциальности')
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
                            ->placeholder('Принять')
                            ->title('Текст кнопки согласия')
                    ]),
                    (new ButtonColorsLayout())
                        ->title('Цвета кнопки')
                        ->prefix('popup_cookie_button')
                ],
                'Настройки форм отправки заявок' => [
                    Layout::rows([
                        Quill::make('form_agreement_text')
                            ->title('Текст согласия на обработку персональных данных')
                            ->toolbar(['text', 'color', 'list', 'format']),
                        Input::make('form_name_placeholder')
                            ->placeholder('Имя')
                            ->title('Плейсхолдер поля ввода имени'),
                        Input::make('form_phone_placeholder')
                            ->placeholder('Телефон')
                            ->title('Плейсхолдер поля ввода телефона'),
                    ]),
                    Layout::rows([
                        Input::make('form_success_title')
                            ->placeholder('Спасибо за заявку')
                            ->title('Заголовок'),
                        Input::make('form_success_text')
                            ->placeholder('Наш менеджер свяжется с вами в ближайшее время')
                            ->title('Подзаголовок'),
                    ])->title('Успешная отправка')
                ],
                'Настройки страницы ошибки' => Layout::rows([
                    Input::make('error_page_link_text')
                        ->placeholder('Вернуться на главную')
                        ->title('Текст кнопки редиректа на главную страницу')
                ]),
                'Цвета' => [
                    Layout::rows([
                        Input::make('colors_common_site_accent')
                            ->title('Акцент всего сайта')
                            ->type('color'),
                        Input::make('colors_scroll_thumb_bg')
                            ->title('Скролл')
                            ->type('color'),
                        Input::make('colors_input_bg')
                            ->title('Фон поля ввода')
                            ->type('color'),
                        Input::make('colors_link_active')
                            ->title('Активная ссылка')
                            ->type('color'),
                        Input::make('colors_404_error')
                            ->title('Номер ошибки 404')
                            ->type('color'),
                    ]),
                    Layout::rows([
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
                    ])->title('Слайдер'),
                    (new ButtonColorsLayout())
                        ->title('Кнопка')
                        ->prefix('colors_button'),
                    (new ButtonColorsLayout())
                        ->title('Кнопка отправки в модальном окне')
                        ->prefix('colors_modal_submit'),
                ],
                'Настройка внешних сервисов' => Layout::rows([
                    Group::make([
                        Input::make('leadgets')
                            ->placeholder('00000000000000000000000000000000')
                            ->title('Обработчик заявок Leadgets (код проекта)'),
                        Input::make('yandex_counter')
                            ->placeholder('00000000')
                            ->title('Номер счётчика в Яндекс метрике'),
                        Input::make('yandex_default_goal')
                            ->placeholder('goal')
                            ->title('Общая цель Яндекс метрики'),
                        Input::make('yandex_map_api_key')
                            ->placeholder('00000000-0000-0000-0000-00000000000')
                            ->title('API ключ яндекс карт'),
                    ])
                ]),
                'Цифровой каталог' => Layout::rows([
                    Input::make('price_prefix')
                        ->placeholder('От')
                        ->title('Префикс цены'),
                    Input::make('price_postfix')
                        ->placeholder('руб.')
                        ->title('Постфикс цены'),
                ]),
                'Сниппеты' => Layout::table('snippets', [
                    TD::make('Название')->render(function ($snippet) {
                        if ($snippet->bool_value) {
                            $name = '<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="#008000" class="bi bi-circle-fill" viewBox="0 0 16 16">
                                      <circle cx="7" cy="7" r="7"></circle>
                                    </svg>';
                        } else {
                            $name = '<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="#dc3545" class="bi bi-circle-fill" viewBox="0 0 16 16">
                                      <circle cx="7" cy="7" r="7"></circle>
                                    </svg>';
                        }
                        $place = $snippet->children()->where('name', 'snippet_place')->first()?->string_value;
                        $place = $place === 'header' ? 'Шапка' : 'Подвал';

                        $name .= "<span class='ms-2'>$snippet->string_value</span>";
                        $name .= "<span class='ms-2'>[$place]</span>";
                        return $name;
                    }),
                    TD::make()->render(function ($snippet) {
                        return DropDown::make()
                            ->icon('three-dots-vertical')
                            ->list([
                                ModalToggle::make('Редактировать')
                                    ->icon('pencil')
                                    ->method('addOrEditSnippet')
                                    ->modal('addOrEditSnippetModal')
                                    ->modalTitle('Редактирование сниппета')
                                    ->parameters([
                                        'id' => $snippet->id,
                                    ]),
                                Button::make('Удалить')
                                    ->icon('trash')
                                    ->method('deleteSnippet')
                                    ->parameters([
                                        'id' => $snippet->id,
                                    ])
                            ]);
                    })
                        ->alignRight(),
                ]),
                'Детальная страница апартаментов' => [
                    Layout::rows([
                        Group::make([
                            Input::make('main_screen_apartment_plan_label')
                                ->title('Лейбл планировки'),
                            Input::make('main_screen_apartment_floor_plan_label')
                                ->title('Лейбл плана этажа'),
                        ]),
                      Group::make([
                          ColorNullable::make('main_screen_apartment_label_background_color')
                              ->title('Фон лейбла'),
                          ColorNullable::make('main_screen_apartment_label_background_hover_color')
                              ->title('Фон лейбла при наведении'),
                      ])
                    ])->title('Главный экран'),
                    Layout::rows([
                        Input::make('apartment_open_modal_button_label')
                            ->title('Лейбл'),
                    ])->title('Кнопка вызова модального окна'),
                    (new ButtonColorsLayout())
                        ->prefix('apartment_open_modal_button'),
                    Layout::rows([
                        Input::make('apartment_modal_title')->title('Заголовок'),
                        Input::make('apartment_modal_subtitle')->title('Подзаголовок'),
                        Input::make('apartment_modal_submit_label')->title('Лейбл кнопки "Отправить"'),
                        Input::make('apartment_modal_submit_yandex_goal')->title('Код цели для Яндекс Метрики'),
                    ])->title('Модальное окно'),
                    Layout::rows([
                        Input::make('similar_apartments_title')
                            ->title('Заголовок'),
                    ])->title('Похожие квартиры')
                ]
            ]),
        ];
    }

    public function asyncGetPhone(Request $request):array{
        if ($request->has('id')) {
            $phone = Settings::find($request->get('id'));

            return [
                'contacts_phone_main' => $phone->bool_value,
                'contacts_phone_label' => $phone->children()->where('name', 'contacts_phone_label')->first()?->string_value,
                'contacts_phone_number' => $phone?->string_value,
                'contacts_phone_icon' => $phone->children()->where('name', 'contacts_phone_icon')->first()?->attachments()->first()?->id,
                'contacts_phone_icon_bg' => $phone->children()->where('name', 'contacts_phone_icon_bg')->first()?->string_value,
                'contacts_whatsapp_url' => $phone->children()->where('name', 'contacts_whatsapp_url')->first()?->string_value,
                'contacts_whatsapp_icon' => $phone->children()->where('name', 'contacts_whatsapp_icon')->first()?->attachments()->first()?->id,
                'contacts_whatsapp_icon_bg' => $phone->children()->where('name', 'contacts_whatsapp_icon_bg')->first()?->string_value,
                'contacts_telegram_url' => $phone->children()->where('name', 'contacts_telegram_url')->first()?->string_value,
                'contacts_telegram_icon' => $phone->children()->where('name', 'contacts_telegram_icon')->first()?->attachments()->first()?->id,
                'contacts_telegram_icon_bg' => $phone->children()->where('name', 'contacts_telegram_icon_bg')->first()?->string_value,
                'contacts_max_url' => $phone->children()->where('name', 'contacts_max_url')->first()?->string_value,
                'contacts_max_icon' => $phone->children()->where('name', 'contacts_max_icon')->first()?->attachments()->first()?->id,
                'contacts_max_icon_bg' => $phone->children()->where('name', 'contacts_max_icon_bg')->first()?->string_value,
            ];
        }

        return [];
    }

    public function addOrEditPhone(Request $request):void
    {
        $phone = Settings::where([
            'name' => 'contacts_phone_number',
            'string_value' => $request->get('contacts_phone_number')
        ])->firstOrNew();

        $phone->fill([
            'name' => 'contacts_phone_number',
            'string_value' => $request->get('contacts_phone_number'),
            'bool_value' => $request->get('contacts_phone_main')
        ])->save();

        foreach ([
            'contacts_phone_label',
            'contacts_phone_icon_bg',
            'contacts_whatsapp_url',
            'contacts_whatsapp_icon_bg',
            'contacts_telegram_url',
            'contacts_telegram_icon_bg',
             'contacts_max_url',
             'contacts_max_icon_bg',
        ] as $name) {
            $phone->children()->where('name', $name)->updateOrCreate([
                'settings_id' => $phone->id,
                'name' => $name
            ], [
                'string_value' => $request->get($name)
            ]);
        }
        foreach ([
            'contacts_phone_icon',
            'contacts_whatsapp_icon',
            'contacts_telegram_icon',
            'contacts_max_icon',
        ] as $name) {
            $icon = $phone->children()->where('name', $name)->updateOrCreate([
                'settings_id' => $phone->id,
                'name' => $name
            ], [
                'name' => $name
            ]);
            $icon->attachments()->sync($request->input($name, []));
        }

        Toast::success('Информация успешно сохранена');
    }

    public function deletePhone(Request $request):void
    {
        $phone = Settings::find($request->get('id'));

        $phone->children()->each(function ($s) {
            $s->attachments()->each(fn ($a) => $a->delete());
            $s->delete();
        });
        $phone->delete();
    }

    public function asyncGetSnippet(Request $request):array{
        if ($request->has('id')) {
            $snippet = Settings::find($request->get('id'));

            return [
                'snippet_name' => $snippet->string_value,
                'snippet_status' => $snippet->bool_value,
                'snippet_place' => $snippet->children()->where('name', 'snippet_place')->first()?->string_value,
                'snippet_code' => $snippet->children()->where('name', 'snippet_code')->first()?->text_value,
            ];
        }

        return [];
    }

    public function addOrEditSnippet(Request $request):void
    {
        if ($request->has('snippet_code') && str_contains($request->get('snippet_code'), 'ym(')) {
            Alert::error('Для добавления Яндекс.Метрики укажите код счетчика в секции "Настройка внешних сервисов"');
        } else {
            $snippet = Settings::where([
                'name' => 'snippet_name',
                'string_value' => $request->get('snippet_name')
            ])->firstOrNew();

            $snippet->fill([
                'name' => 'snippet_name',
                'string_value' => $request->get('snippet_name'),
                'bool_value' => $request->get('snippet_status')
            ])->save();

            foreach ([
                         'snippet_place' => 'string_value',
                         'snippet_code' => 'text_value',
                     ] as $name => $type) {
                $snippet->children()->where('name', $name)->updateOrCreate([
                    'name' => $name,
                ], [
                    $type => $request->get($name)
                ]);
            }

            Toast::success('Информация успешно сохранена');
        }
    }

    public function deleteSnippet(Request $request):void
    {
        $snippet = Settings::find($request->get('id'));

        $snippet->children()->each(function ($s) {
            $s->delete();
        });
        $snippet->delete();
    }

    public function save(Request $request): void
    {
        foreach (self::$types as $name => $type) {
            $settings = Settings::firstOrCreate(['name' => $name]);

            if ($type === 'attachment') {
                $settings->attachments()->sync($request->input($name, []));
            } else {
                $settings->fill([
                    'name' => $name,
                    $type => $request->get($name),
                ])->save();
            }
        }

        Toast::success('Информация успешно сохранена');

        ShareCommonData::clearCache();
    }

    public static function getSettings():array
    {
        return self::$types;
    }
}
