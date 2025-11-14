<script lang="ts" setup>
import { A11y, Autoplay, Navigation, Pagination } from 'swiper/modules';
import { Swiper, SwiperSlide } from 'swiper/vue';
import SlideImage from '@/components/MainScreen/SlideImage.vue';
import { Fancybox } from '@fancyapps/ui';

const props = defineProps({
    slides: Array,
    isFullScreen: Boolean,
    swiperBreakpoints: Object,
});

const fancyboxSelector = 'main-screen-image';

if (!props.isFullScreen) {
    Fancybox.bind(`[data-fancybox='${fancyboxSelector}']`);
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
            <SwiperSlide v-for="item in slides">
                <template v-if="isFullScreen">
                    <SlideImage :slide="item" />
                </template>

                <template v-else>
                    <a
                        :data-fancybox="fancyboxSelector"
                        :href="item?.original"
                        aria-label="Просмотреть изображение в полном размере"
                    >
                        <SlideImage :slide="item" />
                    </a>
                </template>
            </SwiperSlide>
        </Swiper>
    </div>
</template>
