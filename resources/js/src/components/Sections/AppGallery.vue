<script lang="ts" setup>
import { computed, ref, useId } from 'vue';

import { Swiper, SwiperSlide } from 'swiper/vue';
import AppSliderButton from '@/components/AppSliderButton.vue';
import AppSliderPagination from '@/components/AppSliderPagination.vue';
import { Autoplay, FreeMode, Navigation, Pagination } from 'swiper/modules';
import { Fancybox } from '@fancyapps/ui';

const props = defineProps<{
    data: Object;
    hasBottomOffset?: boolean;
    order?: number;
}>();

const sliderId = useId();
const activeTabIndex = ref(0);
const slidesToDisplay = computed(() => props?.data?.groups[activeTabIndex?.value]?.gallery);

const handleTagTileClick = (index: number) => (activeTabIndex.value = index);

function onSlideClick(index: number = 0) {
    const images: any[] = [];

    props?.data?.groups[activeTabIndex?.value]?.gallery?.forEach((item: Object) => {
        images.push({ src: item.url });
    });

    if (images.length === 0) return;

    Fancybox.show(images, {
        startIndex: index,
        autoFocus: false,
    });
}
</script>

<template>
    <section
        v-if="data?.groups?.length > 0"
        id="gallery"
        :class="{ 'main-content__has-bottom-offset': hasBottomOffset }"
        :style="{ order: order }"
        class="gallery section"
    >
        <div class="container">
            <h2
                v-if="data?.fields?.block_title"
                class="section__title section__title--color--black"
            >
                {{ data.fields.block_title }}
            </h2>
        </div>

        <div class="section__content gallery__wrapper">
            <div v-if="data?.groups?.length > 1" class="gallery__tag-tiles tag-tiles">
                <Swiper
                    :breakpoints="{
                        0: {
                            slidesOffsetAfter: 16,
                            slidesOffsetBefore: 16,
                        },
                        576: {
                            slidesOffsetAfter: 0,
                            slidesOffsetBefore: 0,
                        },
                    }"
                    :freeMode="true"
                    :modules="[FreeMode]"
                    :observeParents:="true"
                    :observer="true"
                    :spaceBetween="5"
                    focusableElements="input, select, option, textarea, video, label"
                    slidesPerView="auto"
                >
                    <SwiperSlide
                        v-for="(item, index) in data.groups"
                        :style="{ order: item.order }"
                        class="tag-tiles__el"
                    >
                        <button
                            :class="{ 'tag-tiles__button--active': activeTabIndex === index }"
                            :style="{
                                '--default-background-color':
                                    item.label_bg_color ??
                                    data?.fields?.block_label_background_color,
                                '--active-background-color':
                                    item.label_bg_hover_color ??
                                    data?.fields?.block_background_hover_color,
                            }"
                            class="tag-tiles__button"
                            type="button"
                            @click="handleTagTileClick(Number(index))"
                        >
                            {{ item.label }}
                        </button>
                    </SwiperSlide>
                </Swiper>
            </div>

            <div class="gallery-slider gallery__slider">
                <Swiper
                    :autoplay="{
                        delay: 5000,
                        pauseOnMouseEnter: true,
                    }"
                    :modules="[Pagination, Navigation, Autoplay]"
                    :navigation="{
                        prevEl: `.swiper-button-prev[data-slider-id='${sliderId}']`,
                        nextEl: `.swiper-button-next[data-slider-id='${sliderId}']`,
                    }"
                    :pagination="{
                        el: `.swiper-pagination[data-slider-id='${sliderId}']`,
                        dynamicBullets: true,
                    }"
                    loop
                >
                    <SwiperSlide
                        v-for="(galleryItem, galleryItemIndex) in slidesToDisplay"
                        :key="galleryItem.id"
                    >
                        <img
                            :src="galleryItem.url"
                            alt="#"
                            class="gallery-slider__image"
                            height="890"
                            loading="lazy"
                            width="1920"
                            @click="onSlideClick(Number(galleryItemIndex))"
                        />
                    </SwiperSlide>
                </Swiper>

                <div class="container gallery-slider__navigation-wrapper">
                    <AppSliderPagination
                        :data-slider-id="sliderId"
                        class="gallery-slider__pagination"
                    />

                    <div class="gallery-slider__navigation-buttons-wrapper">
                        <AppSliderButton
                            :data-slider-id="sliderId"
                            :is-prev="true"
                            class="gallery-slider__navigation-button"
                        />

                        <AppSliderButton
                            :data-slider-id="sliderId"
                            class="gallery-slider__navigation-button"
                        />
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
