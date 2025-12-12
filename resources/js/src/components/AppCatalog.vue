<script setup lang="ts">
const props = defineProps<{
    modalMenu: Menu;
    fields?: Object;
    settingsData?: Object;
    filterMenu?: Menu;
}>();

import Menu from '@/classes/Menu';
import AppDomoplanerCatalogData from '@/components/Domoplaner/AppDomoplanerCatalogData.vue';
import AppDomcmsCatalogData from '@/components/Domcms/AppDomcmsCatalogData.vue';
</script>

<template>
    <AppDomcmsCatalogData
        v-if="fields?.data_source === 'domcms'"
        :modalMenu="modalMenu"
        :fields="fields"
        :settingsData="settingsData"
        :filterMenu="filterMenu"
    />

    <AppDomoplanerCatalogData
        v-else-if="fields?.data_source === 'domoplaner'"
        :modalMenu="modalMenu"
        :fields="fields"
        :settingsData="settingsData"
        :filterMenu="filterMenu"
    />
</template>
