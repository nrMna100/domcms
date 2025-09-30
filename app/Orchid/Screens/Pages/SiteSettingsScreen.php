<?php

namespace App\Orchid\Screens\Pages;

use App\Http\Middleware\ShareCommonData;
use App\Models\Settings;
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
    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        $settings = Settings::all();

        return [
            'header_height' => $settings->where('name', 'header_height')->first()?->int_value,
            'header_logo' => $settings->where('name', 'header_logo')->first()?->attachments()->first()?->id,
            'header_logo_max_width' => $settings->where('name', 'header_logo_max_width')->first()?->int_value,
            'header_logo_max_height' => $settings->where('name', 'header_logo_max_height')->first()?->int_value,
            'favicon_512' => $settings->where('name', 'favicon_512')->first()?->attachments()->first()?->id,
            'favicon_192' => $settings->where('name', 'favicon_192')->first()?->attachments()->first()?->id,
            'favicon_180' => $settings->where('name', 'favicon_180')->first()?->attachments()->first()?->id,
            'favicon_32' => $settings->where('name', 'favicon_32')->first()?->attachments()->first()?->id,
            'sale_department_label' => $settings->where('name', 'sale_department_label')->first()?->string_value,
            'sale_department_address' => $settings->where('name', 'sale_department_address')->first()?->string_value,
            'work_hours_label' => $settings->where('name', 'work_hours_label')->first()?->string_value,
            'work_hours_text' => $settings->where('name', 'work_hours_text')->first()?->string_value,
            'phone_label' => $settings->where('name', 'phone_label')->first()?->string_value,
            'phone' => $settings->where('name', 'phone')->first()?->string_value,
            'phone_second_label' => $settings->where('name', 'phone_second_label')->first()?->string_value,
            'phone_second' => $settings->where('name', 'phone_second')->first()?->string_value,
            'phone_icon' => $settings->where('name', 'phone_icon')->first()?->attachments()->first()?->id,
            'phone_icon_color' => $settings->where('name', 'phone_icon_color')->first()?->string_value,
            'email_label' => $settings->where('name', 'email_label')->first()?->string_value,
            'email' => $settings->where('name', 'email')->first()?->string_value,
            'email_icon' => $settings->where('name', 'email_icon')->first()?->attachments()->first()?->id,
            'email_icon_color' => $settings->where('name', 'email_icon_color')->first()?->string_value,
            'whatsapp_icon' => $settings->where('name', 'whatsapp_icon')->first()?->attachments()->first()?->id,
            'whatsapp_link' => $settings->where('name', 'whatsapp_link')->first()?->string_value,
            'whatsapp_icon_color' => $settings->where('name', 'whatsapp_icon_color')->first()?->string_value,
            'telegram_icon' => $settings->where('name', 'telegram_icon')->first()?->attachments()->first()?->id,
            'telegram_link' => $settings->where('name', 'telegram_link')->first()?->string_value,
            'telegram_icon_color' => $settings->where('name', 'telegram_icon_color')->first()?->string_value,
            'cookie_text' => $settings->where('name', 'cookie_text')->first()?->text_value,
            'cookie_button_label' => $settings->where('name', 'cookie_button_label')->first()?->string_value,
            'cookie_border_color' => $settings->where('name', 'cookie_border_color')->first()?->string_value,
            'cookie_button_label_color' => $settings->where('name', 'cookie_button_label_color')->first()?->string_value,
            'cookie_button_bg_color' => $settings->where('name', 'cookie_button_bg_color')->first()?->string_value,
            'cookie_button_border_color' => $settings->where('name', 'cookie_button_border_color')->first()?->string_value,
            'cookie_button_icon_fill' => $settings->where('name', 'cookie_button_icon_fill')->first()?->string_value,
            'cookie_button_icon_stroke' => $settings->where('name', 'cookie_button_icon_stroke')->first()?->string_value,
            'cookie_button_hover_label_color' => $settings->where('name', 'cookie_button_hover_label_color')->first()?->string_value,
            'cookie_button_hover_bg_color' => $settings->where('name', 'cookie_button_hover_bg_color')->first()?->string_value,
            'cookie_button_hover_border_color' => $settings->where('name', 'cookie_button_hover_border_color')->first()?->string_value,
            'cookie_button_hover_icon_fill' => $settings->where('name', 'cookie_button_hover_icon_fill')->first()?->string_value,
            'cookie_button_hover_icon_stroke' => $settings->where('name', 'cookie_button_hover_icon_stroke')->first()?->string_value,
            'footer_description' => $settings->where('name', 'footer_description')->first()?->text_value,
            'footer_bg_color' => $settings->where('name', 'footer_bg_color')->first()?->string_value,
            'copyright_text' => $settings->where('name', 'copyright_text')->first()?->string_value,
            'policy_link_text' => $settings->where('name', 'policy_link_text')->first()?->string_value,
            'agreement_text' => $settings->where('name', 'agreement_text')->first()?->string_value,
            'agreement_link_text' => $settings->where('name', 'agreement_link_text')->first()?->string_value,
            'leadgets' => $settings->where('name', 'leadgets')->first()?->string_value,
            'yandex_counter' => $settings->where('name', 'yandex_counter')->first()?->string_value,
            'yandex_default_goal' => $settings->where('name', 'yandex_default_goal')->first()?->string_value,
            'yandex_map_api_key' => $settings->where('name', 'yandex_map_api_key')->first()?->string_value,
            'input_name_placeholder' => $settings->where('name', 'input_name_placeholder')->first()?->string_value,
            'input_phone_placeholder' => $settings->where('name', 'input_phone_placeholder')->first()?->string_value,
            'input_email_placeholder' => $settings->where('name', 'input_email_placeholder')->first()?->string_value,
            'form_success_title' => $settings->where('name', 'form_success_title')->first()?->string_value,
            'form_success_text' => $settings->where('name', 'form_success_text')->first()?->string_value,
            'error_404_text' => $settings->where('name', 'error_404_text')->first()?->text_value,
            'error_404_link_text' => $settings->where('name', 'error_404_link_text')->first()?->string_value,
        ];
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
            Layout::block([
                Layout::rows([
                    Input::make('header_height')
                        ->help('Высота в px. Минимум 70, максимум 200')
                        ->min(70)
                        ->max(200)
                        ->placeholder(70)
                        ->title('Высота')
                        ->type('number'),
                    Group::make([
                        Attach::make('header_logo')
                            ->title('Логотип'),
                        Input::make('header_logo_max_width')
                            ->help('Ширина в px. Минимум 20, максимум 200')
                            ->min(20)
                            ->max(200)
                            ->placeholder(20)
                            ->title('Максимальная ширина')
                            ->type('number'),
                        Input::make('header_logo_max_height')
                            ->help('Высота в px. Минимум 20, максимум 200')
                            ->min(20)
                            ->max(200)
                            ->placeholder(20)
                            ->title('Максимальная высота')
                            ->type('number'),
                    ])->widthColumns('180px 1fr 1fr'),
                    Group::make([
                        Attach::make('favicon_512')
                            ->title('Фавикон (512*512)'),
                        Attach::make('favicon_192')
                            ->title('Фавикон (192*192)'),
                        Attach::make('favicon_180')
                            ->title('Фавикон (180*180)'),
                        Attach::make('favicon_32')
                            ->title('Фавикон (32*32)')
                    ])
                ])
            ])->title('Шапка'),
            Layout::block([
                Layout::rows([
                    Group::make([
                        Input::make('sale_department_label')
                            ->placeholder('Офис продаж')
                            ->title('Лейбл'),
                        Input::make('sale_department_address')
                            ->placeholder('Москва, Красная площадь, 1')
                            ->title('Адрес офиса продаж')
                    ]),
                    Group::make([
                        Input::make('work_hours_label')
                            ->placeholder('График работы')
                            ->title('Лейбл'),
                        Quill::make('work_hours_text')
                            ->height('100px')
                            ->placeholder('Будни: с 10:00 до 20:00\nВыходные: с 11:00 до 17:00')
                            ->title('График работы')
                            ->toolbar(['text'])
                    ])
                ])
            ])->title('Общие данные'),
            Layout::block([
                Layout::rows([
                    Group::make([
                        Input::make('phone_label')
                            ->placeholder('Телефон')
                            ->title('Лейбл'),
                        Input::make('phone')
                            ->placeholder('+7 (000) 000-00-00')
                            ->title('Телефон (основной)'),
                    ]),
                    Group::make([
                        Input::make('phone_second_label')
                            ->placeholder('Телефон')
                            ->title('Лейбл'),
                        Input::make('phone_second')
                            ->placeholder('+7 (000) 000-00-00')
                            ->title('Телефон (дополнительный)'),
                    ]),
                    Group::make([
                        Attach::make('phone_icon')
                            ->title('Иконка'),
                        Input::make('phone_icon_color')
                            ->type('color')
                            ->title('Цвет иконки'),
                    ]),
                    Group::make([
                        Input::make('email_label')
                            ->placeholder('E-mail')
                            ->title('Лейбл'),
                        Input::make('email')
                            ->placeholder('login@mail.ru')
                            ->title('E-mail')
                            ->type('email'),
                    ]),
                    Group::make([
                        Attach::make('email_icon')
                            ->title('Иконка'),
                        Input::make('email_icon_color')
                            ->type('color')
                            ->title('Цвет иконки'),
                    ]),
                ])
            ])->title('Контакты'),
            Layout::block([
                Layout::rows([
                    Group::make([
                        Attach::make('whatsapp_icon')
                            ->title('WhatsApp иконка'),
                        Input::make('whatsapp_link')
                            ->title('WhatsApp ссылка')
                            ->type('url'),
                        Input::make('whatsapp_icon_color')
                            ->title('Цвет иконки')
                            ->type('color'),
                    ])->widthColumns('180px 1fr 1fr'),
                    Group::make([
                        Attach::make('telegram_icon')
                            ->title('Telegram иконка'),
                        Input::make('telegram_link')
                            ->title('Telegram ссылка')
                            ->type('url'),
                        Input::make('telegram_icon_color')
                            ->title('Цвет иконки')
                            ->type('color'),
                    ])->widthColumns('180px 1fr 1fr')
                ])
            ])->title('Социальные сети'),
            Layout::block([
                Layout::rows([
                    Quill::make('cookie_text')
                        ->title('Текст об использовании Cookie на сайте')
                        ->toolbar(['text', 'color', 'list', 'format']),
                    Group::make([
                        Input::make('cookie_button_label')
                            ->title('Лейбл кнопки "Принять"'),
                        Input::make('cookie_border_color')
                            ->title('Цвет рамки блока')
                            ->type('color'),
                    ]),
                    Group::make([
                        Input::make('cookie_button_label_color')
                            ->title('Цвет текст кнопки (Default)')
                            ->type('color'),
                        Input::make('cookie_button_bg_color')
                            ->title('Цвет фона кнопки')
                            ->type('color')
                    ]),
                    Group::make([
                        Input::make('cookie_button_border_color')
                            ->title('Цвет рамки')
                            ->type('color'),
                        Input::make('cookie_button_icon_fill')
                            ->title('Цвет фона иконки')
                            ->type('color'),
                        Input::make('cookie_button_icon_stroke')
                            ->title('Цвет рамки иконки')
                            ->type('color')
                    ]),
                    Group::make([
                        Input::make('cookie_button_hover_label_color')
                            ->title('Цвет текст кнопки (Hover)')
                            ->type('color'),
                        Input::make('cookie_button_hover_bg_color')
                            ->title('Цвет фона кнопки')
                            ->type('color')
                    ]),
                    Group::make([
                        Input::make('cookie_button_hover_border_color')
                            ->title('Цвет рамки')
                            ->type('color'),
                        Input::make('cookie_button_hover_icon_fill')
                            ->title('Цвет фона иконки')
                            ->type('color'),
                        Input::make('cookie_button_hover_icon_stroke')
                            ->title('Цвет рамки иконки')
                            ->type('color')
                    ]),
                ])
            ])->title('Cookie'),
            Layout::block([
                Layout::rows([
                    Quill::make('footer_description')
                        ->height('100px')
                        ->title('Описание')
                        ->toolbar(['text', 'color', 'list', 'format']),
                    Input::make('footer_bg_color')
                        ->title('Цвет фона')
                        ->type('color'),
                    Input::make('copyright_text')
                        ->placeholder('ООО "Ваша компания" @ Все права защищены')
                        ->title('Текст копирайта'),
                    Input::make('policy_link_text')
                        ->placeholder('Я принимаю')
                        ->title('Политика конфиденциальности'),
                    Input::make('agreement_text')
                        ->placeholder('Я принимаю')
                        ->title('Текст согласия на обработку персональных данных'),
                    Input::make('agreement_link_text')
                        ->placeholder('политику конфиденциальности и даю согласие на обработку персональных данных')
                        ->title('Текст ссылки'),
                ])
            ])->title('Подвал'),
            Layout::block([
                Layout::rows([
                    Input::make('leadgets')
                        ->title('ID проекта в LeadGets'),
                    Group::make([
                        Input::make('yandex_counter')
                            ->title('Номер счётчика в Яндекс.Метрике'),
                        Input::make('yandex_default_goal')
                            ->title('ID стандартной цели'),
                    ]),
                    Input::make('yandex_map_api_key')
                        ->title('API ключ для Яндекс.Карты'),
                ])
            ])->title('Интеграции'),
            Layout::block([
                Layout::rows([
                    Group::make([
                        Input::make('input_name_placeholder')
                            ->placeholder('Ваше имя')
                            ->title('Плейсхолдер поля с именем'),
                        Input::make('input_phone_placeholder')
                            ->placeholder('Ваш телефон')
                            ->title('Плейсхолдер поля с телефоном'),
                        Input::make('input_email_placeholder')
                            ->placeholder('Ваш E-mail')
                            ->title('Плейсхолдер поля с E-mail')
                    ]),
                    Group::make([
                        Input::make('form_success_title')
                            ->placeholder('Спасибо за заявку')
                            ->title('Успешная отправка (заголовок)'),
                        Input::make('form_success_text')
                            ->placeholder('Наш менеджер свяжется с вами в ближайшее время')
                            ->title('Успешная отправка (текст)'),
                    ])
                ])
            ])->title('Настройки форм'),
            Layout::block([
                Layout::rows([
                    Quill::make('error_404_text')
                        ->height('120px')
                        ->placeholder('Страница, которую вы ищете, не существует либо устарела.\nВы можете перейти на главную страницу')
                        ->title('Текст')
                        ->toolbar(['text', 'color', 'list', 'format']),
                    Input::make('error_404_link_text')
                        ->placeholder('Вернуться на главную')
                        ->title('Текст ссылки')
                ])
            ])->title('404')
        ];
    }

    public function save(Request $request): void
    {
        $settingsData = $request->all();
        unset($settingsData['_token'], $settingsData['_method']);

        foreach ($settingsData as $name => $value) {
            $setting = Settings::firstOrNew(['name' => $name]);

            if ($this->getSettingsType($name) === 'attachment') {
                $setting->attachments()->sync($request->input($name, []));
            } else {
                $setting->fill([
                    'name' => $name,
                    $this->getSettingsType($name) => $value
                ])->save();
            }
        }

        ShareCommonData::clearCache();
    }

    private function getSettingsType($name): ?string
    {
        $types = [
            'header_height' => 'int_value',
            'header_logo' => 'attachment',
            'header_logo_max_width' => 'int_value',
            'header_logo_max_height' => 'int_value',
            'favicon_512' => 'attachment',
            'favicon_192' => 'attachment',
            'favicon_180' => 'attachment',
            'favicon_32' => 'attachment',
            'sale_department_label' => 'string_value',
            'sale_department_address' => 'string_value',
            'work_hours_label' => 'string_value',
            'work_hours_text' => 'string_value',
            'phone_label' => 'string_value',
            'phone' => 'string_value',
            'phone_second_label' => 'string_value',
            'phone_second' => 'string_value',
            'phone_icon' => 'attachment',
            'phone_icon_color' => 'string_value',
            'email_label' => 'string_value',
            'email' => 'string_value',
            'email_icon' => 'attachment',
            'email_icon_color' => 'string_value',
            'whatsapp_icon' => 'attachment',
            'whatsapp_link' => 'string_value',
            'whatsapp_icon_color' => 'string_value',
            'telegram_icon' => 'attachment',
            'telegram_link' => 'string_value',
            'telegram_icon_color' => 'string_value',
            'cookie_text' => 'text_value',
            'cookie_button_label' => 'string_value',
            'cookie_border_color' => 'string_value',
            'cookie_button_label_color' => 'string_value',
            'cookie_button_bg_color' => 'string_value',
            'cookie_button_border_color' => 'string_value',
            'cookie_button_icon_fill' => 'string_value',
            'cookie_button_icon_stroke' => 'string_value',
            'cookie_button_hover_label_color' => 'string_value',
            'cookie_button_hover_bg_color' => 'string_value',
            'cookie_button_hover_border_color' => 'string_value',
            'cookie_button_hover_icon_fill' => 'string_value',
            'cookie_button_hover_icon_stroke' => 'string_value',
            'footer_description' => 'text_value',
            'footer_bg_color' => 'string_value',
            'copyright_text' => 'string_value',
            'policy_link_text' => 'string_value',
            'agreement_text' => 'string_value',
            'agreement_link_text' => 'string_value',
            'leadgets' => 'string_value',
            'yandex_counter' => 'string_value',
            'yandex_default_goal' => 'string_value',
            'yandex_map_api_key' => 'string_value',
            'input_name_placeholder' => 'string_value',
            'input_phone_placeholder' => 'string_value',
            'input_email_placeholder' => 'string_value',
            'form_success_title' => 'string_value',
            'form_success_text' => 'string_value',
            'error_404_text' => 'text_value',
            'error_404_link_text' => 'string_value',
        ];

        return $types[$name] ?? null;
    }
}
