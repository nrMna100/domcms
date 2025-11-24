<script lang="ts" setup>
const { theme = 'light' } = defineProps<{
    theme?: 'light' | 'dark';
}>();
</script>

<template>
    <div :class="`swiper-pagination--theme--${theme}`" class="swiper-pagination"></div>
</template>
