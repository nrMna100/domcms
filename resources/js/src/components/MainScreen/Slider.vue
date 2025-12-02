<script lang="ts" setup>
import { A11y, Autoplay, Navigation, Pagination } from 'swiper/modules';
import { Swiper, SwiperSlide } from 'swiper/vue';
import SlideImage from '@/components/MainScreen/SlideImage.vue';
import { Fancybox } from '@fancyapps/ui';
import { computed } from 'vue';

const props = defineProps({
    slides: Array,
    isFullScreen: Boolean,
    swiperBreakpoints: Object,
});

const originalImages = computed(() => {
    if (!props?.slides) return [];

    return props?.slides?.map((item: Object) => {
        return {
            src: item.original,
        };
    });
});

function onSlideClick(e: Event | null) {
    if (originalImages.value.length === 0) return;

    Fancybox.show(originalImages.value, {
        startIndex: e?.currentTarget?.dataset?.pageNumber,
        autoFocus: false,
    });
}
</script>

<template>
    <div v-if="slides?.length > 0" class="main-screen-images main-screen__images">
        <Swiper
            :autoplay="{
                delay: 5000,
                pauseOnMouseEnter: true,
            }"
            :breakpoints="swiperBreakpoints"
            :modules="[Pagination, Navigation, A11y, Autoplay]"
            :navigation="{
                prevEl: '.swiper-button-prev',
                nextEl: '.swiper-button-next',
            }"
            :pagination="{
                el: '.swiper-pagination',
                dynamicBullets: true,
            }"
            loop
        >
            <SwiperSlide v-for="(item, index) in slides">
                <template v-if="isFullScreen">
                    <SlideImage :slide="item" />
                </template>

                <template v-else>
                    <div
                        class="main-screen-images__pointer-wrapper"
                        @click="onSlideClick"
                        :data-page-number="index"
                    >
                        <SlideImage :slide="item" />
                    </div>
                </template>
            </SwiperSlide>
        </Swiper>
    </div>
</template>
