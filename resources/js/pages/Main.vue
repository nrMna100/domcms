<script setup lang="ts">
import Layout from "@/layouts/Layout.vue";
import { PropType } from "vue";
import HeadData = App.Data.HeadData;
import SeoData = App.Data.SeoData;
import HeaderData = App.Data.HeaderData;
import FooterData = App.Data.FooterData;
import MainData = App.Data.MainData;

const props = defineProps({
    headData: Object as PropType<HeadData>,
    seoData: Object as PropType<SeoData>,
    headerData: Object as PropType<HeaderData>,
    footerData: Object as PropType<FooterData>,
    mainData: Object as PropType<MainData>,
});

console.log(props.headerData);
</script>

<template>
    <Layout
        :headData="headData"
        :headerData="headerData"
        :footerData="footerData"
    >
    </Layout>
</template>
