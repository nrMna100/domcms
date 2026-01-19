<script setup lang="ts">
import AppSliderButton from '@/components/AppSliderButton.vue';
import { Navigation, Pagination } from 'swiper/modules';
import { Swiper, SwiperSlide } from 'swiper/vue';
import AppSliderPagination from '@/components/AppSliderPagination.vue';
import AppButton from '@/components/AppButton.vue';
import { setButtonColors } from '@/utils/helpers';
import { useId } from 'vue';

const props = defineProps<{
    data: Object;
    hasBottomOffset?: boolean;
    order?: number;
}>();

const sliderId = useId();
</script>

<template>
    <section
        class="about-project section"
        :class="{ 'main-content__has-bottom-offset': hasBottomOffset }"
        :style="{ order: order }"
        id="about_project"
    >
        <div class="container">
            <h2
                v-if="data?.fields?.block_title"
                class="section__title section__title--color--black"
            >
                {{ data.fields.block_title }}
            </h2>

            <div class="section__content">
                <div
                    v-if="data?.fields?.description || data?.fields?.slides?.length > 0"
                    class="about-project__descr-wrapper"
                >
                    <div v-if="data?.fields?.description" class="about-project__descr-wrapper-part">
                        <div
                            v-if="data?.fields?.description"
                            class="about-project__descr"
                            v-html="data?.fields?.description"
                        ></div>

                        <AppButton
                            v-if="data?.fields?.file_button_attachment"
                            :label="data?.fields?.file_button_label"
                            :isLink="true"
                            :colors="setButtonColors('file_button', data?.fields)"
                            :linkData="{
                                href: data.fields.file_button_attachment,
                                target: '_blank',
                            }"
                        />
                    </div>

                    <ul v-if="data?.widget_cards?.length > 0" class="about-project-characteristics">
                        <li
                            v-for="item in data?.widget_cards"
                            class="about-project-characteristics__item"
                        >
                            <div
                                class="about-project-characteristics__item-icon"
                                :style="{ backgroundImage: `url(${item.icon})` }"
                            ></div>

                            <div
                                v-if="item.title || item.subtitle"
                                class="about-project-characteristics__item-text-wrapper"
                            >
                                <p v-if="item.title" class="small-text">
                                    {{ item.title }}
                                </p>

                                <p v-if="item.subtitle" class="text">
                                    {{ item.subtitle }}
                                </p>
                            </div>
                        </li>
                    </ul>
                </div>

                <div
                    v-if="data?.slides?.length > 0"
                    class="about-project-slider about-project__slider"
                >
                    <AppSliderButton
                        class="about-project-slider__navigation-button about-project-slider__navigation-button--prev"
                        :data-slider-id="sliderId"
                        :is-prev="true"
                    />

                    <AppSliderButton
                        class="about-project-slider__navigation-button about-project-slider__navigation-button--next"
                        :data-slider-id="sliderId"
                    />

                    <Swiper
                        :spaceBetween="25"
                        :autoHeight="true"
                        :breakpoints="{
                            0: {
                                slidesPerView: 1.2,
                                slidesOffsetAfter: 16,
                                slidesOffsetBefore: 16,
                            },
                            576: {
                                slidesPerView: 1.8,
                                slidesOffsetAfter: 0,
                                slidesOffsetBefore: 0,
                            },
                            992: {
                                slidesPerView: 2,
                                slidesOffsetAfter: 0,
                                slidesOffsetBefore: 0,
                            },
                            1376: {
                                slidesPerView: 3,
                                slidesOffsetAfter: 0,
                                slidesOffsetBefore: 0,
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
                        <SwiperSlide
                            class="about-project-slider-slide"
                            v-for="item in data?.slides"
                        >
                            <div class="about-project-slider-slide__image-wrapper">
                                <img
                                    class="about-project-slider-slide__image"
                                    :src="item.image"
                                    loading="lazy"
                                    alt="#"
                                    width="420"
                                    height="400"
                                />
                            </div>

                            <div
                                v-if="item.title || item.text"
                                class="about-project-slider-slide__text-wrapper"
                            >
                                <p v-if="item.title" class="title-h3">
                                    {{ item.title }}
                                </p>

                                <div
                                    v-if="item.text"
                                    class="about-project-slider-slide__descr"
                                    v-html="item.text"
                                ></div>
                            </div>
                        </SwiperSlide>
                    </Swiper>

                    <div class="about-project-slider__pagination">
                        <AppSliderPagination theme="dark" :data-slider-id="sliderId" />
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
