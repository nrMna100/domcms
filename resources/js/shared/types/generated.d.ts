declare namespace App.Data {
export type AgreementData = {
};
export type FooterData = {
description: string | null;
background_color: string | null;
copyright_text: string | null;
policy_link_text: string | null;
agreement_text: string | null;
agreement_link_text: string | null;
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
export type ContactItemData = {
value: string | null;
background_color: string | null;
icon: string | null;
};
export type HeaderContactsData = {
phone: App.Data.Header.ContactItemData | null;
whatsapp: App.Data.Header.ContactItemData | null;
telegram: App.Data.Header.ContactItemData | null;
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
