<script setup lang="ts">
import Menu from '@/classes/Menu';
import AppDomoplanerCatalogData from '@/components/Domoplaner/AppDomoplanerCatalogData.vue';
import AppDomcmsCatalogData from '@/components/Domcms/AppDomcmsCatalogData.vue';

const props = defineProps<{
    data?: Object;
    settingsData?: Object;
}>();
</script>

<template>
    <AppDomcmsCatalogData
        v-if="data?.fields?.data_source === 'domcms'"
        :fields="data?.fields"
        :order="data?.order"
        :settingsData="settingsData"
    />

    <AppDomoplanerCatalogData
        v-else-if="data?.fields?.data_source === 'domoplaner'"
        :order="data?.order"
        :fields="data?.fields"
        :settingsData="settingsData"
    />
</template>
