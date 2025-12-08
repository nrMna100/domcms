<script setup lang="ts">
import { PropType, provide, ref } from 'vue';
import { menuManager } from '@/classes/MenuManager';
import { getModalData } from '@/utils/helpers';

import HeadData = App.Data.HeadData;
import SeoData = App.Data.SeoData;
import HeaderData = App.Data.HeaderData;
import FooterData = App.Data.FooterData;
import ColorsData = App.Data.ColorsData;
import SettingsData = App.Data.SettingsData;

import Layout from '@/layouts/Layout.vue';
import AppFullSizeForm from '@/components/AppFullSizeForm.vue';
import AppCatalog from '@/components/AppCatalog.vue';
import AppSidebar from '@/components/AppSidebar.vue';
import MainScreen from '@/components/MainScreen/MainScreen.vue';
import AppAnchorsMenu from '@/components/AppAnchorsMenu.vue';
import AppModal from '@/components/AppModal.vue';
import AppMain from '@/components/AppMain.vue';
import AppThanksModal from '@/components/AppThanksModal.vue';

import Menu from '@/classes/Menu';
import AppCatalogMobileMenu from '@/components/AppCatalogMobileMenu.vue';
import { useCatalog } from '@/composables/useCatalog';
import AppDesktopFlatsFilterData from '@/components/AppDesktopFlatsFilterData.vue';

const props = defineProps({
    headData: Object as PropType<HeadData>,
    seoData: Object as PropType<SeoData>,
    headerData: Object as PropType<HeaderData>,
    footerData: Object as PropType<FooterData>,
    colorsData: Object as PropType<ColorsData>,
    settingsData: Object as PropType<SettingsData>,
    pageData: Object,
});

const anchorsMenu = new Menu('anchorsMenu');
const modalMenu = new Menu('modalMenu');
const thanksModalMenu = new Menu('thanksModalMenu');
const filterMenu = new Menu('filterMenu');

let modalData = ref(getModalData());

function handleModalOpening(newModalData: Object) {
    modalData.value = newModalData;
}

provide('yandex_default_goal', props.settingsData?.yandex_default_goal);
provide('yandex_counter', props.settingsData?.yandex_counter);

const {
    flats,
    pagination,
    defaultFilter,
    filterDataForUpdate,
    isLoading,
    initFailed,
    showLoader,
    shouldClear,
    showMore,
} = useCatalog();

const handleFilterUpdate = (newFilter: Object) => {
    filterDataForUpdate.value = newFilter;
};
const updateShouldClear = (newValue: boolean) => {
    shouldClear.value = newValue;
};
</script>

<template>
    <Layout
        :headData="headData"
        :seoData="seoData"
        :headerData="headerData"
        :footerData="footerData"
        :pageData="pageData"
        :colorsData="colorsData"
        :settingsData="settingsData"
        mainClass="main-page"
        :anchorsMenu="anchorsMenu"
        footerTheme="custom"
    >
        <AppMain :inert="menuManager.isAnyMenuOpen">
            <MainScreen
                :data="pageData?.slider"
                :menu="modalMenu"
                @open-modal="handleModalOpening"
            />

            <AppCatalog
                :settingsData="settingsData"
                :filterMenu="filterMenu"
                :flats="flats"
                :pagination="pagination"
                :defaultFilter="defaultFilter"
                :filterDataForUpdate="filterDataForUpdate"
                :showMore="showMore"
                :showLoader="showLoader"
                :initFailed="initFailed"
                :isLoading="isLoading"
                :shouldClear="shouldClear"
                @update:filterDataForUpdate="handleFilterUpdate"
                @update:shouldClear="updateShouldClear"
            />

            <AppFullSizeForm :settingsData="settingsData" :thanksModalMenu="thanksModalMenu" />
        </AppMain>
    </Layout>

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

    <AppSidebar :menu="filterMenu" isFullSize :hasCloseButton="false">
        <AppCatalogMobileMenu
            :menu="filterMenu"
            :pagination="pagination"
            :defaultFilter="defaultFilter"
            :filterDataForUpdate="filterDataForUpdate"
            :isLoading="isLoading"
            :showLoader="showLoader"
            :shouldClear="shouldClear"
            @update:filterDataForUpdate="handleFilterUpdate"
            @update:shouldClear="updateShouldClear"
        />
    </AppSidebar>
</template>
