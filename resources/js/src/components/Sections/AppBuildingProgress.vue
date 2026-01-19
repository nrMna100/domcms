<script setup lang="ts">
import AppSliderButton from '@/components/AppSliderButton.vue';
import { computed, ref, useId } from 'vue';
import AppSliderPagination from '@/components/AppSliderPagination.vue';
import { Navigation, Pagination } from 'swiper/modules';
import { Swiper, SwiperSlide } from 'swiper/vue';
import AppSelect from '@/components/AppSelect.vue';

const props = defineProps<{
    data: Object;
    menu: Object;
    hasBottomOffset?: boolean;
    order?: number;
}>();

const sliderId = useId();

const selectRef = ref(null);
const year = ref(props?.data?.groups?.[0]?.year);

const months = computed(() => {
    for (const group of props?.data?.groups) {
        if (group.year === Number(year?.value)) return group.months;
    }
});

const years = computed(() => props.data?.groups.map((group) => group.year) || []);
</script>

<template>
    <section
        v-if="data?.groups?.length > 0"
        id="building_steps"
        :class="{ 'main-content__has-bottom-offset': hasBottomOffset }"
        :style="{ order: order }"
        class="building-progress section"
    >
        <div class="container">
            <h2 v-if="data.fields?.block_title" class="section__title section__title--color--black">
                {{ data.fields.block_title }}
            </h2>

            <div class="section__content">
                <div class="building-progress__row-wrapper">
                    <AppSelect
                        ref="selectRef"
                        :options="years"
                        :label="data.fields?.select_label"
                        :niceSelectData="{
                            searchable: false,
                        }"
                        v-model="year"
                    />

                    <div class="building-progress__sliders-nav-buttons">
                        <AppSliderButton
                            :data-slider-id="sliderId"
                            :is-prev="true"
                            class="building-progress__navigation-button"
                        />

                        <AppSliderButton
                            :data-slider-id="sliderId"
                            class="building-progress__navigation-button"
                        />
                    </div>
                </div>

                <div class="building-progress__slider">
                    <Swiper
                        :modules="[Pagination, Navigation]"
                        :spaceBetween="25"
                        :breakpoints="{
                            0: {
                                slidesPerView: 1.2,
                                slidesOffsetAfter: 16,
                                slidesOffsetBefore: 16,
                            },
                            576: {
                                slidesPerView: 1.6,
                                slidesOffsetAfter: 0,
                                slidesOffsetBefore: 0,
                            },
                            768: {
                                slidesPerView: 1.6,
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
                        :navigation="{
                            prevEl: `.swiper-button-prev[data-slider-id='${sliderId}']`,
                            nextEl: `.swiper-button-next[data-slider-id='${sliderId}']`,
                        }"
                        :pagination="{
                            el: `.swiper-pagination[data-slider-id='${sliderId}']`,
                            dynamicBullets: true,
                        }"
                    >
                        <SwiperSlide v-for="(month, index) in months" :key="index">
                            <button
                                class="building-progress-slide"
                                type="button"
                                @click="
                                    menu?.open({
                                        year: year,
                                        month: month.month,
                                    })
                                "
                            >
                                <span class="building-progress-slide__preview-wrapper">
                                    <img
                                        class="building-progress-slide__preview"
                                        :src="month.photos?.[0]?.resizes?.['991']"
                                        loading="lazy"
                                        alt="#"
                                        width="425"
                                        height="260"
                                    />
                                </span>

                                <span class="building-progress-slide__row-wrapper">
                                    <span class="title-h4">
                                        {{ month.month }}
                                    </span>

                                    <span class="building-progress-slide__photo-amount">
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            width="18"
                                            height="18"
                                            viewBox="0 0 18 18"
                                            fill="none"
                                        >
                                            <mask
                                                id="mask0_1467_579"
                                                style="mask-type: luminance"
                                                maskUnits="userSpaceOnUse"
                                                x="0"
                                                y="0"
                                                width="18"
                                                height="18"
                                            >
                                                <path d="M0 0H18V18H0V0Z" fill="white" />
                                            </mask>
                                            <g mask="url(#mask0_1467_579)">
                                                <path
                                                    d="M4.56152 6.40495C4.56152 6.03117 4.71956 5.67269 5.00086 5.40839C5.28217 5.14409 5.6637 4.99561 6.06152 4.99561C6.45935 4.99561 6.84088 5.14409 7.12218 5.40839C7.40349 5.67269 7.56152 6.03117 7.56152 6.40495C7.56152 6.77873 7.40349 7.1372 7.12218 7.4015C6.84088 7.6658 6.45935 7.81429 6.06152 7.81429C5.6637 7.81429 5.28217 7.6658 5.00086 7.4015C4.71956 7.1372 4.56152 6.77873 4.56152 6.40495Z"
                                                    fill="#9E9E9E"
                                                />
                                                <path
                                                    fill-rule="evenodd"
                                                    clip-rule="evenodd"
                                                    d="M1.00049 4.99509C1.00049 4.20081 1.33631 3.43906 1.93409 2.87742C2.53186 2.31577 3.34261 2.00024 4.18799 2.00024H13.938C14.7834 2.00024 15.5941 2.31577 16.1919 2.87742C16.7897 3.43906 17.1255 4.20081 17.1255 4.99509V12.7465C17.1255 13.5408 16.7897 14.3025 16.1919 14.8641C15.5941 15.4258 14.7834 15.7413 13.938 15.7413H4.18799C3.34261 15.7413 2.53186 15.4258 1.93409 14.8641C1.33631 14.3025 1.00049 13.5408 1.00049 12.7465V4.99509ZM4.18799 3.05725C3.64098 3.05725 3.11637 3.26141 2.72958 3.62483C2.34279 3.98825 2.12549 4.48115 2.12549 4.99509V11.8233L4.11974 9.94893C4.27644 9.8017 4.46247 9.68491 4.66721 9.60523C4.87194 9.52555 5.09138 9.48453 5.31299 9.48453C5.5346 9.48453 5.75403 9.52555 5.95877 9.60523C6.16351 9.68491 6.34954 9.8017 6.50624 9.94893L7.93799 11.2948L11.6197 7.83491C11.7764 7.68768 11.9625 7.5709 12.1672 7.49121C12.3719 7.41153 12.5914 7.37052 12.813 7.37052C13.0346 7.37052 13.254 7.41153 13.4588 7.49121C13.6635 7.5709 13.8495 7.68768 14.0062 7.83491L16.0005 9.70934V4.99509C16.0005 4.74061 15.9471 4.48862 15.8435 4.25351C15.7398 4.0184 15.5879 3.80478 15.3964 3.62483C15.2049 3.44489 14.9775 3.30215 14.7273 3.20476C14.477 3.10737 14.2088 3.05725 13.938 3.05725H4.18799Z"
                                                    fill="#9E9E9E"
                                                />
                                            </g>
                                        </svg>
                                        {{ `${month.photos?.length} фото` }}
                                    </span>
                                </span>
                            </button>
                        </SwiperSlide>
                    </Swiper>

                    <div class="building-progress__pagination">
                        <AppSliderPagination theme="dark" :data-slider-id="sliderId" />
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
