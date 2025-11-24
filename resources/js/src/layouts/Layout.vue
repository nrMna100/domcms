<script lang="ts" setup>
import AppHeader from '@/components/AppHeader.vue';
import AppFooter from '@/components/AppFooter.vue';
import { Head } from '@inertiajs/vue3';
import { onMounted, PropType, ref, provide } from 'vue';
import AppMain from '@/components/AppMain.vue';
import Menu from '@/classes/Menu';
import { menuManager } from '@/classes/MenuManager';
import AppSidebar from '@/components/AppSidebar.vue';
import AppAnchorsMenu from '@/components/AppAnchorsMenu.vue';
import AppModal from '@/components/AppModal.vue';

import AppCookieAgreementBanner from '@/components/AppCookieAgreementBanner.vue';
import initializeLeadgets from '@/utils/initializeLeadgets';
import MainScreen from '@/components/MainScreen/MainScreen.vue';
import { getModalData } from '@/utils/helpers';
import HeadData = App.Data.HeadData;
import SeoData = App.Data.SeoData;
import HeaderData = App.Data.HeaderData;
import FooterData = App.Data.FooterData;
import ColorsData = App.Data.ColorsData;
import SettingsData = App.Data.SettingsData;
import AppRangeSlider from '@/components/AppRangeSlider.vue';
import AppNumberOfRooms from '@/components/AppNumberOfRooms.vue';
import AppSwitch from '@/components/AppSwitch.vue';
import AppFullSizeForm from '@/components/AppFullSizeForm.vue';
import AppThanksModal from '@/components/AppThanksModal.vue';
import AppCatalog from '@/components/AppCatalog.vue';

const props = defineProps({
    headData: Object as PropType<HeadData>,
    seoData: Object as PropType<SeoData>,
    headerData: Object as PropType<HeaderData>,
    footerData: Object as PropType<FooterData>,
    colorsData: Object as PropType<ColorsData>,
    settingsData: Object as PropType<SettingsData>,
    pageData: Object,
});

const canonical = window.location.origin;
const origin = canonical + window.location.pathname;
const title = props.headData?.title ?? 'Главная';

const anchorsMenu = new Menu('anchorsMenu');
const modalMenu = new Menu('modalMenu');
const thanksModalMenu = new Menu('thanksModalMenu');

provide('yandex_default_goal', props.settingsData?.yandex_default_goal);
provide('yandex_counter', props.settingsData?.yandex_counter);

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

let modalData = ref(getModalData());

function handleModalOpening(newModalData: Object) {
    modalData.value = newModalData;
}

/*----*/
const minPrice = ref(0);
const maxPrice = ref(100000);

const selectedRooms = ref([]);
const isEnabled = ref(false);

onMounted(() => {
    initializeLeadgets(props.settingsData?.leadgets);
    setCssVariables();
});
</script>

<template>
    <Head>
        <title>{{ title }}</title>
        <meta v-if="seoData?.description" :content="seoData?.description" name="description" />
        <meta v-if="seoData?.keywords" :content="seoData?.keywords" name="keywords" />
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

    <AppHeader
        :headData="headData"
        :headerData="headerData"
        :inert="menuManager.isAnyMenuOpen"
        :menu="anchorsMenu"
    />
    <AppMain :inert="menuManager.isAnyMenuOpen">
        <AppRangeSlider
            label="Price Range"
            name="price"
            v-model:min-value="minPrice"
            v-model:max-value="maxPrice"
            :format="{
                thousand: ' ',
                decimals: 0,
            }"
        />

        <AppNumberOfRooms
            label="Number of Rooms"
            :rooms="[0, 1, 2, 3, 4]"
            v-model="selectedRooms"
        />

        <AppSwitch v-model="isEnabled" name="toggle-feature" label="Enable Feature" />

        <MainScreen :data="pageData?.slider" :menu="modalMenu" @open-modal="handleModalOpening" />

        <AppCatalog />

        <AppFullSizeForm :settingsData="settingsData" :thanksModalMenu="thanksModalMenu" />
    </AppMain>

    <AppFooter
        theme="custom"
        :footerData="footerData"
        :headData="headerData"
        :inert="menuManager.isAnyMenuOpen"
    />
    <AppCookieAgreementBanner :settingsData="settingsData" :inert="menuManager.isAnyMenuOpen" />

    <AppSidebar :menu="anchorsMenu" contentClass="sidebar__anchor-menu" isFullSize>
        <AppAnchorsMenu :headerData="headerData" />
    </AppSidebar>

    <AppSidebar :menu="modalMenu" contentClass="sidebar__modal">
        <AppModal
            :menu="modalMenu"
            :settingsData="settingsData"
            :modalData="modalData"
            :thanksModalMenu="thanksModalMenu"
            :colorsData="colorsData"
        />
    </AppSidebar>

    <AppSidebar :menu="thanksModalMenu" contentClass="sidebar__modal">
        <AppThanksModal :settingsData="settingsData" />
    </AppSidebar>
</template>
