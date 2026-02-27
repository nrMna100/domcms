<script lang="ts" setup>
import { get_current_location, getModalData, setButtonColors } from '@/utils/helpers';
import { inject, ref } from 'vue';
import AppButton from '@/components/AppButton.vue';
import AppApartmentTagTiles from '@/components/AppApartmentTagTiles.vue';
import AppApartmentPrice from '@/components/AppApartmentPrice.vue';
import { Swiper, SwiperSlide } from 'swiper/vue';
import { EffectFade, FreeMode, Thumbs } from 'swiper/modules';
import AppContactIcon from '@/components/AppContactIcon.vue';
import { onClickOutside } from '@vueuse/core';
import { Fancybox } from '@fancyapps/ui';

const props = defineProps<{
    apartment?: Object;
    apartments?: Object;
    settingsData?: Object;
    hasBottomOffset?: boolean;
    headerData?: Object;
    flatName?: string;
}>();

const modalMenu = inject('modal_menu', null);

const socialsAreVisible = ref(false);
const socialsWrapper = ref(null);
const thumbsSwiper = ref(null);
const mainSwiper = ref(null);
const mainSliderActiveIndex = ref(0);

const modalData = {
    ...getModalData('apartment_modal', props?.settingsData),
    ...{ flat: props?.flatName },
};
onClickOutside(socialsWrapper, () => {
    socialsAreVisible.value = false;
});

function onSlideClick(index: number = 0) {
    const images: any[] = [];

    props?.apartment?.media?.forEach((item: Object) => {
        images.push({ src: item.original });
    });

    if (images.length === 0) return;

    Fancybox.show(images, {
        startIndex: index,
        autoFocus: false,
    });
}

const toggleSocialsVisibility = () => (socialsAreVisible.value = !socialsAreVisible.value);
const callPrint = () => print();

const setMainSwiper = (swiper) => (mainSwiper.value = swiper);
const setThumbsSwiper = (swiper) => (thumbsSwiper.value = swiper);
const changeActiveIndex = (swiper) => (mainSliderActiveIndex.value = swiper.activeIndex);
</script>

<template>
    <section
        :class="{ 'main-content__has-bottom-offset': hasBottomOffset }"
        class="apartment-screen section"
    >
        <div class="container apartment-screen__container">
            <div class="apartment-screen__slider-wrapper">
                <div v-if="apartment?.media?.length > 0" class="apartment-screen-slider">
                    <Swiper
                        @slide-change="changeActiveIndex"
                        @swiper="setMainSwiper"
                        :modules="[EffectFade, Thumbs]"
                        :thumbs="{ swiper: thumbsSwiper }"
                        :fadeEffect="{ crossFade: true }"
                        effect="fade"
                    >
                        <SwiperSlide
                            v-for="(image, index) in apartment.media"
                            :key="index"
                            class="apartment-screen-slider__slide"
                        >
                            <picture
                                class="apartment-screen-slider__slide-picture"
                                @click="onSlideClick(Number(index))"
                            >
                                <source
                                    :srcset="image?.resizes?.['400']?.original"
                                    media="(max-width: 546px)"
                                />
                                <source
                                    :srcset="image?.resizes?.['400']?.webp"
                                    media="(max-width: 546px)"
                                    type="image/webp"
                                />

                                <source :srcset="image?.webp" type="image/webp" />
                                <img
                                    :src="image?.original"
                                    alt=""
                                    class="apartment-screen-slider__slide-image"
                                    loading="lazy"
                                    width="350"
                                    height="350"
                                />
                            </picture>
                        </SwiperSlide>
                    </Swiper>

                    <div class="apartment-screen__buttons-group">
                        <button class="apartment-screen-button" type="button" @click="callPrint">
                            <svg
                                class="apartment-screen-button__icon"
                                width="24"
                                height="24"
                                viewBox="0 0 24 24"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg"
                            >
                                <path
                                    d="M6 18H4C3.46957 18 2.96086 17.7893 2.58579 17.4142C2.21071 17.0391 2 16.5304 2 16V11C2 10.4696 2.21071 9.96086 2.58579 9.58579C2.96086 9.21071 3.46957 9 4 9H20C20.5304 9 21.0391 9.21071 21.4142 9.58579C21.7893 9.96086 22 10.4696 22 11V16C22 16.5304 21.7893 17.0391 21.4142 17.4142C21.0391 17.7893 20.5304 18 20 18H18M6 9V3C6 2.73478 6.10536 2.48043 6.29289 2.29289C6.48043 2.10536 6.73478 2 7 2H17C17.2652 2 17.5196 2.10536 17.7071 2.29289C17.8946 2.48043 18 2.73478 18 3V9M7 14H17C17.5523 14 18 14.4477 18 15V21C18 21.5523 17.5523 22 17 22H7C6.44772 22 6 21.5523 6 21V15C6 14.4477 6.44772 14 7 14Z"
                                    stroke="#FF563A"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                        </button>

                        <div class="apartment-screen__socials-wrapper" ref="socialsWrapper">
                            <button
                                class="apartment-screen-button"
                                type="button"
                                @click.stop="toggleSocialsVisibility"
                            >
                                <svg
                                    class="apartment-screen-button__icon"
                                    width="24"
                                    height="24"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    xmlns="http://www.w3.org/2000/svg"
                                >
                                    <path
                                        d="M15 14L20 9M20 9L15 4M20 9H8C6.93913 9 5.92172 9.42143 5.17157 10.1716C4.42143 10.9217 4 11.9391 4 13V20"
                                        stroke="#FF563A"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />
                                </svg>
                            </button>

                            <div v-show="socialsAreVisible" class="apartment-screen__socials">
                                <AppContactIcon
                                    v-if="headerData?.contacts?.whatsapp_url"
                                    target="_blank"
                                    :backgroundColor="headerData!.contacts!.whatsapp_icon_bg"
                                    :href="`https://wa.me/?text=${flatName} - ${get_current_location()}`"
                                    :icon="headerData!.contacts!.whatsapp_icon"
                                ></AppContactIcon>

                                <AppContactIcon
                                    v-if="headerData?.contacts?.telegram_url"
                                    target="_blank"
                                    :backgroundColor="headerData!.contacts!.telegram_icon_bg"
                                    :href="`https://t.me/share/url?url=${get_current_location()}&text=${flatName}`"
                                    :icon="headerData!.contacts!.telegram_icon"
                                ></AppContactIcon>
                            </div>
                        </div>
                    </div>
                </div>

                <div
                    v-if="apartment?.media?.length > 1"
                    class="apartment-screen__tag-tiles tag-tiles"
                >
                    <Swiper
                        :freeMode="true"
                        watch-slides-progress
                        @swiper="setThumbsSwiper"
                        :modules="[FreeMode, Thumbs]"
                        :observeParents="true"
                        :observer="true"
                        :spaceBetween="5"
                        focusableElements="input, select, option, textarea, video, label"
                        slidesPerView="auto"
                    >
                        <SwiperSlide
                            class="tag-tiles__el"
                            v-if="settingsData?.main_screen_apartment_plan_label"
                        >
                            <button
                                class="tag-tiles__button"
                                :class="{
                                    'tag-tiles__button--active': mainSliderActiveIndex === 0,
                                }"
                                :disabled="mainSliderActiveIndex === 0"
                                :style="{
                                    '--default-background-color':
                                        settingsData?.main_screen_apartment_label_background_color,
                                    '--active-background-color':
                                        settingsData?.main_screen_apartment_label_background_hover_color,
                                }"
                                type="button"
                            >
                                {{ settingsData.main_screen_apartment_plan_label }}
                            </button>
                        </SwiperSlide>

                        <SwiperSlide
                            class="tag-tiles__el"
                            v-if="settingsData?.main_screen_apartment_floor_plan_label"
                        >
                            <button
                                class="tag-tiles__button"
                                :class="{
                                    'tag-tiles__button--active': mainSliderActiveIndex === 1,
                                }"
                                :disabled="mainSliderActiveIndex === 1"
                                type="button"
                                :style="{
                                    '--default-background-color':
                                        settingsData?.main_screen_apartment_label_background_color,
                                    '--active-background-color':
                                        settingsData?.main_screen_apartment_label_background_hover_color,
                                }"
                            >
                                {{ settingsData.main_screen_apartment_floor_plan_label }}
                            </button>
                        </SwiperSlide>
                    </Swiper>
                </div>
            </div>

            <div class="apartment-screen__content">
                <AppApartmentTagTiles :apartment="apartment" />

                <h1
                    class="title-h3 section__title section__title--color--black apartment-screen__title"
                >
                    {{ flatName }}
                </h1>

                <div class="apartment-screen__descr-wrapper">
                    <div v-if="apartment?.building" class="apartment-screen__descr-el">
                        <p class="text apartment-screen__descr-el-name">Дом</p>

                        <strong class="text">
                            {{ apartment.building }}
                        </strong>
                    </div>

                    <div v-if="apartment?.area" class="apartment-screen__descr-el">
                        <p class="text apartment-screen__descr-el-name">Площадь</p>

                        <strong class="text"> {{ apartment.area }}м² </strong>
                    </div>

                    <div
                        v-if="apartment?.building_floors && apartment?.floor"
                        class="apartment-screen__descr-el"
                    >
                        <p class="text apartment-screen__descr-el-name">Этаж</p>

                        <strong class="text">
                            {{ `${apartment.floor}/${apartment.building_floors}` }}
                        </strong>
                    </div>

                    <div v-if="apartment?.entrance" class="apartment-screen__descr-el">
                        <p class="text apartment-screen__descr-el-name">Подъезд</p>

                        <strong class="text">
                            {{ apartment.entrance }}
                        </strong>
                    </div>

                    <div v-if="apartment?.finishing_type" class="apartment-screen__descr-el">
                        <p class="text apartment-screen__descr-el-name">Отделка</p>

                        <strong class="text">
                            {{ apartment.finishing_type }}
                        </strong>
                    </div>
                </div>

                <div class="apartment-screen__descr-el apartment-screen__price-block">
                    <p class="text">Стоимость</p>

                    <AppApartmentPrice
                        :apartment="apartment"
                        :settingsData="settingsData"
                        class="apartment-screen__apartment-price"
                    />
                </div>

                <div v-if="apartment?.tags?.length > 0" class="apartment-screen__tags-wrapper">
                    <ul class="apartment-screen__tags">
                        <li
                            v-for="(tag, key) in apartment.tags"
                            :key="key"
                            class="apartment-screen__tag"
                        >
                            {{ tag.name }}
                        </li>
                    </ul>
                </div>

                <AppButton
                    :colors="setButtonColors('apartment_open_modal_button', settingsData)"
                    :label="settingsData?.apartment_open_modal_button_label"
                    class="apartment-screen__open-modal-btn"
                    @click="modalMenu?.open(modalData)"
                />
            </div>

            <div
                v-if="apartment?.description"
                class="html-redactor apartment-screen__descr"
                v-html="apartment.description"
            ></div>
        </div>
    </section>
</template>
