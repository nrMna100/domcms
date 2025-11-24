<script setup lang="ts">

const { href = '#', icon, backgroundColor } = defineProps<{
    href?: string,
    icon?: string
    backgroundColor?: string
}>()

const backgroundImage = icon ? `url('${icon}')` : null
</script>

<template>
    <a class="contact-icon"
       :href="href"
       :style="{
           backgroundImage: backgroundImage,
           backgroundColor: backgroundColor
       }"
    ></a>
</template>

