<script lang="ts" setup>
import HeaderData = App.Data.HeaderData;
import FooterData = App.Data.FooterData;
import SettingsData = App.Data.SettingsData;
import HeadData = App.Data.HeadData;
import ColorsData = App.Data.ColorsData;
import Layout from '@/layouts/Layout.vue';
import { PropType, provide } from 'vue';
import AppFullSizeForm from '@/components/Sections/AppFullSizeForm.vue';
import { useMenu } from '@/composables/useMenu';
import AppModal from '@/components/Menus/AppModal.vue';
import AppThanksModal from '@/components/Menus/AppThanksModal.vue';
import AppSidebar from '@/components/AppSidebar.vue';
import AppPaymentTypes from '@/components/Sections/AppPaymentTypes.vue';
import AppSimilarApartments from '@/components/Sections/AppSimilarApartments.vue';
import AppApartmentScreen from '@/components/Apartment/Sections/AppApartmentScreen.vue';
import ApartmentPrint from '@/components/Apartment/Sections/ApartmentPrint.vue';

const props = defineProps({
    headData: Object as PropType<HeadData>,
    headerData: Object as PropType<HeaderData>,
    footerData: Object as PropType<FooterData>,
    colorsData: Object as PropType<ColorsData>,
    settingsData: Object as PropType<SettingsData>,
    apartment: Object,
    paymentTypes: Object,
    form: Object,
    similarApartments: Object,
    apartments: Object,
});

const modalMenu = useMenu();
const thanksModalMenu = useMenu();
const flatName = `${props?.apartment?.room_count}-комнатная квартира №${props?.apartment?.number}`;

provide('modal_menu', modalMenu);
</script>

<template>
    <Layout
        :colorsData="colorsData"
        :footerData="footerData"
        :headData="headData"
        :headerData="headerData"
        :settingsData="settingsData"
        footerTheme="custom"
        mainClass="page-apartment"
    >
        <AppApartmentScreen
            :apartment="apartment"
            :apartments="apartments"
            :hasBottomOffset="true"
            :settingsData="settingsData"
            :headerData="headerData"
            :flatName="flatName"
            class="page-apartment__apartment-screen"
        />

        <AppPaymentTypes v-if="paymentTypes" :data="paymentTypes" :hasBottomOffset="true" />

        <AppSimilarApartments
            v-if="similarApartments"
            :apartments="apartments"
            :settingsData="settingsData"
            :similarApartments="similarApartments"
        />

        <AppFullSizeForm
            v-if="form"
            :data="form"
            :settingsData="settingsData"
            :thanksModalMenu="thanksModalMenu"
        />
    </Layout>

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

    <ApartmentPrint
        :apartment="apartment"
        :headerData="headerData"
        :flatName="flatName"
        :settingsData="settingsData"
    />
</template>
