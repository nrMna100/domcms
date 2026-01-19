<script setup lang="ts">
import AppDomoplanerCatalogData from '@/components/Domoplaner/AppDomoplanerCatalogData.vue';
import AppDomcmsCatalogData from '@/components/Domcms/AppDomcmsCatalogData.vue';

const props = defineProps<{
    data?: Object;
    settingsData?: Object;
    hasBottomOffset?: boolean;
    order?: number;
}>();
</script>

<template>
    <AppDomcmsCatalogData
        v-if="data?.fields?.data_source === 'domcms'"
        :fields="data?.fields"
        :order="order"
        :hasBottomOffset="hasBottomOffset"
        :settingsData="settingsData"
    />

    <AppDomoplanerCatalogData
        v-else-if="data?.fields?.data_source === 'domoplaner'"
        :order="order"
        :fields="data?.fields"
        :hasBottomOffset="hasBottomOffset"
        :settingsData="settingsData"
    />
</template>
