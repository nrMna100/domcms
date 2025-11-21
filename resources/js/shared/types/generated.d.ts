declare namespace App.Data {
export type AgreementData = {
};
export type ColorsData = {
common_site_accent: string | null;
slider_pagination_active: string | null;
slider_pagination_light_bg: string | null;
slider_pagination_dark_bg: string | null;
slider_nav_button_border: string | null;
slider_nav_button_bg: string | null;
slider_nav_button_icon: string | null;
button_label_color: string | null;
button_border_color: string | null;
button_icon_fill_color: string | null;
button_icon_border_color: string | null;
button_background_hover_color: string | null;
button_label_hover_color: string | null;
button_border_hover_color: string | null;
button_icon_fill_hover_color: string | null;
button_icon_border_hover_color: string | null;
modal_submit_label_color: string | null;
modal_submit_border_color: string | null;
modal_submit_icon_fill_color: string | null;
modal_submit_icon_border_color: string | null;
modal_submit_background_hover_color: string | null;
modal_submit_label_hover_color: string | null;
modal_submit_border_hover_color: string | null;
modal_submit_icon_fill_hover_color: string | null;
modal_submit_icon_border_hover_color: string | null;
scroll_thumb_bg: string | null;
input_bg: string | null;
link_active: string | null;
page_404_error: string | null;
page_404_button_bg: string | null;
};
export type FooterData = {
footer_copyright_text: string | null;
footer_policy_link_text: string | null;
footer_info_text: string | null;
footer_bg_color: string | null;
};
export type HeadData = {
siteName: string | null;
favicons: Array<any>;
};
export type HeaderData = {
logo: string | null;
menu: Array<any> | null;
contacts: App.Data.Header.HeaderContactsData | null;
settings: App.Data.Header.HeaderSettingsData | null;
};
export type PolicyData = {
};
export type SeoData = {
title: string | null;
description: string | null;
keywords: string | null;
ogTitle: string | null;
ogDescription: string | null;
ogImage: string | null;
};
}
declare namespace App.Data.Header {
export type HeaderContactsData = {
phone: string | null;
label: string | null;
icon: string | null;
icon_bg: string | null;
whatsapp_url: string | null;
whatsapp_icon: string | null;
whatsapp_icon_bg: string | null;
telegram_url: string | null;
telegram_icon: string | null;
telegram_icon_bg: string | null;
};
export type HeaderSettingsData = {
header_height: number | null;
header_logo_max_width: number | null;
header_logo_max_height: number | null;
};
}
declare namespace App.Data.Main {
export type SlideData = {
original: string | null;
webp: string | null;
resizes: Array<any> | null;
};
export type SliderData = {
order: number;
slides: Array<App.Data.Main.SlideData> | null;
fields: Array<any>;
};
}
