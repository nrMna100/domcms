<script setup lang="ts">
import Header from '@/components/Header.vue';
import AppFooter from '@/components/AppFooter.vue';
import { Head } from '@inertiajs/vue3';
import { onMounted, PropType, watch } from 'vue';
import HeadData = App.Data.HeadData;
import SeoData = App.Data.SeoData;
import HeaderData = App.Data.HeaderData;
import FooterData = App.Data.FooterData;
import Main from '@/components/Main.vue';
import Menu from '@/classes/Menu';
import { menuManager } from '@/classes/MenuManager'
import Sidebar from '@/components/Sidebar.vue';
import AnchorsMenu from '@/components/AnchorsMenu.vue';
import AppModal from '@/components/AppModal.vue';

import CookieAgreementBanner from '@/components/CookieAgreementBanner.vue';
import initializeLeadgets from '@/utils/initializeLeadgets';
import ParentComponent from '@/components/ParentComponent.vue';

const props = defineProps({
    headData: Object as PropType<HeadData>,
    seoData: Object as PropType<SeoData>,
    headerData: Object as PropType<HeaderData>,
    footerData: Object as PropType<FooterData>,
});

const canonical = window.location.origin;
const origin = canonical + window.location.pathname;
const title = props.headData?.title ?? 'Главная';

const anchorsMenu = new Menu('anchorsMenu');
const modalMenu = new Menu('modalMenu');

onMounted(() => {
    initializeLeadgets("9c5286f2e44f400db482d1354902ad2b");
    setCssVariables();
})

const setCssVariables = () => {
    const vars = {
        '--header-base-height': `${props?.headerData?.settings?.header_height}px`,
    }

    Object.entries(vars).forEach(([key, value]) => {
        document.documentElement.style.setProperty(key, value);
    })
}
</script>

<template>
    <Head>
        <title>{{ title }}</title>
        <meta v-if="seoData?.description" name="description" :content="seoData?.description" />
        <meta v-if="seoData?.keywords" name="keywords" :content="seoData?.keywords" />
        <meta v-if="seoData?.ogTitle" property="og:title" :content="seoData?.ogTitle" />
        <meta v-if="seoData?.ogDescription" property="og:description" :content="seoData?.ogDescription" />
        <meta v-if="seoData?.ogImage" property="og:image" :content="seoData?.ogImage" />

        <meta property="og:url" :content="origin" />
        <meta property="og:locale" content="ru_RU" />
        <meta property="og:type" content="website" />
        <meta property="og:site_name" :content="headData?.siteName" />

        <link rel="canonical" :href="canonical" />
        <template v-for="icon in headData?.favicons">
            <link rel="icon" :href="icon" />
        </template>
    </Head>

    <Header :headerData="headerData"
            :headData="headData"
            :menu="anchorsMenu"
            :inert="menuManager.isAnyMenuOpen"
    />
    <Main :inert="menuManager.isAnyMenuOpen"/>
    <AppFooter
        :footerData="footerData"
        :headData="headerData"
        :inert="menuManager.isAnyMenuOpen"
    />
    <CookieAgreementBanner :inert="menuManager.isAnyMenuOpen"/>

    <Sidebar :menu="anchorsMenu" contentClass="sidebar__anchor-menu" isFullSize>
        <AnchorsMenu :headerData="headerData" />
    </Sidebar>

    <button @click="modalMenu?.open()">Открыть модалку</button>

    <Sidebar :menu="modalMenu" contentClass="sidebar__modal" v-slot="{ menuIsOpened }">
        <AppModal :footerData="footerData" :menuIsOpened="menuIsOpened" />
    </Sidebar>

    <ParentComponent />
</template>
