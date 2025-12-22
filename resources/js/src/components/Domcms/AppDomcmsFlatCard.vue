<script setup lang="ts">
import AppButton from '@/components/AppButton.vue';
import { useMediaQuery } from '@vueuse/core';
import { A11y, EffectFade, Pagination } from 'swiper/modules';
import { Swiper, SwiperSlide } from 'swiper/vue';
import {
    calculateDiscountedPrice,
    formatNumberRanges,
    formatPrice,
    getModalData,
    setButtonColors,
} from '@/utils/helpers';
import { computed, ref, onMounted, inject, useId } from 'vue';
import { Fancybox } from '@fancyapps/ui';
import tippy from 'tippy.js';

const props = defineProps<{
    flat?: Object;
    buildings?: Array<Number>;
    settingsData?: Object;
    fields?: Object;
    defaultModalData?: Object;
}>();

const isTouchDevice = useMediaQuery('(pointer: coarse)');
const flatCardSliderHoverRef = ref<HTMLInputElement>();
const tagWithHiddenTagsRef = ref<HTMLInputElement>();

const maxVisibleTags = 4;
const visibleTags = props?.flat?.tags.slice(0, maxVisibleTags);
const hiddenTags = props?.flat?.tags.slice(maxVisibleTags);

const newPrice = computed(() => {
    if (!props?.flat?.price) return null;

    return [
        props?.settingsData?.price_prefix,
        formatPrice(calculateDiscountedPrice(props.flat.price, props?.flat?.discount ?? 0)),
        props?.settingsData?.price_postfix,
    ].join(' ');
});

const oldPrice = computed(() => {
    if (!props?.flat?.price) return null;

    return [formatPrice(props.flat.price), props?.settingsData?.price_postfix].join(' ');
});

const originalImages = computed(() => {
    if (!props?.flat?.media) return [];

    return props?.flat?.media.map((item: Object) => {
        return {
            src: item.original,
        };
    });
});

const modalMenu = inject('modal_menu', null);

function onSwiper(swiper: Object) {
    flatCardSliderHoverRef?.value?.addEventListener('mouseover', ({ target }) => {
        const pageNumber = target?.dataset.pageNumber;
        if (!pageNumber) return;

        swiper.slideTo(pageNumber);
    });
}

function initTippy() {
    if (!tagWithHiddenTagsRef.value) return;

    tippy(tagWithHiddenTagsRef.value, {
        arrow: false,
        maxWidth: 180,
        allowHTML: true,
        interactive: true,
        placement: 'top-end',
        theme: 'light',
        content: tagWithHiddenTagsRef.value?.querySelector('div')?.innerHTML,
    });
}

function onSlideClick(e: Event | null) {
    if (originalImages.value.length === 0) return;

    Fancybox.show(originalImages.value, {
        startIndex: e?.currentTarget?.dataset?.pageNumber,
        autoFocus: false,
    });
}

const modalData = {
    ...props?.defaultModalData,
    ...{ flat: props?.flat?.name },
};

onMounted(() => {
    initTippy();
});
</script>

<template>
    <div class="flat-card" :style="{ '--accent-color': fields?.main_color }" :id="flat?.id">
        <div v-if="flat?.is_promotional || flat?.labels?.length > 0" class="flat-card__tag-tiles">
            <ul class="flat-card__tag-tiles-list">
                <li
                    v-if="flat?.is_promotional"
                    class="flat-card__tag-tiles-el flat-card__tag-tiles-el--theme--accent"
                >
                    Акция
                </li>

                <li
                    v-for="(item, index) in flat?.labels"
                    :key="index"
                    class="flat-card__tag-tiles-el"
                    :style="{
                        '--text-color': item.text_color,
                        '--background-color': item.bg_color,
                    }"
                >
                    {{ item.name }}
                </li>
            </ul>
        </div>

        <div v-if="flat?.media?.length > 0" class="flat-card__slider">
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
                <SwiperSlide v-for="(item, index) in flat.media" :key="index">
                    <div
                        class="flat-card__image-wrapper"
                        @click="onSlideClick"
                        :data-page-number="index"
                    >
                        <picture v-if="item.webp">
                            <source :srcset="item.resizes?.['400']?.webp" type="image/webp" />
                            <img
                                class="flat-card__image"
                                :src="item.resizes?.['400']?.original"
                                alt="#"
                                loading="lazy"
                                width="170"
                                height="280"
                            />
                        </picture>

                        <img
                            v-else
                            class="flat-card__image"
                            :src="item?.original"
                            alt="#"
                            loading="lazy"
                            width="170"
                            height="280"
                        />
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
                    v-for="i in flat.media.length"
                    :key="i - 1"
                    class="flat-card__slider-hover-page"
                    :data-page-number="i - 1"
                ></div>
            </div>
        </div>

        <div class="flat-card__content-part-wrapper">
            <p v-if="flat?.name" class="flat-card__name">
                {{ flat.name }}
            </p>

            <ul class="flat-card__characteristics">
                <li v-if="buildings?.length > 1" class="flat-card__characteristic">
                    <span class="flat-card__characteristic-value">
                        {{ `Дом: ${flat.building}` }}
                    </span>
                </li>

                <li v-if="flat?.area" class="flat-card__characteristic">
                    <span class="flat-card__characteristic-value">
                        {{ `Площадь: ${flat.area} м²` }}
                    </span>
                </li>

                <li v-if="flat?.floors" class="flat-card__characteristic">
                    <span class="flat-card__characteristic-value">
                        {{ `Этаж: ${formatNumberRanges(flat.floors)}` }}
                    </span>
                </li>
            </ul>

            <div v-if="flat?.tags?.length > 0" class="flat-card__tags-wrapper">
                <ul class="flat-card__tags">
                    <li
                        v-for="(visibleTag, visibleTagIndex) in visibleTags"
                        :key="visibleTagIndex"
                        class="flat-card__tag"
                    >
                        {{ visibleTag.name }}
                    </li>

                    <li
                        v-if="hiddenTags?.length > 0"
                        class="flat-card__tag"
                        ref="tagWithHiddenTagsRef"
                    >
                        {{ `+${hiddenTags.length}` }}

                        <div v-show="false">
                            <ul class="flat-card__tag-wrapper">
                                <li
                                    v-for="(hiddenTag, hiddenTagIndex) in hiddenTags"
                                    :key="hiddenTagIndex"
                                    class="flat-card__tag"
                                >
                                    {{ hiddenTag.name }}
                                </li>
                            </ul>
                        </div>
                    </li>
                </ul>
            </div>
        </div>

        <div v-if="flat?.discount" class="flat-card__price-wrapper">
            <span v-if="newPrice" class="flat-card__price">
                {{ newPrice }}
            </span>

            <del v-if="oldPrice" class="flat-card__old-price">
                {{ oldPrice }}
            </del>

            <span v-if="flat?.discount" class="flat-card__discount">
                {{ `${flat.discount}%` }}
            </span>
        </div>

        <span v-else v-if="newPrice" class="flat-card__price">
            {{ newPrice }}
        </span>

        <AppButton
            class="flat-card__open-modal-btn"
            :label="fields?.modal_action_button_label"
            :colors="setButtonColors('open_modal', fields)"
            @click="modalMenu?.open(modalData)"
        />
    </div>
</template>
