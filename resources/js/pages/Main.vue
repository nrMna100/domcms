<script lang="ts" setup>
import { PropType, provide } from 'vue';
import { isAnyMenuOpen, useMenu } from '@/composables/useMenu';

import Layout from '@/layouts/Layout.vue';
import AppFullSizeForm from '@/components/AppFullSizeForm.vue';
import AppCatalog from '@/components/AppCatalog.vue';
import AppSidebar from '@/components/AppSidebar.vue';
import AppMainScreen from '@/components/MainScreen/AppMainScreen.vue';
import AppAnchorsMenu from '@/components/AppAnchorsMenu.vue';
import AppModal from '@/components/AppModal.vue';
import AppMain from '@/components/AppMain.vue';
import AppThanksModal from '@/components/AppThanksModal.vue';
import AppCatalogMobileMenu from '@/components/AppCatalogMobileMenu.vue';
import AppAboutProject from '@/components/AppAboutProject.vue';
import AppGallery from '@/components/AppGallery.vue';
import AppBankPartners from '@/components/AppBankPartners.vue';
import AppInfrastructure from '@/components/AppInfrastructure.vue';
import AppPaymentTypes from '@/components/AppPaymentTypes.vue';
import AppNonresidentialPremises from '@/components/AppNonresidentialPremises.vue';
import AppBuildingProgress from '@/components/AppBuildingProgress.vue';
import AppBuildingProgressMenu from '@/components/AppBuildingProgressMenu.vue';

import HeadData = App.Data.HeadData;
import SeoData = App.Data.SeoData;
import HeaderData = App.Data.HeaderData;
import FooterData = App.Data.FooterData;
import ColorsData = App.Data.ColorsData;
import SettingsData = App.Data.SettingsData;

const props = defineProps({
    headData: Object as PropType<HeadData>,
    seoData: Object as PropType<SeoData>,
    headerData: Object as PropType<HeaderData>,
    footerData: Object as PropType<FooterData>,
    colorsData: Object as PropType<ColorsData>,
    settingsData: Object as PropType<SettingsData>,
    pageData: Object,
});

const modalMenu = useMenu();
const thanksModalMenu = useMenu();
const anchorsMenu = useMenu();
const filterMenu = useMenu();
const buildingProgressMenu = useMenu();

provide('yandex_default_goal', props.settingsData?.yandex_default_goal);
provide('yandex_counter', props.settingsData?.yandex_counter);

provide('modal_menu', modalMenu);
provide('anchors_menu', anchorsMenu);
provide('filter_menu', filterMenu);
</script>

<template>
    <Layout
        :colorsData="colorsData"
        :footerData="footerData"
        :headData="headData"
        :headerData="headerData"
        :isAnyMenuOpen="isAnyMenuOpen"
        :pageData="pageData"
        :seoData="seoData"
        :settingsData="settingsData"
        footerTheme="custom"
        mainClass="main-page"
    >
        <AppMain>
            <AppMainScreen
                v-if="pageData?.slider"
                :data="pageData.slider"
                :title="seoData?.title"
            />

            <AppCatalog
                v-if="pageData?.apartments"
                :data="pageData.apartments"
                :settingsData="settingsData"
            />

            <AppAboutProject v-if="pageData?.about_project" :data="pageData.about_project" />

            <AppGallery v-if="pageData?.gallery" :data="pageData.gallery" />

            <AppInfrastructure v-if="pageData?.infrastructure" :data="pageData.infrastructure" />

            <AppBankPartners v-if="pageData?.banks" :data="pageData.banks" />

            <AppPaymentTypes v-if="pageData?.payment_types" :data="pageData.payment_types" />

            <AppNonresidentialPremises
                v-if="pageData?.non_residential"
                :data="pageData.non_residential"
            />

            <AppBuildingProgress
                v-if="pageData?.building_steps"
                :data="pageData.building_steps"
                :menu="buildingProgressMenu"
            />

            <AppFullSizeForm :settingsData="settingsData" :thanksModalMenu="thanksModalMenu" />
        </AppMain>
    </Layout>

    <AppSidebar :menu="anchorsMenu" contentClass="sidebar__anchor-menu" isFullSize>
        <AppAnchorsMenu :headerData="headerData" />
    </AppSidebar>

    <AppSidebar :menu="modalMenu" contentClass="sidebar__modal">
        <AppModal
            :colorsData="colorsData"
            :menu="modalMenu"
            :settingsData="settingsData"
            :thanksModalMenu="thanksModalMenu"
        />
    </AppSidebar>

    <AppSidebar :menu="thanksModalMenu" contentClass="sidebar__modal">
        <AppThanksModal :settingsData="settingsData" />
    </AppSidebar>

    <AppSidebar v-if="pageData?.apartments" :hasCloseButton="false" :menu="filterMenu" isFullSize>
        <AppCatalogMobileMenu :fields="pageData.apartments?.fields" :menu="filterMenu" />
    </AppSidebar>

    <AppSidebar
        v-if="pageData?.building_steps"
        :menu="buildingProgressMenu"
        isFullSize
        contentClass="sidebar__building-progress"
    >
        <AppBuildingProgressMenu :menu="buildingProgressMenu" :data="pageData.building_steps" />
    </AppSidebar>
</template>
