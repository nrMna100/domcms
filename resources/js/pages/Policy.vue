<script setup lang="ts">
import Layout from '@/layouts/Layout.vue';
import { PropType } from 'vue';
import HeaderData = App.Data.HeaderData;
import FooterData = App.Data.FooterData;
import SettingsData = App.Data.SettingsData;
import HeadData = App.Data.HeadData;
import ColorsData = App.Data.ColorsData;
import SeoData = App.Data.SeoData;

const props = defineProps({
    headData: Object as PropType<HeadData>,
    headerData: Object as PropType<HeaderData>,
    footerData: Object as PropType<FooterData>,
    colorsData: Object as PropType<ColorsData>,
    settingsData: Object as PropType<SettingsData>,
    seoData: Object as PropType<SeoData>,
    pageData: Object,
});
</script>

<template>
    <Layout
        :headData="headData"
        :headerData="headerData"
        :footerData="footerData"
        :colorsData="colorsData"
        :settingsData="settingsData"
        :seoData="seoData"
        mainClass="policy-page"
    >
        <div class="container section">
            <h1 class="title-h1 section__title section__title--color--black">
                {{ pageData?.title }}
            </h1>

            <div
                v-if="pageData?.content"
                class="policy-page__html-redactor section__content"
                v-html="pageData?.content"
            ></div>
        </div>
    </Layout>
</template>
