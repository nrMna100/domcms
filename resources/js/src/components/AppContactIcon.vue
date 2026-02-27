<script setup lang="ts">
const {
    href = '#',
    icon,
    backgroundColor,
    target = '_self',
} = defineProps<{
    href?: string;
    icon?: string;
    target?: string;
    backgroundColor?: string;
}>();

const backgroundImage = icon ? `url('${icon}')` : null;
</script>

<template>
    <a
        class="contact-icon"
        :href="href"
        :target="target"
        :style="{
            backgroundColor: backgroundColor,
        }"
    >
        <span
            class="contact-icon__icon"
            :style="{
                backgroundImage: backgroundImage,
            }"
        >
        </span>
    </a>
</template>
