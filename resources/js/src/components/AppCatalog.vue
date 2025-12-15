<script setup lang="ts">
const props = defineProps<{
    modalMenu: Menu;
    data?: Object;
    settingsData?: Object;
    filterMenu?: Menu;
}>();

import Menu from '@/classes/Menu';
import AppDomoplanerCatalogData from '@/components/Domoplaner/AppDomoplanerCatalogData.vue';
import AppDomcmsCatalogData from '@/components/Domcms/AppDomcmsCatalogData.vue';
</script>

<template>
    <AppDomcmsCatalogData
        v-if="data?.fields?.data_source === 'domcms'"
        :modalMenu="modalMenu"
        :fields="data?.fields"
        :order="data?.order"
        :settingsData="settingsData"
        :filterMenu="filterMenu"
    />

    <AppDomoplanerCatalogData
        v-else-if="data?.fields?.data_source === 'domoplaner'"
        :modalMenu="modalMenu"
        :order="data?.order"
        :fields="data?.fields"
        :settingsData="settingsData"
        :filterMenu="filterMenu"
    />
</template>
