<script lang="ts" setup>
import MainButton from '@/components/MainButton.vue';
import { Swiper, SwiperSlide } from 'swiper/vue';
import { A11y, Autoplay, Navigation, Pagination } from 'swiper/modules';
import { Fancybox } from '@fancyapps/ui';

const props = defineProps({
    data: Object,
});

const widgetData = [];

['left', 'center', 'right'].forEach((item) => {
    if (
        props.data?.fields?.[`widget_${item}_title`] ||
        props.data?.fields?.[`widget_${item}_subtitle`]
    ) {
        widgetData.push([
            props.data?.fields?.[`widget_${item}_title`],
            props.data?.fields?.[`widget_${item}_subtitle`],
        ]);
    }
});

const isFullScreen = props?.data?.fields?.slider_full_screen;

if (!isFullScreen) {
    Fancybox.bind("[data-fancybox='main-screen-image']");
}

const swiperBreakpoints = isFullScreen
    ? {
          992: {
              allowTouchMove: true,
          },
          1376: {
              allowTouchMove: false,
          },
      }
    : {};
</script>

<template>
    <section
        :class="{
            'main-screen--is-full-size': isFullScreen,
            'main-content__has-bottom-offset': data?.fields?.add_bottom_margin,
        }"
        :style="{
            '--widget-text-color': data?.fields?.widget_text_color,
            '--widget-background-color': data?.fields?.widget_background_color,
            '--widget-background-transparency': data?.fields?.widget_background_transparency,
            '--widget-divider-color': data?.fields?.widget_divider_color ?? 'gray',
        }"
        class="main-screen section"
        style="--accent-color: gray"
    >
        <div v-if="isFullScreen" class="main-screen__wrapper">
            <div class="container main-screen__container">
                <div class="main-screen-descr">
                    <div class="main-screen-descr__wrapper">
                        <span
                            v-if="data?.fields?.label_value"
                            :style="{
                                '--label-background-color': data?.fields?.label_background_color,
                                '--label-text-color': data?.fields?.label_color,
                            }"
                            class="main-screen-descr__label"
                        >
                            {{ data?.fields?.label_value }}
                        </span>

                        <h1
                            :style="{ '--title-color': data?.fields?.title_color }"
                            class="main-screen-descr__title"
                        >
                            {{ data?.fields?.title_value }}
                        </h1>

                        <p
                            v-if="data?.fields?.subtitle_value"
                            :style="{ '--subtitle-color': data?.fields?.subtitle_color }"
                            class="main-screen-descr__subtitle"
                        >
                            {{ data.fields.subtitle_value }}
                        </p>

                        <MainButton
                            :label="data?.fields?.button_value"
                            class="main-screen-descr__open-modal-btn"
                            isLink
                        />
                    </div>

                    <div class="main-screen-descr__navigation-wrapper">
                        <div class="main-screen-descr__pagination">
                            <div class="swiper-pagination swiper-pagination--theme--light"></div>
                        </div>

                        <div class="main-screen-descr__sliders-nav-buttons">
                            <button
                                class="swiper-button-prev main-screen-descr__navigation-button"
                                type="button"
                            >
                                <svg
                                    fill="none"
                                    height="24"
                                    viewBox="0 0 24 24"
                                    width="24"
                                    xmlns="http://www.w3.org/2000/svg"
                                >
                                    <path
                                        d="M15 6L9.70711 11.2929C9.31658 11.6834 9.31658 12.3166 9.70711 12.7071L15 18"
                                        stroke="#FF563A"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="1.5"
                                    />
                                </svg>
                            </button>

                            <button
                                class="swiper-button-next main-screen-descr__navigation-button"
                                type="button"
                            >
                                <svg
                                    fill="none"
                                    height="24"
                                    viewBox="0 0 24 24"
                                    width="24"
                                    xmlns="http://www.w3.org/2000/svg"
                                >
                                    <path
                                        d="M9 6L14.2929 11.2929C14.6834 11.6834 14.6834 12.3166 14.2929 12.7071L9 18"
                                        stroke="#FF563A"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="1.5"
                                    />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div
                    v-if="widgetData.length > 0"
                    class="main-screen-characteristics main-screen__characteristics"
                >
                    <div v-for="item in widgetData" class="main-screen-characteristics__part">
                        <div class="main-screen-characteristics__part-wrapper">
                            <span v-if="item[0]" class="main-screen-characteristics__part-title">
                                {{ item[0] }}
                            </span>

                            <span v-if="item[1]" class="main-screen-characteristics__part-subtitle">
                                {{ item[1] }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="main-screen__full-size-wrapper">
                <div class="main-screen__full-size-container">
                    <div v-if="data?.slides" class="main-screen-images main-screen__images">
                        <swiper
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
                            <swiper-slide v-for="item in data.slides">
                                <picture>
                                    <source
                                        :srcset="item?.resizes?.['430']?.original"
                                        media="(max-width: 768px)"
                                    />
                                    <source
                                        :srcset="item?.resizes?.['430']?.webp"
                                        media="(max-width: 768px)"
                                        type="image/webp"
                                    />

                                    <source
                                        :srcset="item?.resizes?.['991']?.original"
                                        media="(max-width: 1320x)"
                                    />
                                    <source
                                        :srcset="item?.resizes?.['991']?.webp"
                                        media="(max-width: 1320x)"
                                        type="image/webp"
                                    />

                                    <source
                                        :srcset="item?.resizes?.['1320']?.original"
                                        media="(max-width: 1920px)"
                                    />
                                    <source
                                        :srcset="item?.resizes?.['1320']?.webp"
                                        media="(max-width: 1920px)"
                                        type="image/webp"
                                    />

                                    <source
                                        :srcset="item?.resizes?.['1920']?.original"
                                        media="(max-width: 2400px)"
                                    />
                                    <source
                                        :srcset="item?.resizes?.['1920']?.webp"
                                        media="(max-width: 2400px)"
                                        type="image/webp"
                                    />

                                    <source :srcset="item?.webp" type="image/webp" />
                                    <img
                                        :src="item?.original"
                                        alt=""
                                        class="main-screen-images__image"
                                        height="800"
                                        loading="lazy"
                                        width="1920"
                                    />
                                </picture>
                            </swiper-slide>
                        </swiper>
                    </div>

                    <div v-if="widgetData.length > 0" class="main-screen__characteristics-wrapper">
                        <div class="main-screen-characteristics main-screen__characteristics">
                            <div
                                v-for="item in widgetData"
                                class="main-screen-characteristics__part"
                            >
                                <div class="main-screen-characteristics__part-wrapper">
                                    <span
                                        v-if="item[0]"
                                        class="main-screen-characteristics__part-title"
                                    >
                                        {{ item[0] }}
                                    </span>

                                    <span
                                        v-if="item[1]"
                                        class="main-screen-characteristics__part-subtitle"
                                    >
                                        {{ item[1] }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div v-else class="container main-screen__wrapper">
            <div class="main-screen-descr">
                <div class="main-screen-descr__wrapper">
                    <span
                        v-if="data?.fields?.label_value"
                        :style="{
                            '--label-background-color': data?.fields?.label_background_color,
                            '--label-text-color': data?.fields?.label_color,
                        }"
                        class="main-screen-descr__label"
                    >
                        {{ data?.fields?.label_value }}
                    </span>

                    <h1
                        :style="{ '--title-color': data?.fields?.title_color }"
                        class="main-screen-descr__title"
                    >
                        {{ data?.fields?.title_value }}
                    </h1>

                    <p
                        v-if="data?.fields?.subtitle_value"
                        :style="{ '--subtitle-color': data?.fields?.subtitle_color }"
                        class="main-screen-descr__subtitle"
                    >
                        {{ data.fields.subtitle_value }}
                    </p>

                    <MainButton
                        :label="data?.fields?.button_value"
                        class="main-screen-descr__open-modal-btn"
                        isLink
                    />
                </div>

                <div class="main-screen-descr__navigation-wrapper">
                    <div class="main-screen-descr__pagination">
                        <div class="swiper-pagination swiper-pagination--theme--light"></div>
                    </div>

                    <div class="main-screen-descr__sliders-nav-buttons">
                        <button
                            class="swiper-button-prev main-screen-descr__navigation-button"
                            type="button"
                        >
                            <svg
                                fill="none"
                                height="24"
                                viewBox="0 0 24 24"
                                width="24"
                                xmlns="http://www.w3.org/2000/svg"
                            >
                                <path
                                    d="M15 6L9.70711 11.2929C9.31658 11.6834 9.31658 12.3166 9.70711 12.7071L15 18"
                                    stroke="#FF563A"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.5"
                                />
                            </svg>
                        </button>

                        <button
                            class="swiper-button-next main-screen-descr__navigation-button"
                            type="button"
                        >
                            <svg
                                fill="none"
                                height="24"
                                viewBox="0 0 24 24"
                                width="24"
                                xmlns="http://www.w3.org/2000/svg"
                            >
                                <path
                                    d="M9 6L14.2929 11.2929C14.6834 11.6834 14.6834 12.3166 14.2929 12.7071L9 18"
                                    stroke="#FF563A"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.5"
                                />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <div class="main-screen__images-wrapper">
                <div v-if="data?.slides" class="main-screen-images main-screen__images">
                    <swiper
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
                        <swiper-slide v-for="item in data.slides">
                            <a
                                :href="item?.original"
                                aria-label="Просмотреть изображение в полном размере"
                                data-fancybox="main-screen-image"
                            >
                                <picture>
                                    <source
                                        :srcset="item?.resizes?.['430']?.original"
                                        media="(max-width: 768px)"
                                    />
                                    <source
                                        :srcset="item?.resizes?.['430']?.webp"
                                        media="(max-width: 768px)"
                                        type="image/webp"
                                    />

                                    <source
                                        :srcset="item?.resizes?.['991']?.original"
                                        media="(max-width: 1320x)"
                                    />
                                    <source
                                        :srcset="item?.resizes?.['991']?.webp"
                                        media="(max-width: 1320x)"
                                        type="image/webp"
                                    />

                                    <source
                                        :srcset="item?.resizes?.['1320']?.original"
                                        media="(max-width: 1920px)"
                                    />
                                    <source
                                        :srcset="item?.resizes?.['1320']?.webp"
                                        media="(max-width: 1920px)"
                                        type="image/webp"
                                    />

                                    <source
                                        :srcset="item?.resizes?.['1920']?.original"
                                        media="(max-width: 2400px)"
                                    />
                                    <source
                                        :srcset="item?.resizes?.['1920']?.webp"
                                        media="(max-width: 2400px)"
                                        type="image/webp"
                                    />

                                    <source :srcset="item?.webp" type="image/webp" />
                                    <img
                                        :src="item?.original"
                                        alt=""
                                        class="main-screen-images__image"
                                        height="800"
                                        loading="lazy"
                                        width="1920"
                                    />
                                </picture>
                            </a>
                        </swiper-slide>
                    </swiper>
                </div>

                <div v-if="widgetData.length > 0" class="main-screen__characteristics-wrapper">
                    <div class="main-screen-characteristics main-screen__characteristics">
                        <div v-for="item in widgetData" class="main-screen-characteristics__part">
                            <div class="main-screen-characteristics__part-wrapper">
                                <span
                                    v-if="item[0]"
                                    class="main-screen-characteristics__part-title"
                                >
                                    {{ item[0] }}
                                </span>

                                <span
                                    v-if="item[1]"
                                    class="main-screen-characteristics__part-subtitle"
                                >
                                    {{ item[1] }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
