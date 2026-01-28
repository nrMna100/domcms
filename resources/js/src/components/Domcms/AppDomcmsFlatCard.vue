<script lang="ts" setup>
import AppButton from '@/components/AppButton.vue';
import { useMediaQuery } from '@vueuse/core';
import { A11y, EffectFade, Pagination } from 'swiper/modules';
import { Swiper, SwiperSlide } from 'swiper/vue';
import { formatNumberRanges, setButtonColors } from '@/utils/helpers';
import { computed, onMounted, ref } from 'vue';
import { Fancybox } from '@fancyapps/ui';
import tippy from 'tippy.js';
import AppApartmentTagTiles from '@/components/AppApartmentTagTiles.vue';
import AppApartmentPrice from '@/components/AppApartmentPrice.vue';

const props = defineProps<{
    flat?: Object;
    buildings?: Array<Number>;
    settingsData?: Object;
    fields?: Object;
}>();

const isTouchDevice = useMediaQuery('(pointer: coarse)');
const flatCardSliderHoverRef = ref<HTMLInputElement>();
const tagWithHiddenTagsRef = ref<HTMLInputElement>();

const maxVisibleTags = 4;

const visibleTags = props?.flat?.tags?.slice(0, maxVisibleTags);
const hiddenTags = props?.flat?.tags?.slice(maxVisibleTags);

const originalImages = computed(() => {
    if (!props?.flat?.media) return [];

    return props?.flat?.media.map((item: Object) => {
        return {
            src: item.original,
        };
    });
});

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

onMounted(() => {
    initTippy();
});
</script>

<template>
    <div :id="flat?.id" :style="{ '--accent-color': fields?.main_color }" class="flat-card">
        <div v-if="flat?.is_promotional || flat?.labels?.length > 0" class="flat-card__tag-tiles">
            <AppApartmentTagTiles :apartment="flat" />
        </div>

        <div v-if="flat?.media?.length > 0" class="flat-card__slider">
            <Swiper
                :fadeEffect="{
                    crossFade: true,
                }"
                :modules="[Pagination, A11y, EffectFade]"
                :pagination="{
                    el: `.swiper-pagination[data-slider-id='${flat?.id}']`,
                }"
                class="flat-card__images"
                effect="fade"
                @swiper="onSwiper"
            >
                <SwiperSlide v-for="(item, index) in flat.media" :key="index">
                    <div
                        :data-page-number="index"
                        class="flat-card__image-wrapper"
                        @click="onSlideClick"
                    >
                        <picture v-if="item.webp">
                            <source :srcset="item.resizes?.['400']?.webp" type="image/webp" />
                            <img
                                :src="item.resizes?.['400']?.original"
                                alt="#"
                                class="flat-card__image"
                                height="280"
                                loading="lazy"
                                width="170"
                            />
                        </picture>

                        <img
                            v-else
                            :src="item?.original"
                            alt="#"
                            class="flat-card__image"
                            height="280"
                            loading="lazy"
                            width="170"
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
                ref="flatCardSliderHoverRef"
                class="flat-card__slider-hover"
            >
                <div
                    v-for="i in flat.media.length"
                    :key="i - 1"
                    :data-page-number="i - 1"
                    class="flat-card__slider-hover-page"
                    @click="onSlideClick"
                ></div>
            </div>
        </div>

        <div class="flat-card__content-part-wrapper">
            <p v-if="flat?.name" class="title-h4">
                {{ flat.name }}
            </p>

            <ul class="flat-card__characteristics">
                <li v-if="buildings?.length > 1" class="flat-card__characteristic">
                    <span class="small-text">
                        {{ `Дом: ${flat.building}` }}
                    </span>
                </li>

                <li v-if="flat?.area" class="flat-card__characteristic">
                    <span class="small-text">
                        {{ `Площадь: ${flat.area} м²` }}
                    </span>
                </li>

                <li v-if="flat?.floors" class="flat-card__characteristic">
                    <span class="small-text">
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
                        ref="tagWithHiddenTagsRef"
                        class="flat-card__tag"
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

        <AppApartmentPrice :apartment="flat" :settingsData="settingsData" class="flat-card__apartment-price" />

        <AppButton
            :colors="setButtonColors('apartment_card_button', fields)"
            :isLink="true"
            :label="fields?.apartment_card_button_label"
            :linkData="{ href: '/apartment/' + flat?.id }"
            class="flat-card__open-modal-btn"
        />
    </div>
</template>
