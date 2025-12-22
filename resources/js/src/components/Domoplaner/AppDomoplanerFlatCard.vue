<script setup lang="ts">
import AppButton from '@/components/AppButton.vue';
import { useMediaQuery } from '@vueuse/core';
import { A11y, EffectFade, Pagination } from 'swiper/modules';
import { Swiper, SwiperSlide } from 'swiper/vue';
import { formatPrice, getModalData, setButtonColors } from '@/utils/helpers';
import { computed, ref, inject, useId } from 'vue';
import { Fancybox } from '@fancyapps/ui';

const props = defineProps<{
    flat?: Object;
    defaultModalData?: Object;
    settingsData?: Object;
    fields?: Object;
}>();

const isTouchDevice = useMediaQuery('(pointer: coarse)');
const flatName = `${props?.flat?.rooms}-комнатная №${props?.flat?.number}`;
const flatCardSliderHoverRef = ref<HTMLInputElement>();

const price = computed(() => {
    if (!props?.flat?.price) return null;

    return [
        props?.settingsData?.price_prefix,
        formatPrice(props.flat.price),
        props?.settingsData?.price_postfix,
    ].join(' ');
});

const modalMenu = inject('modal_menu', null);

function onSwiper(swiper: Object) {
    flatCardSliderHoverRef?.value?.addEventListener('mouseover', ({ target }) => {
        const pageNumber = target?.dataset.pageNumber;
        if (!pageNumber) return;

        swiper.slideTo(pageNumber);
    });
}

const originalImages = computed(() => {
    if (!props?.flat?.images) return [];

    const images = props?.flat?.images.map((item: Object) => {
        return { src: item.src };
    });

    images.push({ src: `#sectionImage_${props?.flat?.id}`, type: 'inline' });

    return images;
});

function onSlideClick(e: Event | null) {
    if (originalImages.value.length === 0) return;

    Fancybox.show(originalImages.value, {
        startIndex: e?.currentTarget?.dataset?.pageNumber,
        autoFocus: false,
    });
}

function convertLeafletToSvgPath(leafletPath: string, maxY: number): string {
    const points = leafletPath.trim().split(/\s+/);
    const svgPath: string[] = [];

    points.forEach((point, index) => {
        const [latStr, lngStr] = point.split(',');

        const lat = parseFloat(latStr);
        const lng = parseFloat(lngStr);

        const x = lng;
        const y = maxY - lat;

        const command = index === 0 ? 'M' : 'L';
        svgPath.push(`${command}${x},${y}`);
    });

    svgPath.push('Z');

    return svgPath.join('');
}

const modalData = {
    ...props?.defaultModalData,
    ...{ flat: flatName },
};
</script>

<template>
    <div class="flat-card" :style="{ '--accent-color': fields?.main_color }" :id="flat?.id">
        <div v-if="flat?.status === 1" class="flat-card__tag-tiles">
            <ul class="flat-card__tag-tiles-list">
                <li class="flat-card__tag-tiles-el flat-card__tag-tiles-el--theme--accent">
                    Забронировано
                </li>
            </ul>
        </div>

        <div class="flat-card__slider">
            <Swiper
                :modules="[Pagination, A11y, EffectFade]"
                :pagination="{
                    el: `.swiper-pagination[data-slider-id='${flat?.id}']`,
                }"
                effect="fade"
                :fadeEffect="{
                    crossFade: true,
                }"
                @swiper="onSwiper"
                class="flat-card__images"
            >
                <SwiperSlide v-for="(item, index) in flat.images" :key="index">
                    <div
                        class="flat-card__image-wrapper"
                        @click="onSlideClick"
                        :data-page-number="index"
                    >
                        <img
                            class="flat-card__image"
                            :src="item?.src"
                            alt="#"
                            loading="lazy"
                            width="170"
                            height="280"
                        />
                    </div>
                </SwiperSlide>

                <SwiperSlide>
                    <div
                        class="flat-card__image-wrapper"
                        @click="onSlideClick"
                        :data-page-number="flat.images.length"
                    >
                        <svg
                            class="flat-card__image"
                            :viewBox="`0 0 ${flat?.section_info?.width} ${flat?.section_info?.height}`"
                        >
                            <image :href="flat?.section_info?.src"></image>
                            <path
                                :d="
                                    convertLeafletToSvgPath(
                                        flat?.section_info?.path,
                                        flat?.section_info?.height
                                    )
                                "
                            ></path>
                        </svg>

                        <svg
                            style="display: none"
                            :id="`sectionImage_${flat?.id}`"
                            :viewBox="`0 0 ${flat?.section_info?.width} ${flat?.section_info?.height}`"
                        >
                            <image :href="flat?.section_info?.src"></image>
                            <path
                                :d="
                                    convertLeafletToSvgPath(
                                        flat?.section_info?.path,
                                        flat?.section_info?.height
                                    )
                                "
                            ></path>
                        </svg>
                    </div>
                </SwiperSlide>

                <div
                    :data-slider-id="flat?.id"
                    class="swiper-pagination flat-card__pagination"
                ></div>
            </Swiper>

            <div
                v-show="!isTouchDevice"
                class="flat-card__slider-hover"
                ref="flatCardSliderHoverRef"
            >
                <div
                    @click="onSlideClick"
                    v-for="i in flat.images.length + 1"
                    :key="i - 1"
                    class="flat-card__slider-hover-page"
                    :data-page-number="i - 1"
                ></div>
            </div>
        </div>

        <div class="flat-card__content-part-wrapper">
            <p class="flat-card__name">
                {{ flatName }}
            </p>

            <ul class="flat-card__characteristics">
                <li class="flat-card__characteristic">
                    <span class="flat-card__characteristic-value">
                        {{ `Площадь: ${flat?.area} м²` }}
                    </span>
                </li>

                <li class="flat-card__characteristic">
                    <span class="flat-card__characteristic-value">
                        {{ `Этаж: ${flat?.floor}` }}
                    </span>
                </li>
            </ul>
        </div>

        <span class="flat-card__price">
            {{ price }}
        </span>

        <AppButton
            class="flat-card__open-modal-btn"
            :label="fields?.modal_action_button_label"
            :colors="setButtonColors('open_modal', fields)"
            @click="modalMenu?.open(modalData)"
        />
    </div>
</template>
