<script lang="ts" setup>
import Header from '@/components/Header.vue';
import Footer from '@/components/Footer.vue';
import { Head } from '@inertiajs/vue3';
import { PropType } from 'vue';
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
const title = props.headData?.title ?? 'Главная';
</script>

<template>
    <Head>
        <title>{{ title }}</title>
        <meta v-if="headData?.title" :content="headData?.title" name="title" />
        <meta v-if="headData?.description" :content="headData?.description" name="description" />
        <meta v-if="headData?.keywords" :content="headData?.keywords" name="keywords" />
        <meta v-if="headData?.ogTitle" :content="headData?.ogTitle" property="og:title" />
        <meta
            v-if="headData?.ogDescription"
            :content="headData?.ogDescription"
            property="og:description"
        />
        <meta v-if="headData?.ogImage" :content="headData?.ogImage" property="og:image" />
        <meta :content="origin" property="og:url" />
        <meta content="ru_RU" property="og:locale" />
        <meta content="website" property="og:type" />
        <meta :content="headerData?.siteName" property="og:site_name" />
        <link :href="canonical" rel="canonical" />
        <template v-for="icon in headerData?.favicons">
            <link :href="icon" rel="icon" />
        </template>
    </Head>
    <Header :headerData="headerData" />
    <main id="main-content" class="main-content">
        <slot></slot>
    </main>
    <Footer :footerData="footerData" />
</template>
