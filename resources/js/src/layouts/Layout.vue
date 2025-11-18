<script lang="ts" setup>
import Header from '@/components/Header.vue';
import AppFooter from '@/components/AppFooter.vue';
import { Head } from '@inertiajs/vue3';
import { onMounted, PropType, ref } from 'vue';
import Main from '@/components/Main.vue';
import Menu from '@/classes/Menu';
import { menuManager } from '@/classes/MenuManager';
import Sidebar from '@/components/Sidebar.vue';
import AnchorsMenu from '@/components/AnchorsMenu.vue';
import AppModal from '@/components/AppModal.vue';

import CookieAgreementBanner from '@/components/CookieAgreementBanner.vue';
import initializeLeadgets from '@/utils/initializeLeadgets';
import MainScreen from '@/components/MainScreen/MainScreen.vue';
import { getModalData } from '@/utils/helpers';
import HeadData = App.Data.HeadData;
import SeoData = App.Data.SeoData;
import HeaderData = App.Data.HeaderData;
import FooterData = App.Data.FooterData;
import AppRangeSlider from '@/components/AppRangeSlider.vue';
import NumberOfRooms from '@/components/NumberOfRooms.vue';
import AppSwitch from '@/components/AppSwitch.vue';
import AppFullSizeForm from '@/components/AppFullSizeForm.vue';
import AppThanksModal from '@/components/AppThanksModal.vue';
import AppCatalog from '@/components/AppCatalog.vue';

const props = defineProps({
    headData: Object as PropType<HeadData>,
    seoData: Object as PropType<SeoData>,
    headerData: Object as PropType<HeaderData>,
    footerData: Object as PropType<FooterData>,
    pageData: Object,
});

const canonical = window.location.origin;
const origin = canonical + window.location.pathname;
const title = props.headData?.title ?? 'Главная';

const anchorsMenu = new Menu('anchorsMenu');
const modalMenu = new Menu('modalMenu');
const thanksModalMenu = new Menu('thanksModalMenu');

onMounted(() => {
    initializeLeadgets('9c5286f2e44f400db482d1354902ad2b');
    setCssVariables();
});

const setCssVariables = () => {
    const vars = {
        '--header-base-height': `${props?.headerData?.settings?.header_height}px`,
    };

    Object.entries(vars).forEach(([key, value]) => {
        document.documentElement.style.setProperty(key, value);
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

    <Header
        :headData="headData"
        :headerData="headerData"
        :inert="menuManager.isAnyMenuOpen"
        :menu="anchorsMenu"
    />
    <Main :inert="menuManager.isAnyMenuOpen">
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

        <NumberOfRooms label="Number of Rooms" :rooms="[0, 1, 2, 3, 4]" v-model="selectedRooms" />

        <AppSwitch v-model="isEnabled" name="toggle-feature" label="Enable Feature" />

        <MainScreen :data="pageData?.slider" :menu="modalMenu" @open-modal="handleModalOpening" />

        <AppCatalog />

        <AppFullSizeForm :footerData="footerData" :thanksModalMenu="thanksModalMenu" />
    </Main>

    <AppFooter :footerData="footerData" :headData="headerData" :inert="menuManager.isAnyMenuOpen" />
    <CookieAgreementBanner :inert="menuManager.isAnyMenuOpen" />

    <Sidebar :menu="anchorsMenu" contentClass="sidebar__anchor-menu" isFullSize>
        <AnchorsMenu :headerData="headerData" />
    </Sidebar>

    <Sidebar :menu="modalMenu" contentClass="sidebar__modal">
        <AppModal
            :menu="modalMenu"
            :footerData="footerData"
            :modalData="modalData"
            :thanksModalMenu="thanksModalMenu"
        />
    </Sidebar>

    <Sidebar :menu="thanksModalMenu" contentClass="sidebar__modal">
        <AppThanksModal />
    </Sidebar>
</template>
