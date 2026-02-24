<script setup lang="ts">
import { onMounted, useId } from 'vue';
import AppSliderButton from '@/components/AppSliderButton.vue';
import AppSliderPagination from '@/components/AppSliderPagination.vue';
import { Navigation, Pagination } from 'swiper/modules';
import { Swiper, SwiperSlide } from 'swiper/vue';
import tippy from 'tippy.js';

const props = defineProps<{
    data: Object;
    hasBottomOffset?: boolean;
    order?: number;
}>();

const sliderId = useId();

onMounted(() => {
    tippy('.bank-partners-slide:has(.bank-partners-slide__descr)', {
        arrow: false,
        maxWidth: 640,
        allowHTML: true,
        interactive: true,
        placement: 'bottom',
        theme: 'light',
        trigger: window.matchMedia('(pointer:coarse)').matches ? 'click' : 'mouseenter',
        appendTo: () => document.body,
        content: (ref) => ref.querySelector('div')?.innerHTML || '',
    });
});
</script>

<template>
    <section
        v-if="data?.banks.length > 0"
        id="banks"
        :class="{ 'main-content__has-bottom-offset': hasBottomOffset }"
        :style="{ order: order }"
        class="bank-partners section"
    >
        <div class="container">
            <div class="bank-partners__row-wrapper">
                <h2
                    v-if="data?.fields?.block_title"
                    class="section__title section__title--color--black"
                >
                    {{ data.fields.block_title }}
                </h2>

                <div class="bank-partners__sliders-nav-buttons">
                    <AppSliderButton
                        :data-slider-id="sliderId"
                        :is-prev="true"
                        class="bank-partners__navigation-button"
                    />

                    <AppSliderButton
                        :data-slider-id="sliderId"
                        class="bank-partners__navigation-button"
                    />
                </div>
            </div>

            <div class="section__content bank-partners__wrapper">
                <Swiper
                    :modules="[Pagination, Navigation]"
                    :breakpoints="{
                        0: {
                            slidesPerView: 2.2,
                            spaceBetween: 20,
                            slidesOffsetAfter: 16,
                            slidesOffsetBefore: 16,
                        },
                        576: {
                            slidesPerView: 2.2,
                            spaceBetween: 20,
                            slidesOffsetAfter: 0,
                            slidesOffsetBefore: 0,
                        },
                        768: {
                            slidesPerView: 2.2,
                            spaceBetween: 25,
                            slidesOffsetAfter: 0,
                            slidesOffsetBefore: 0,
                        },
                        992: {
                            slidesPerView: 3,
                            spaceBetween: 25,
                            slidesOffsetAfter: 0,
                            slidesOffsetBefore: 0,
                        },
                        1376: {
                            slidesPerView: 4,
                            spaceBetween: 25,
                            slidesOffsetAfter: 0,
                            slidesOffsetBefore: 0,
                        },
                    }"
                    :navigation="{
                        prevEl: `.swiper-button-prev[data-slider-id='${sliderId}']`,
                        nextEl: `.swiper-button-next[data-slider-id='${sliderId}']`,
                    }"
                    :pagination="{
                        el: `.swiper-pagination[data-slider-id='${sliderId}']`,
                        dynamicBullets: true,
                    }"
                >
                    <SwiperSlide v-for="(bank, index) in data.banks" :key="index">
                        <div class="bank-partners-slide">
                            <img
                                class="bank-partners-slide__image"
                                :src="bank.logo"
                                loading="lazy"
                                alt="#"
                                width="200"
                                height="80"
                            />

                            <div v-if="bank.description" v-show="false">
                                <div
                                    class="bank-partners-slide__descr"
                                    v-html="bank.description"
                                ></div>
                            </div>
                        </div>
                    </SwiperSlide>
                </Swiper>

                <div class="bank-partners__pagination">
                    <AppSliderPagination theme="dark" :data-slider-id="sliderId" />
                </div>
            </div>
        </div>
    </section>
</template>
