<script setup lang="ts">
import Header from "@/components/Header.vue";
import Footer from "@/components/Footer.vue";
import { Head } from "@inertiajs/vue3";
import { PropType } from "vue";
import HeadData = App.Data.HeadData;
import SeoData = App.Data.SeoData;
import HeaderData = App.Data.HeaderData;
import FooterData = App.Data.FooterData;

const props = defineProps({
    headData: Object as PropType<HeadData>,
    seoData: Object as PropType<SeoData>,
    headerData: Object as PropType<HeaderData>,
    footerData: Object as PropType<FooterData>,
});

const canonical = window.location.origin;
const origin = canonical + window.location.pathname;
const title = props.headData?.title ?? "Главная";
</script>

<template>
    <Head>
        <title>{{ title }}</title>
        <meta
            v-if="seoData?.description"
            name="description"
            :content="seoData?.description"
        />
        <meta
            v-if="seoData?.keywords"
            name="keywords"
            :content="seoData?.keywords"
        />
        <meta
            v-if="seoData?.ogTitle"
            property="og:title"
            :content="seoData?.ogTitle"
        />
        <meta
            v-if="seoData?.ogDescription"
            property="og:description"
            :content="seoData?.ogDescription"
        />
        <meta
            v-if="seoData?.ogImage"
            property="og:image"
            :content="seoData?.ogImage"
        />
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
    />
    <main id="main-content" class="main-content">
        <slot></slot>
    </main>
    <Footer :footerData="footerData" />
</template>
