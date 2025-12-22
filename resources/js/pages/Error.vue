<script lang="ts" setup>
import { computed } from 'vue';
import Layout from '@/layouts/Layout.vue';
import { PropType } from 'vue';
import HeaderData = App.Data.HeaderData;
import FooterData = App.Data.FooterData;
import SettingsData = App.Data.SettingsData;
import HeadData = App.Data.HeadData;
import ColorsData = App.Data.ColorsData;
import AppButton from '@/components/AppButton.vue';

const props = defineProps({
    headData: Object as PropType<HeadData>,
    headerData: Object as PropType<HeaderData>,
    footerData: Object as PropType<FooterData>,
    colorsData: Object as PropType<ColorsData>,
    settingsData: Object as PropType<SettingsData>,
    status: {
        type: Number,
        required: true,
    },
});

const description = computed(() => {
    return {
        503: 'Извините, мы проводим техническое обслуживание. Пожалуйста, вернитесь на эту страницу позднее.',
        500: 'Упс, что-то пошло не так на наших серверах.',
        410: 'Материал был окончательно удален и больше не доступен.',
        404: 'Страница, которую вы ищете, не существует либо устарела.',
        403: 'Извините, вам запрещен доступ к этой странице.',
    }[props.status];
});
</script>

<template>
    <Layout
        :headData="headData"
        :headerData="headerData"
        :footerData="footerData"
        :colorsData="colorsData"
        :settingsData="settingsData"
        mainClass="page-error"
    >
        <div class="container page-error__wrapper">
            <div class="page-error__code">{{ status }}</div>

            <div class="page-error__descr text">{{ description }}</div>

            <AppButton :isLink="true" :label="settingsData?.error_page_link_text" />
        </div>
    </Layout>
</template>
