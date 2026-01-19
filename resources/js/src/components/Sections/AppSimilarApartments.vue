<script setup lang="ts">
import { useId } from 'vue';
import AppSliderButton from '@/components/AppSliderButton.vue';
import { Navigation, Pagination } from 'swiper/modules';
import { Swiper, SwiperSlide } from 'swiper/vue';
import AppDomcmsFlatCard from '@/components/Domcms/AppDomcmsFlatCard.vue';
import { getModalData } from '@/utils/helpers';
import AppSliderPagination from '@/components/AppSliderPagination.vue';

const props = defineProps<{
    similarApartments?: Array;
    apartments?: Object;
    settingsData?: Object;
}>();

const defaultModalData = getModalData('modal', props?.apartments);
const sliderId = useId();
</script>

<template>
    <div class="similar-apartments section main-content__has-bottom-offset">
        <div class="container">
            <div class="similar-apartments__header">
                <h2 class="section__title section__title--color--black">Похожие квартиры</h2>

                <div class="similar-apartments__buttons-wrapper">
                    <AppSliderButton
                        class="similar-apartments__navigation-button similar-apartments__navigation-button--prev"
                        :data-slider-id="sliderId"
                        :is-prev="true"
                    />

                    <AppSliderButton
                        class="similar-apartments__navigation-button similar-apartments__navigation-button--next"
                        :data-slider-id="sliderId"
                    />
                </div>
            </div>

            <div class="similar-apartments__slider">
                <Swiper
                    :spaceBetween="25"
                    :breakpoints="{
                        0: {
                            slidesPerView: 1,
                        },
                        992: {
                            slidesPerView: 2,
                        },
                        1376: {
                            slidesPerView: 3,
                        },
                    }"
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
                    <SwiperSlide v-for="item in similarApartments">
                        <AppDomcmsFlatCard
                            :fields="apartments"
                            :settingsData="settingsData"
                            :flat="item"
                            :defaultModalData="defaultModalData"
                        />
                    </SwiperSlide>
                </Swiper>
            </div>

            <div class="similar-apartments__pagination">
                <AppSliderPagination theme="dark" :data-slider-id="sliderId" />
            </div>
        </div>
    </div>
</template>
