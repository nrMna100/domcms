<script lang="ts" setup>
const props = defineProps({
    widgetData: Array,
});
</script>

<template>
    <div v-if="widgetData.length > 0" class="main-screen-widget">
        <div v-for="item in widgetData" class="main-screen-widget__part">
            <div class="main-screen-widget__part-wrapper">
                <span v-if="item.title" class="main-screen-widget__part-title small-text">
                    {{ item.title }}
                </span>

                <span v-if="item.subtitle" class="main-screen-widget__part-subtitle text">
                    {{ item.subtitle }}
                </span>
            </div>
        </div>
    </div>
</template>
