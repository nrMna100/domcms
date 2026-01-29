<?php

namespace App\Data;

use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class SettingsData extends Data
{
    public function __construct(
        public ?string $contacts_sale_department_label,
        public ?string $contacts_sale_department_text,
        public ?string $contacts_work_hours_label,
        public ?string $contacts_work_hours_text,
        public ?string $contacts_email_label,
        public ?string $contacts_email_text,
        public ?string $popup_cookie_agreement_text,
        public ?string $popup_cookie_border_color,
        public ?string $popup_cookie_button_label,
        public ?string $popup_cookie_button_background_color,
        public ?string $popup_cookie_button_label_color,
        public ?string $popup_cookie_button_border_color,
        public ?string $popup_cookie_button_icon_fill_color,
        public ?string $popup_cookie_button_icon_border_color,
        public ?string $popup_cookie_button_background_hover_color,
        public ?string $popup_cookie_button_label_hover_color,
        public ?string $popup_cookie_button_border_hover_color,
        public ?string $popup_cookie_button_icon_fill_hover_color,
        public ?string $popup_cookie_button_icon_border_hover_color,
        public ?string $form_agreement_text,
        public ?string $form_name_placeholder,
        public ?string $form_phone_placeholder,
        public ?string $form_success_title,
        public ?string $form_success_text,
        public ?string $error_page_link_text,
        public ?string $leadgets,
        public ?string $yandex_counter,
        public ?string $yandex_default_goal,
        public ?string $yandex_map_api_key,
        public ?array $phones,
        public ?array $snippets,
        public ?string $price_prefix,
        public ?string $price_postfix,
        public ?string $main_screen_apartment_plan_label,
        public ?string $main_screen_apartment_floor_plan_label,
        public ?string $main_screen_apartment_label_background_color,
        public ?string $main_screen_apartment_label_background_hover_color,
        public ?string $apartment_open_modal_button_label,
        public ?string $apartment_open_modal_button_background_color,
        public ?string $apartment_open_modal_button_label_color,
        public ?string $apartment_open_modal_button_border_color,
        public ?string $apartment_open_modal_button_icon_fill_color,
        public ?string $apartment_open_modal_button_icon_border_color,
        public ?string $apartment_open_modal_button_background_hover_color,
        public ?string $apartment_open_modal_button_label_hover_color,
        public ?string $apartment_open_modal_button_border_hover_colorc,
        public ?string $apartment_open_modal_button_icon_fill_hover_color,
        public ?string $apartment_open_modal_button_icon_border_hover_color,
        public ?string $apartment_modal_title,
        public ?string $apartment_modal_subtitle,
        public ?string $apartment_modal_submit_label,
        public ?string $apartment_modal_submit_yandex_goal,
        public ?string $similar_apartments_title,
    ) {}
}
