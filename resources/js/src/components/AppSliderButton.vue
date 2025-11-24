<script lang="ts" setup>
const props = defineProps({
    isPrev: Boolean,
});
</script>

<template>
    <button class="swiper-button-prev main-screen-descr__navigation-button" type="button">
        <svg
            fill="none"
            height="24"
            viewBox="0 0 24 24"
            width="24"
            xmlns="http://www.w3.org/2000/svg"
        >
            <path
                :d="
                    isPrev
                        ? 'M15 6L9.70711 11.2929C9.31658 11.6834 9.31658 12.3166 9.70711 12.7071L15 18'
                        : 'M9 6L14.2929 11.2929C14.6834 11.6834 14.6834 12.3166 14.2929 12.7071L9 18'
                "
                stroke="#FF563A"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="1.5"
            />
        </svg>
    </button>
</template>
