<script setup lang="ts">
import Menu from '@/classes/Menu';
import AppDomcmsCatalogMobileMenuData from '@/components/Domcms/AppDomcmsCatalogMobileMenuData.vue';
import AppDomoplanerCatalogData from '@/components/Domoplaner/AppDomoplanerCatalogData.vue';
import AppDomoplanerCatalogMobileMenuData from '@/components/Domoplaner/AppDomoplanerCatalogMobileMenuData.vue';

const props = defineProps<{
    fields?: Object;
    menu: Menu;
}>();
</script>

<template>
    <AppDomcmsCatalogMobileMenuData
        v-if="fields?.data_source === 'domcms'"
        :menu="menu"
        :fields="fields"
    />

    <AppDomoplanerCatalogMobileMenuData
        v-else-if="fields?.data_source === 'domoplaner'"
        :menu="menu"
        :fields="fields"
    />
</template>
