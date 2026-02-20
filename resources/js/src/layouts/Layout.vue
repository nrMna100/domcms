<script lang="ts" setup>
import AppHeader from '@/components/AppHeader.vue';
import AppFooter from '@/components/AppFooter.vue';
import AppSocialsWidget from '@/components/AppSocialsWidget.vue';
import AppCookieAgreementBanner from '@/components/AppCookieAgreementBanner.vue';
import { Head } from '@inertiajs/vue3';
import { onMounted } from 'vue';
import { initializeLeadgets } from '@/utils/helpers';
import { initializeYandexMetrica } from '@/utils/helpers';
import { setSnippets } from '@/utils/helpers';

import HeadData = App.Data.HeadData;
import SeoData = App.Data.SeoData;
import HeaderData = App.Data.HeaderData;
import FooterData = App.Data.FooterData;
import ColorsData = App.Data.ColorsData;
import SettingsData = App.Data.SettingsData;

const props = defineProps<{
    headData?: HeadData;
    seoData?: SeoData;
    headerData?: HeaderData;
    footerData?: FooterData;
    colorsData?: ColorsData;
    settingsData?: SettingsData;
    pageData?: Object;
    mainClass?: string;
    footerTheme?: string;
    isAnyMenuOpen?: boolean;
}>();

const canonical = window.location.origin;
const origin = canonical + window.location.pathname;

const setCssVariables = () => {
    const vars = {
        '--common-site-accent': props?.colorsData?.common_site_accent,
        '--active-link-color': props?.colorsData?.link_active,
        '--scroll-color': props?.colorsData?.scroll_thumb_bg,
        '--input-accent-color': props?.colorsData?.input_bg,
        '--slider-nav-button-border-color': props?.colorsData?.slider_nav_button_border,
        '--slider-nav-button-background-color': props?.colorsData?.slider_nav_button_bg,
        '--slider-nav-button-icon-color': props?.colorsData?.slider_nav_button_icon,
        '--slider-pagination-active-bullet-color': props?.colorsData?.slider_pagination_active,
        '--slider-pagination-inactive-bullets-on-light-background-color':
            props?.colorsData?.slider_pagination_light_bg,
        '--slider-pagination-inactive-bullets-on-dark-background-color':
            props?.colorsData?.slider_pagination_dark_bg,

        '--common-button-label-color': props?.colorsData?.button_label_color,
        '--common-button-background-color': props?.colorsData?.button_background_color,
        '--common-button-border-color': props?.colorsData?.button_border_color,
        '--common-button-icon-fill-color': props?.colorsData?.button_icon_fill_color,
        '--common-button-icon-border-color': props?.colorsData?.button_icon_border_color,

        '--common-button-label-hover-color': props?.colorsData?.button_label_hover_color,
        '--common-button-background-hover-color': props?.colorsData?.button_background_hover_color,
        '--common-button-border-hover-color': props?.colorsData?.button_border_hover_color,
        '--common-button-icon-fill-hover-color': props?.colorsData?.button_icon_fill_hover_color,
        '--common-button-icon-border-hover-color':
            props?.colorsData?.button_icon_border_hover_color,

        '--header-base-height': `${props?.headerData?.settings?.header_height}px`,
    };

    Object.entries(vars).forEach(([key, value]) => {
        if (value) {
            document.documentElement.style.setProperty(key, value);
        }
    });
};

onMounted(() => {
    initializeLeadgets(props.settingsData?.leadgets);
    initializeYandexMetrica(props.settingsData?.yandex_counter);
    setSnippets(props.settingsData?.snippets);
    setCssVariables();
});
</script>

<template>
    <Head>
        <title v-if="seoData?.title">{{ seoData?.title }}</title>

        <meta v-if="seoData?.description" :content="seoData?.description" name="description" />
        <meta v-if="seoData?.keywords" :content="seoData?.keywords" name="keywords" />
        <meta v-if="seoData?.title" :content="seoData?.title" name="title" />
        <meta v-if="seoData?.ogTitle" :content="seoData?.ogTitle" property="og:title" />
        <meta
            v-if="seoData?.ogDescription"
            :content="seoData?.ogDescription"
            property="og:description"
        />
        <meta v-if="seoData?.ogImage" :content="seoData?.ogImage" property="og:image" />
        <meta :content="origin" property="og:url" />
        <meta content="ru_RU" property="og:locale" />
        <meta content="website" property="og:type" />
        <meta :content="headData?.siteName" property="og:site_name" />

        <link :href="canonical" rel="canonical" />
        <template v-for="icon in headData?.favicons">
            <link :href="icon" rel="icon" />
        </template>
    </Head>

    <AppHeader :headData="headData" :headerData="headerData" :inert="isAnyMenuOpen" />

    <main :class="mainClass" class="main-content" :inert="isAnyMenuOpen">
        <slot></slot>
    </main>

    <AppFooter
        :theme="footerTheme"
        :footerData="footerData"
        :headData="headerData"
        :inert="isAnyMenuOpen"
    />

    <AppSocialsWidget :headerData="headerData" :inert="isAnyMenuOpen" />

    <AppCookieAgreementBanner :settingsData="settingsData" :inert="isAnyMenuOpen" />
</template>
