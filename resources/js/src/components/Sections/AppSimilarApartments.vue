<script lang="ts" setup>
import { useId } from 'vue';
import AppSliderButton from '@/components/AppSliderButton.vue';
import { Navigation, Pagination } from 'swiper/modules';
import { Swiper, SwiperSlide } from 'swiper/vue';
import AppDomcmsFlatCard from '@/components/Domcms/AppDomcmsFlatCard.vue';
import AppSliderPagination from '@/components/AppSliderPagination.vue';

const props = defineProps<{
    similarApartments?: Array;
    apartments?: Object;
    settingsData?: Object;
}>();

const sliderId = useId();
</script>

<template>
    <div v-if="similarApartments?.length > 0" class="similar-apartments section">
        <div class="container">
            <div class="similar-apartments__row-wrapper">
                <h2
                    v-if="settingsData?.similar_apartments_title"
                    class="section__title section__title--color--black"
                >
                    {{ settingsData?.similar_apartments_title }}
                </h2>

                <div class="similar-apartments__sliders-nav-buttons">
                    <AppSliderButton
                        :data-slider-id="sliderId"
                        :is-prev="true"
                        class="similar-apartments__navigation-button"
                    />

                    <AppSliderButton
                        :data-slider-id="sliderId"
                        class="similar-apartments__navigation-button"
                    />
                </div>
            </div>

            <div class="section__content">
                <Swiper
                    :breakpoints="{
                        0: {
                            slidesPerView: 1,
                        },
                        768: {
                            slidesPerView: 1.5,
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
                    :spaceBetween="25"
                >
                    <SwiperSlide v-for="item in similarApartments">
                        <AppDomcmsFlatCard
                            :fields="apartments"
                            :flat="item"
                            :settingsData="settingsData"
                            class="similar-apartments__flat-card"
                        />
                    </SwiperSlide>
                </Swiper>
            </div>

            <div class="similar-apartments__pagination">
                <AppSliderPagination :data-slider-id="sliderId" theme="dark" />
            </div>
        </div>
    </div>
</template>
