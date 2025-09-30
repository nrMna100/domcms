declare namespace App.Data {
export type AgreementData = {
};
export type FooterData = {
};
export type HeadData = {
siteName: string | null;
favicons: Array<any>;
};
export type HeaderData = {
logo: string | null;
menu: Array<any> | null;
contacts: Array<App.Data.Header.HeaderContactsData> | null;
settings: Array<App.Data.Header.HeaderSettingsData> | null;
};
export type MainData = {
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
value: string | null;
background_color: string | null;
icon: string | null;
};
export type HeaderSettingsData = {
header_height: string | null;
header_logo_max_width: string | null;
header_logo_max_height: string | null;
};
}
