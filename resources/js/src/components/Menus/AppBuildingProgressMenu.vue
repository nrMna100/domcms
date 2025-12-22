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
    const { year, month } = props?.menu?.params?.value || {};
    const groups = props?.data?.groups || [];

    const targetGroup = groups.find((group) => group.year === Number(year));

    if (!targetGroup?.months) return [];

    const targetMonth = targetGroup.months.find((m) => m.month === month);
    return targetMonth?.photos || [];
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
                        <picture>
                            <source :srcset="photo?.resizes?.['430']" media="(max-width: 400px)" />
                            <source :srcset="photo?.resizes?.['991']" media="(max-width: 768px)" />
                            <source
                                :srcset="photo?.resizes?.['1320']"
                                media="(max-width: 1920px)"
                            />
                            <source
                                :srcset="photo?.resizes?.['1920']"
                                media="(max-width: 2400px)"
                            />
                            <img
                                :src="photo?.original"
                                alt="#"
                                class="building-progress-slider-menu__slide-image"
                                loading="lazy"
                                width="1920"
                                height="725"
                            />
                        </picture>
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
