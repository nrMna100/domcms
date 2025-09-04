<script setup lang="ts">
import Header from "@/components/Header.vue";
import Footer from "@/components/Footer.vue";
import { Head } from "@inertiajs/vue3";
import { PropType } from "vue";
import HeadData = App.Data.HeadData;
import HeaderData = App.Data.HeaderData;
import FooterData = App.Data.FooterData;

const props = defineProps({
    headData: Object as PropType<HeadData>,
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
        <meta v-if="headData?.title" name="title" :content="headData?.title" />
        <meta
            v-if="headData?.description"
            name="description"
            :content="headData?.description"
        />
        <meta
            v-if="headData?.keywords"
            name="keywords"
            :content="headData?.keywords"
        />
        <meta
            v-if="headData?.ogTitle"
            property="og:title"
            :content="headData?.ogTitle"
        />
        <meta
            v-if="headData?.ogDescription"
            property="og:description"
            :content="headData?.ogDescription"
        />
        <meta
            v-if="headData?.ogImage"
            property="og:image"
            :content="headData?.ogImage"
        />
        <meta property="og:url" :content="origin" />
        <meta property="og:locale" content="ru_RU" />
        <meta property="og:type" content="website" />
        <meta property="og:site_name" :content="headerData?.siteName" />
        <link rel="canonical" :href="canonical" />
        <template v-for="icon in headerData?.favicons">
            <link rel="icon" :href="icon" />
        </template>
    </Head>
    <Header :headerData="headerData" />
    <main>
        <slot></slot>
    </main>
    <Footer :footerData="footerData" />
</template>
