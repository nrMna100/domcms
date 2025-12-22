<script lang="ts" setup>
const props = defineProps({
    slide: Object,
});
</script>

<template>
    <picture>
        <source :srcset="slide?.resizes?.['430']?.original" media="(max-width: 400px)" />
        <source
            :srcset="slide?.resizes?.['430']?.webp"
            media="(max-width: 400px)"
            type="image/webp"
        />

        <source :srcset="slide?.resizes?.['991']?.original" media="(max-width: 768px)" />
        <source
            :srcset="slide?.resizes?.['991']?.webp"
            media="(max-width: 768px)"
            type="image/webp"
        />

        <source :srcset="slide?.resizes?.['1320']?.original" media="(max-width: 1920px)" />
        <source
            :srcset="slide?.resizes?.['1320']?.webp"
            media="(max-width: 1920px)"
            type="image/webp"
        />

        <source :srcset="slide?.resizes?.['1920']?.original" media="(max-width: 2400px)" />
        <source
            :srcset="slide?.resizes?.['1920']?.webp"
            media="(max-width: 2400px)"
            type="image/webp"
        />

        <source :srcset="slide?.webp" type="image/webp" />
        <img
            :src="slide?.original"
            alt=""
            class="main-screen-images__image"
            height="800"
            loading="lazy"
            width="1920"
        />
    </picture>
</template>
