<?php

namespace App\Http\Middleware;

use App\Data\ColorsData;
use App\Data\FooterData;
use App\Data\HeadData;
use App\Data\Header\HeaderContactsData;
use App\Data\Header\HeaderSettingsData;
use App\Data\HeaderData;
use App\Data\SettingsData;
use App\Models\Field;
use App\Models\Settings;
use Closure;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class ShareCommonData
{
    // Ключи для кэширования
    private const CACHE_KEY = 'common_data';
    private const CACHE_TTL = 86400; // 24 часа
    private const FAVICON_SIZES = [
        'header_favicon_512',
        'header_favicon_192',
        'header_favicon_180',
        'header_favicon_100',
        'header_favicon_32',
    ];

    /**
     * Handle an incoming request.
     *
     * @param $request
     * @param Closure $next
     * @return Response
     */
    public function handle($request, Closure $next): Response
    {
        $data = Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            return $this->getCommonData();
        });

        Inertia::share([
            'headData' => HeadData::from($data['headData']),
            'headerData' => HeaderData::from($data['headerData']),
            'footerData' => FooterData::from($data['footerData']),
            'colorsData' => ColorsData::from($data['colorsData']),
            'settingsData' => SettingsData::from($data['settingsData']),
        ]);

        return $next($request);
    }

    private function getCommonData(): array
    {
        $settings = Settings::all();
        $fields = Field::where('page', 'main')
            ->where('int_value', 1)
            ->orderBy('order')
            ->get();

        return [
            'headData' => $this->prepareHeadData($settings),
            'headerData' => $this->prepareHeaderData($settings, $fields),
            'footerData' => $this->prepareFooterData($settings),
            'colorsData' => $this->prepareColorsData($settings),
            'settingsData' => $this->prepareSettingsData($settings)
        ];
    }

    private function prepareHeadData($settings): array
    {
        $headData = [
            'siteName' => config('app.name'),
            'favicons' => []
        ];

        foreach (self::FAVICON_SIZES as $settingName) {
            $url = $settings->where('name', $settingName)->first()?->attachments()->first()?->url();

            if ($url) {
                $size = filter_var($settingName, FILTER_SANITIZE_NUMBER_INT);
                $headData['favicons'][$size] = $url;
            }
        }

        return $headData;
    }

    private function prepareHeaderData($settings, $fields): array
    {
        return [
            'logo' => $settings->where('name', 'header_logo')->first()?->attachments()->first()?->url(),
            'menu' => $this->prepareMenu($fields),
            'contacts' => HeaderContactsData::from($this->prepareContacts($settings)),
            'settings' => HeaderSettingsData::from([
                'header_height' => $settings->where('name', 'header_height')->first()?->int_value,
                'header_logo_max_width' => $settings->where('name', 'header_logo_max_width')->first()?->int_value,
                'header_logo_max_height' => $settings->where('name', 'header_logo_max_height')->first()?->int_value,
                'header_full_screen' => $settings->where('name', 'header_full_screen')->first()?->bool_value,
            ])
        ];
    }

    private function prepareMenu($fields): array
    {
        return $fields->map(function ($field) {
            return [
                'label' => $field->fields()->where('name', 'block_menu_label')->first()?->string_value ?? $field->name,
                'url' => $field->string_value,
            ];
        })->toArray();
    }

    private function prepareContacts($settings): array
    {
        $contacts = [
            'phone' => null,
            'label' => null,
            'icon' => null,
            'icon_bg' => null,
            'whatsapp_url' => null,
            'whatsapp_icon' => null,
            'whatsapp_icon_bg' => null,
            'telegram_url' => null,
            'telegram_icon' => null,
            'telegram_icon_bg' => null,
            'max_url' => null,
            'max_icon' => null,
            'max_icon_bg' => null,
        ];

        $phone = $settings->where('name', 'contacts_phone_number')
            ->where('bool_value', true)->first();

        if ($phone) {
            $contacts = [
                'phone' => $phone->string_value,
                'label' => $phone->children()->where('name', 'contacts_phone_label')->first()?->string_value,
                'icon' => $phone->children()->where('name', 'contacts_phone_icon')->first()?->attachments()->first()?->url(),
                'icon_bg' => $phone->children()->where('name', 'contacts_phone_icon_bg')->first()?->string_value,
                'whatsapp_url' => $phone->children()->where('name', 'contacts_whatsapp_url')->first()?->string_value,
                'whatsapp_icon' => $phone->children()->where('name', 'contacts_whatsapp_icon')->first()?->attachments()->first()?->url(),
                'whatsapp_icon_bg' => $phone->children()->where('name', 'contacts_whatsapp_icon_bg')->first()?->string_value,
                'telegram_url' => $phone->children()->where('name', 'contacts_telegram_url')->first()?->string_value,
                'telegram_icon' => $phone->children()->where('name', 'contacts_telegram_icon')->first()?->attachments()->first()?->url(),
                'telegram_icon_bg' => $phone->children()->where('name', 'contacts_telegram_icon_bg')->first()?->string_value,
                'max_url' => $phone->children()->where('name', 'contacts_max_url')->first()?->string_value,
                'max_icon' => $phone->children()->where('name', 'contacts_max_icon')->first()?->attachments()->first()?->url(),
                'max_icon_bg' => $phone->children()->where('name', 'contacts_max_icon_bg')->first()?->string_value,
            ];
        }

        return $contacts;
    }

    private function prepareColorsData($settings): array
    {
        return [
            'common_site_accent' => $settings->where('name', 'colors_common_site_accent')->first()?->string_value,
            'slider_pagination_active' => $settings->where('name', 'colors_slider_pagination_active')->first()?->string_value,
            'slider_pagination_light_bg' => $settings->where('name', 'colors_slider_pagination_light_bg')->first()?->string_value,
            'slider_pagination_dark_bg' => $settings->where('name', 'colors_slider_pagination_dark_bg')->first()?->string_value,
            'slider_nav_button_border' => $settings->where('name', 'colors_slider_nav_button_border')->first()?->string_value,
            'slider_nav_button_bg' => $settings->where('name', 'colors_slider_nav_button_bg')->first()?->string_value,
            'slider_nav_button_icon' => $settings->where('name', 'colors_slider_nav_button_icon')->first()?->string_value,
            'button_background_color' => $settings->where('name', 'colors_button_background_color')->first()?->string_value,
            'button_label_color' => $settings->where('name', 'colors_button_label_color')->first()?->string_value,
            'button_border_color' => $settings->where('name', 'colors_button_border_color')->first()?->string_value,
            'button_icon_fill_color' => $settings->where('name', 'colors_button_icon_fill_color')->first()?->string_value,
            'button_icon_border_color' => $settings->where('name', 'colors_button_icon_border_color')->first()?->string_value,
            'button_background_hover_color' => $settings->where('name', 'colors_button_background_hover_color')->first()?->string_value,
            'button_label_hover_color' => $settings->where('name', 'colors_button_label_hover_color')->first()?->string_value,
            'button_border_hover_color' => $settings->where('name', 'colors_button_border_hover_color')->first()?->string_value,
            'button_icon_fill_hover_color' => $settings->where('name', 'colors_button_icon_fill_hover_color')->first()?->string_value,
            'button_icon_border_hover_color' => $settings->where('name', 'colors_button_icon_border_hover_color')->first()?->string_value,
            'modal_submit_label_color' => $settings->where('name', 'colors_modal_submit_label_color')->first()?->string_value,
            'modal_submit_background_color' => $settings->where('name', 'colors_modal_submit_background_color')->first()?->string_value,
            'modal_submit_border_color' => $settings->where('name', 'colors_modal_submit_border_color')->first()?->string_value,
            'modal_submit_icon_fill_color' => $settings->where('name', 'colors_modal_submit_icon_fill_color')->first()?->string_value,
            'modal_submit_icon_border_color' => $settings->where('name', 'colors_modal_submit_icon_border_color')->first()?->string_value,
            'modal_submit_background_hover_color' => $settings->where('name', 'colors_modal_submit_background_hover_color')->first()?->string_value,
            'modal_submit_label_hover_color' => $settings->where('name', 'colors_modal_submit_label_hover_color')->first()?->string_value,
            'modal_submit_border_hover_color' => $settings->where('name', 'colors_modal_submit_border_hover_color')->first()?->string_value,
            'modal_submit_icon_fill_hover_color' => $settings->where('name', 'colors_modal_submit_icon_fill_hover_color')->first()?->string_value,
            'modal_submit_icon_border_hover_color' => $settings->where('name', 'colors_modal_submit_icon_border_hover_color')->first()?->string_value,
            'scroll_thumb_bg' => $settings->where('name', 'colors_scroll_thumb_bg')->first()?->string_value,
            'input_bg' => $settings->where('name', 'colors_input_bg')->first()?->string_value,
            'link_active' => $settings->where('name', 'colors_link_active')->first()?->string_value,
            'page_404_error' => $settings->where('name', 'colors_404_error')->first()?->string_value,
        ];
    }

    private function prepareFooterData($settings): array
    {
        return [
            'copyright_text' => $settings->where('name', 'footer_copyright_text')->first()?->string_value,
            'policy_link_text' => $settings->where('name', 'footer_policy_link_text')->first()?->string_value,
            'info_text' => $settings->where('name', 'footer_info_text')->first()?->text_value,
            'bg_color' => $settings->where('name', 'footer_bg_color')->first()?->string_value,
        ];
    }

    private function prepareSettingsData($settings): array
    {
        $data = [
            'contacts_sale_department_label' => $settings->where('name', 'contacts_sale_department_label')->first()?->string_value,
            'contacts_sale_department_text' => $settings->where('name', 'contacts_sale_department_text')->first()?->string_value,
            'contacts_work_hours_label' => $settings->where('name', 'contacts_work_hours_label')->first()?->string_value,
            'contacts_work_hours_text' => $settings->where('name', 'contacts_work_hours_text')->first()?->string_value,
            'contacts_email_label' => $settings->where('name', 'contacts_email_label')->first()?->string_value,
            'contacts_email_text' => $settings->where('name', 'contacts_email_text')->first()?->string_value,
            'popup_cookie_agreement_text' => $settings->where('name', 'popup_cookie_agreement_text')->first()?->text_value,
            'popup_cookie_border_color' => $settings->where('name', 'popup_cookie_border_color')->first()?->string_value,
            'popup_cookie_button_label' => $settings->where('name', 'popup_cookie_button_label')->first()?->string_value,
            'popup_cookie_button_background_color' => $settings->where('name', 'popup_cookie_button_background_color')->first()?->string_value,
            'popup_cookie_button_label_color' => $settings->where('name', 'popup_cookie_button_label_color')->first()?->string_value,
            'popup_cookie_button_border_color' => $settings->where('name', 'popup_cookie_button_border_color')->first()?->string_value,
            'popup_cookie_button_icon_fill_color' => $settings->where('name', 'popup_cookie_button_icon_fill_color')->first()?->string_value,
            'popup_cookie_button_icon_border_color' => $settings->where('name', 'popup_cookie_button_icon_border_color')->first()?->string_value,
            'popup_cookie_button_background_hover_color' => $settings->where('name', 'popup_cookie_button_background_hover_color')->first()?->string_value,
            'popup_cookie_button_label_hover_color' => $settings->where('name', 'popup_cookie_button_label_hover_color')->first()?->string_value,
            'popup_cookie_button_border_hover_color' => $settings->where('name', 'popup_cookie_button_border_hover_color')->first()?->string_value,
            'popup_cookie_button_icon_fill_hover_color' => $settings->where('name', 'popup_cookie_button_icon_fill_hover_color')->first()?->string_value,
            'popup_cookie_button_icon_border_hover_color' => $settings->where('name', 'popup_cookie_button_icon_border_hover_color')->first()?->string_value,
            'form_agreement_text' => $settings->where('name', 'form_agreement_text')->first()?->text_value,
            'form_name_placeholder' => $settings->where('name', 'form_name_placeholder')->first()?->string_value,
            'form_phone_placeholder' => $settings->where('name', 'form_phone_placeholder')->first()?->string_value,
            'form_success_title' => $settings->where('name', 'form_success_title')->first()?->string_value,
            'form_success_text' => $settings->where('name', 'form_success_text')->first()?->string_value,
            'error_page_link_text' => $settings->where('name', 'error_page_link_text')->first()?->string_value,
            'leadgets' => $settings->where('name', 'leadgets')->first()?->string_value,
            'yandex_counter' => $settings->where('name', 'yandex_counter')->first()?->string_value,
            'yandex_default_goal' => $settings->where('name', 'yandex_default_goal')->first()?->string_value,
            'yandex_map_api_key' => $settings->where('name', 'yandex_map_api_key')->first()?->string_value,
            'phones' => [],
            'snippets' => [],
            'price_prefix' => $settings->where('name', 'price_prefix')->first()?->string_value,
            'price_postfix' => $settings->where('name', 'price_postfix')->first()?->string_value,
            'main_screen_apartment_plan_label' => $settings->where('name', 'main_screen_apartment_plan_label')->first()?->string_value,
            'main_screen_apartment_floor_plan_label' => $settings->where('name', 'main_screen_apartment_floor_plan_label')->first()?->string_value,
            'main_screen_apartment_label_background_color' => $settings->where('name', 'main_screen_apartment_label_background_color')->first()?->string_value,
            'main_screen_apartment_label_background_hover_color' => $settings->where('name', 'main_screen_apartment_label_background_hover_color')->first()?->string_value,
            'apartment_open_modal_button_label' => $settings->where('name', 'apartment_open_modal_button_label')->first()?->string_value,
            'apartment_open_modal_button_background_color' => $settings->where('name', 'apartment_open_modal_button_background_color')->first()?->string_value,
            'apartment_open_modal_button_label_color' => $settings->where('name', 'apartment_open_modal_button_label_color')->first()?->string_value,
            'apartment_open_modal_button_border_color' => $settings->where('name', 'apartment_open_modal_button_border_color')->first()?->string_value,
            'apartment_open_modal_button_icon_fill_color' => $settings->where('name', 'apartment_open_modal_button_icon_fill_color')->first()?->string_value,
            'apartment_open_modal_button_background_hover_color' => $settings->where('name', 'apartment_open_modal_button_background_hover_color')->first()?->string_value,
            'apartment_open_modal_button_label_hover_color' => $settings->where('name', 'apartment_open_modal_button_label_hover_color')->first()?->string_value,
            'apartment_open_modal_button_border_hover_color' => $settings->where('name', 'apartment_open_modal_button_border_hover_color')->first()?->string_value,
            'apartment_open_modal_button_icon_fill_hover_color' => $settings->where('name', 'apartment_open_modal_button_icon_fill_hover_color')->first()?->string_value,
            'apartment_open_modal_button_icon_border_hover_color' => $settings->where('name', 'apartment_open_modal_button_icon_border_hover_color')->first()?->string_value,
            'apartment_modal_title' => $settings->where('name', 'apartment_modal_title')->first()?->string_value,
            'apartment_modal_subtitle' => $settings->where('name', 'apartment_modal_subtitle')->first()?->string_value,
            'apartment_modal_submit_label' => $settings->where('name', 'apartment_modal_submit_label')->first()?->string_value,
            'apartment_modal_submit_yandex_goal' => $settings->where('name', 'apartment_modal_submit_yandex_goal')->first()?->string_value,
            'similar_apartments_title' => $settings->where('name', 'similar_apartments_title')->first()?->string_value,
        ];

        foreach ($settings->where('name', 'contacts_phone_number') as $p) {
            $data['phones'][] = [
                'phone' => $p->string_value,
                'label' => $p->children()->where('name', 'contacts_phone_label')->first()?->string_value,
                'icon' => $p->children()->where('name', 'contacts_phone_icon')->first()?->attachments()->first()?->url(),
                'icon_bg' => $p->children()->where('name', 'contacts_phone_icon_bg')->first()?->string_value,
                'whatsapp_url' => $p->children()->where('name', 'contacts_whatsapp_url')->first()?->string_value,
                'whatsapp_icon' => $p->children()->where('name', 'contacts_whatsapp_icon')->first()?->attachments()->first()?->url(),
                'whatsapp_icon_bg' => $p->children()->where('name', 'contacts_whatsapp_icon_bg')->first()?->string_value,
                'telegram_url' => $p->children()->where('name', 'contacts_telegram_url')->first()?->string_value,
                'telegram_icon' => $p->children()->where('name', 'contacts_telegram_icon')->first()?->attachments()->first()?->url(),
                'telegram_icon_bg' => $p->children()->where('name', 'contacts_telegram_icon_bg')->first()?->string_value,
            ];
        }
        foreach ($settings->where('name', 'snippet_name')->where('bool_value', true)->sortBy('order') as $s) {
            $data['snippets'][] = [
                'id' => $s->id,
                'name' => $s->string_value,
                'place' => $s->children()->where('name', 'snippet_place')->first()?->string_value,
                'code' => $s->children()->where('name', 'snippet_code')->first()?->text_value,
            ];
        }

        return $data;
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
