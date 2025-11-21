<script setup lang="ts">
import Layout from '@/layouts/Layout.vue';
import { PropType } from 'vue';
import HeadData = App.Data.HeadData;
import SeoData = App.Data.SeoData;
import HeaderData = App.Data.HeaderData;
import FooterData = App.Data.FooterData;
import ColorsData = App.Data.ColorsData;

const props = defineProps({
    headData: Object as PropType<HeadData>,
    seoData: Object as PropType<SeoData>,
    headerData: Object as PropType<HeaderData>,
    footerData: Object as PropType<FooterData>,
    colorsData: Object as PropType<ColorsData>,
    pageData: Object,
    settingsData: Object,
});
</script>

<template>
    <Layout
        :headData="headData"
        :headerData="headerData"
        :footerData="footerData"
        :pageData="pageData"
        :colorsData="colorsData"
        :settingsData="settingsData"
    >
    </Layout>
</template>
