<script lang="ts" setup>
import { PropType, provide } from 'vue';
import { isAnyMenuOpen, useMenu } from '@/composables/useMenu';

import Layout from '@/layouts/Layout.vue';
import AppFullSizeForm from '@/components/Sections/AppFullSizeForm.vue';
import AppCatalog from '@/components/Sections/AppCatalog.vue';
import AppSidebar from '@/components/AppSidebar.vue';
import AppMainScreen from '@/components/Sections/MainScreen/AppMainScreen.vue';
import AppAnchorsMenu from '@/components/Menus/AppAnchorsMenu.vue';
import AppModal from '@/components/Menus/AppModal.vue';
import AppThanksModal from '@/components/Menus/AppThanksModal.vue';
import AppCatalogMobileMenu from '@/components/Menus/AppCatalogMobileMenu.vue';
import AppAboutProject from '@/components/Sections/AppAboutProject.vue';
import AppGallery from '@/components/Sections/AppGallery.vue';
import AppBankPartners from '@/components/Sections/AppBankPartners.vue';
import AppInfrastructure from '@/components/Sections/AppInfrastructure.vue';
import AppPaymentTypes from '@/components/Sections/AppPaymentTypes.vue';
import AppNonresidentialPremises from '@/components/Sections/AppNonresidentialPremises.vue';
import AppBuildingProgress from '@/components/Sections/AppBuildingProgress.vue';
import AppBuildingProgressMenu from '@/components/Menus/AppBuildingProgressMenu.vue';
import AppContacts from '@/components/Sections/AppContacts.vue';
import AppCompanyLocationMenu from '@/components/Menus/AppCompanyLocationMenu.vue';
import AppAboutBuilder from '@/components/Sections/AppAboutBuilder.vue';
import AppVideo from '@/components/Sections/AppVideo.vue';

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
const companyLocationMenu = useMenu();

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
        <AppMainScreen
            v-if="pageData?.slider"
            :data="pageData.slider"
            :hasBottomOffset="pageData.slider.fields?.block_bottom_margin"
            :order="pageData.slider.order"
        />

        <AppCatalog
            v-if="pageData?.apartments"
            :data="pageData.apartments"
            :settingsData="settingsData"
            :hasBottomOffset="pageData.apartments.fields?.block_bottom_margin"
            :order="pageData.apartments.order"
        />

        <AppAboutProject
            v-if="pageData?.about_project"
            :data="pageData.about_project"
            :hasBottomOffset="pageData.about_project.fields?.block_bottom_margin"
            :order="pageData.about_project.order"
        />

        <AppGallery
            v-if="pageData?.gallery"
            :data="pageData.gallery"
            :hasBottomOffset="pageData.gallery.fields?.block_bottom_margin"
            :order="pageData.gallery.order"
        />

        <AppInfrastructure
            v-if="pageData?.infrastructure"
            :data="pageData.infrastructure"
            :hasBottomOffset="pageData.infrastructure.fields?.block_bottom_margin"
            :order="pageData.infrastructure.order"
        />

        <AppBankPartners
            v-if="pageData?.banks"
            :data="pageData.banks"
            :hasBottomOffset="pageData.banks.fields?.block_bottom_margin"
            :order="pageData.banks.order"
        />

        <AppPaymentTypes
            v-if="pageData?.payment_types"
            :data="pageData.payment_types"
            :hasBottomOffset="pageData.payment_types.fields?.block_bottom_margin"
            :order="pageData.payment_types.order"
        />

        <AppNonresidentialPremises
            v-if="pageData?.non_residential"
            :data="pageData.non_residential"
            :hasBottomOffset="pageData.non_residential.fields?.block_bottom_margin"
            :order="pageData.non_residential.order"
        />

        <AppBuildingProgress
            v-if="pageData?.building_steps"
            :data="pageData.building_steps"
            :menu="buildingProgressMenu"
            :hasBottomOffset="pageData.building_steps.fields?.block_bottom_margin"
            :order="pageData.building_steps.order"
        />

        <AppFullSizeForm
            v-if="pageData?.form"
            :data="pageData.form"
            :settingsData="settingsData"
            :thanksModalMenu="thanksModalMenu"
            :hasBottomOffset="pageData.form.fields?.block_bottom_margin"
            :order="pageData.form.order"
        />

        <AppContacts
            v-if="pageData?.contacts"
            :data="pageData.contacts"
            :settingsData="settingsData"
            :menu="companyLocationMenu"
            :hasBottomOffset="pageData.contacts.fields?.block_bottom_margin"
            :order="pageData.contacts.order"
        />

        <AppAboutBuilder
            v-if="pageData?.about_developer"
            :data="pageData.about_developer"
            :hasBottomOffset="pageData.about_developer.fields?.block_bottom_margin"
            :order="pageData.about_developer.order"
        />

        <AppVideo
            v-if="pageData?.video"
            :data="pageData.video"
            :hasBottomOffset="pageData.video.fields?.block_bottom_margin"
            :order="pageData.video.order"
        />
    </Layout>

    <AppSidebar :menu="anchorsMenu" contentClass="sidebar__anchor-menu" isFullSize>
        <AppAnchorsMenu :headerData="headerData" :menu="anchorsMenu" />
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

    <AppSidebar
        v-if="pageData?.contacts"
        :menu="companyLocationMenu"
        isFullSize
        contentClass="sidebar__company-location"
    >
        <AppCompanyLocationMenu :data="pageData.contacts" />
    </AppSidebar>
</template>
