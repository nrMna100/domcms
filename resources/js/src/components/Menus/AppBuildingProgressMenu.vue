<script setup lang="ts">
import AppSliderPagination from '@/components/AppSliderPagination.vue';
import { computed, useId } from 'vue';
import AppSliderButton from '@/components/AppSliderButton.vue';
import { Navigation, Pagination } from 'swiper/modules';
import { Swiper, SwiperSlide } from 'swiper/vue';

const props = defineProps({
    data: Object,
    menu: Object,
});

const sliderId = useId();

const photos = computed(() => {
    const months = props?.data?.groups?.[props?.menu?.params?.value?.year]?.months;

    if (!months) return;

    for (const month of months) {
        if (month.month === props?.menu?.params?.value?.month) return month.photos || [];
    }

    return [];
});
</script>

<template>
    <div class="building-progress-slider-menu">
        <div class="container">
            <p class="building-progress-slider-menu__title title-h2">
                {{ `${menu?.params?.value?.year} ${menu?.params?.value?.month}` }}
            </p>

            <div class="building-progress-slider-menu__slider">
                <Swiper
                    :modules="[Pagination, Navigation]"
                    :navigation="{
                        prevEl: `.swiper-button-prev[data-slider-id='${sliderId}']`,
                        nextEl: `.swiper-button-next[data-slider-id='${sliderId}']`,
                    }"
                    :pagination="{
                        el: `.swiper-pagination[data-slider-id='${sliderId}']`,
                        dynamicBullets: true,
                    }"
                >
                    <SwiperSlide v-for="(photo, index) in photos" :key="index">
                        <img
                            class="building-progress-slider-menu__slide-image"
                            :src="photo.original"
                            loading="lazy"
                            alt="#"
                            width="1920"
                            height="725"
                        />
                    </SwiperSlide>
                </Swiper>

                <div class="container building-progress-slider-menu__navigation-wrapper">
                    <AppSliderPagination :data-slider-id="sliderId" />

                    <div class="swiper-pagination building-progress-slider-menu__pagination"></div>

                    <div class="building-progress-slider-menu__navigation-buttons-wrapper">
                        <AppSliderButton
                            :data-slider-id="sliderId"
                            :is-prev="true"
                            class="building-progress-slider-menu__navigation-button"
                        />

                        <AppSliderButton
                            :data-slider-id="sliderId"
                            class="building-progress-slider-menu__navigation-button"
                        />
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
