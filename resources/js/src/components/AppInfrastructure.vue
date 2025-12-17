<script lang="ts" setup>

import { FreeMode } from 'swiper/modules';
import { Swiper, SwiperSlide } from 'swiper/vue';
import { computed, ref, toRaw } from 'vue';

import {
    YandexMap,
    YandexMapDefaultFeaturesLayer,
    YandexMapDefaultSchemeLayer,
    YandexMapMarker,
} from 'vue-yandex-maps';

const props = defineProps({
    data: Object,
});

const activeTabIndex = ref(0);
const geoTagsAmpunt = computed(() => {
    let amount = 0;

    props?.data?.groups?.forEach((group: Object) => {
        amount += toRaw(group.geotags).length;
    });

    return amount;
});
const handleTagTileClick = (index: number) => activeTabIndex.value = index;

/*=---*/

const mapSettings = {
    location: {
        center: [30.427888, 59.840500],
        zoom: 16,
    },
};
if (window.innerWidth > 1100) {
    mapSettings.behaviors = ['pinchZoom', 'dblClick', 'oneFingerZoom'];
    mapSettings.location.center = [30.427888, 59.839457];
}
const mapMarkerSettings = {
    coordinates: [30.427888, 59.839457],
};
</script>

<template>

    <section
        id="infrastructure"
        :class="{ 'main-content__has-bottom-offset': data?.fields?.block_bottom_margin }"
        :style="{ order: data?.order }"
        class="infrastructure section"
    >
        <div class="container">
            <h2 v-if="data?.fields?.block_title" class="section__title section__title--color--black">
                {{ data.fields.block_title }}
            </h2>
        </div>

        <div class="section__content infrastructure__wrapper">
            <yandex-map
                :settings="mapSettings"
                height="500px"
                width="100%"
            >
                <yandex-map-default-scheme-layer />
                <yandex-map-default-features-layer />
                <yandex-map-marker :settings="mapMarkerSettings">
                    <div class="contacts__map__marker">
                        <svg fill="none" height="107" viewBox="0 0 92 107" width="92"
                             xmlns="http://www.w3.org/2000/svg">
                            <g filter="url(#map-icon)">
                                <path clip-rule="evenodd"
                                      d="M21.959 16.9736C28.3352 10.5876 36.9831 7 46.0004 7C55.0176 7 63.6656 10.5876 70.0417 16.9736C76.4179 23.3596 80 32.0209 80 41.0521C80 50.0832 76.4179 58.7445 70.0417 65.1305L46.0004 89.209L21.959 65.1305C18.8016 61.9686 16.297 58.2148 14.5883 54.0834C12.8795 49.952 12 45.5239 12 41.0521C12 36.5802 12.8795 32.1522 14.5883 28.0208C16.297 23.8894 18.8016 20.1355 21.959 16.9736Z"
                                      fill="#2E574F"
                                      fill-rule="evenodd" />
                            </g>
                            <path clip-rule="evenodd"
                                  d="M49.5147 42.5463C48.2784 42.5463 47.2525 41.9516 47.1736 41.4603C47.1736 40.4259 49.0412 40.6587 49.6726 40.7362C53.7235 41.4603 63.8244 43.3221 65.692 38.7968C66.1611 37.3067 66.0927 35.7032 65.4984 34.2569C64.9042 32.8106 63.8205 31.6102 62.4303 30.8583C61.8775 30.5124 61.2556 30.2873 60.6066 30.198C59.9577 30.1088 59.2968 30.1576 58.6687 30.3411C56.3413 30.9717 54.1732 32.0726 52.303 33.5734C50.8562 34.7421 49.55 36.0695 48.4099 37.5298C49.5528 35.8302 50.9343 34.2981 52.5134 32.9787C53.8815 31.7403 55.4566 30.7431 57.1693 30.0308C57.4247 29.9239 57.6442 29.7482 57.8024 29.5241C57.9606 29.2999 58.0512 29.0363 58.0637 28.7637C58.1298 27.863 57.9985 26.9587 57.6786 26.1122C57.3586 25.2656 56.8575 24.4964 56.2092 23.8566C55.5608 23.2168 54.7803 22.7212 53.9203 22.4035C53.0604 22.0857 52.1411 21.9531 51.2245 22.0147C44.7273 23.1266 45.569 33.832 46.516 38.2538C46.516 39.0554 46.1214 39.4433 45.7006 39.5209C41.4655 40.4518 48.936 24.0316 41.1762 23.2817C40.2287 23.2243 39.2793 23.3607 38.3881 23.6823C37.4969 24.0039 36.6832 24.5036 35.9985 25.15C35.3137 25.7964 34.7728 26.5754 34.4099 27.4378C34.0469 28.3001 33.8699 29.2271 33.8898 30.1601C33.8898 31.5306 34.4422 31.7633 35.6259 32.3581C36.3682 32.7359 37.0804 33.1681 37.7566 33.651C39.4187 34.7617 40.8923 36.1231 42.1232 37.6849C40.8964 36.3725 39.499 35.2248 37.967 34.2716C36.7158 33.5136 35.3947 32.8729 34.0214 32.3581C33.4635 32.0673 32.8122 32.0023 32.2063 32.1771C28.6289 32.9787 25.1567 36.1851 26.1826 39.9605C27.4978 44.9512 34.9157 42.5463 38.3353 41.5379C39.8061 41.1529 41.3135 40.9189 42.8334 40.8397C43.3332 40.8397 43.7277 41.2017 43.7277 41.4344C43.7277 41.6671 42.8334 42.3136 41.6234 42.4946C37.1516 43.1152 29.9442 42.9342 28.1554 48.3645C27.8569 49.0438 27.7303 49.7841 27.7866 50.522C27.8429 51.26 28.0803 51.9735 28.4786 52.6014C28.8768 53.2293 29.424 53.753 30.0733 54.1275C30.7225 54.5019 31.4545 54.7161 32.2063 54.7515H32.3642C32.5483 54.7515 32.6798 54.2861 32.7324 54.1309C33.5423 52.1462 34.6604 50.2969 36.0468 48.6489C37.3523 47.0609 38.8852 45.6673 40.5975 44.5116C39.14 45.6297 37.832 46.9242 36.7044 48.3645C35.3474 49.9785 34.3122 51.8295 33.6531 53.8206C33.6531 53.8206 33.6531 53.8206 33.6531 53.9758C33.5975 54.3358 33.5975 54.7019 33.6531 55.0618C34.5474 61.3196 41.5445 62.1988 43.7277 56.1996C45.0693 52.3467 43.0701 48.8041 43.2542 44.977C43.2313 44.5318 43.3258 44.0884 43.5286 43.6897C43.7314 43.2909 44.0356 42.9505 44.4116 42.7015C44.7536 42.7015 45.0956 43.3479 45.0956 44.434C46.0951 52.1916 45.3849 58.5269 39.6505 63.44C39.4401 63.621 39.0192 63.621 38.8351 63.7762C38.651 63.9313 39.2823 65.8707 40.2818 66C40.6238 66 41.0447 65.7414 41.4392 65.1725C47.1736 57.8029 46.7001 53.7172 45.8321 45.0546C45.8321 44.615 45.8321 43.0376 46.4371 42.9084C48.0417 42.598 45.1482 54.5964 48.6993 58.4235C52.2504 62.2505 58.8002 59.2768 58.9054 53.8465C58.9105 53.5603 58.8475 53.277 58.7213 53.019C57.8324 51.6388 56.8295 50.3328 55.7226 49.1144C54.1023 47.3608 52.2641 45.8144 50.2513 44.5116C52.5751 45.8245 54.6927 47.462 56.538 49.373C57.5382 50.4441 58.4694 51.5754 59.3263 52.7604C59.4132 52.927 59.5519 53.062 59.7222 53.1457C59.8925 53.2294 60.0856 53.2575 60.2733 53.2259H60.4048C66.5864 51.9847 67.1914 44.3823 61.6674 43.4772C57.0115 42.7015 52.1452 42.9342 49.5147 42.5463Z"
                                  fill="white"
                                  fill-rule="evenodd" />
                            <defs>
                                <filter id="map-icon" color-interpolation-filters="sRGB" filterUnits="userSpaceOnUse"
                                        height="106.209" width="92"
                                        x="0" y="0">
                                    <feFlood flood-opacity="0" result="BackgroundImageFix" />
                                    <feColorMatrix in="SourceAlpha" type="matrix"
                                                   values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" />
                                    <feOffset dy="5" />
                                    <feGaussianBlur stdDeviation="6" />
                                    <feColorMatrix type="matrix"
                                                   values="0 0 0 0 0.180392 0 0 0 0 0.341176 0 0 0 0 0.309804 0 0 0 0.4 0" />
                                    <feBlend in2="BackgroundImageFix" mode="normal" result="effect1_dropShadow" />
                                    <feBlend in="SourceGraphic" in2="effect1_dropShadow" mode="normal" result="shape" />
                                </filter>
                            </defs>
                        </svg>
                    </div>
                </yandex-map-marker>
            </yandex-map>

            <div id="infrastructure-map" class="infrastructure__yandex-maps yandex-maps"></div>

            <div class="infrastructure__tag-tiles tag-tiles">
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
                        v-if="data?.groups?.length > 1"
                        class="tag-tiles__el"
                    >
                        <button
                            :class="{'tag-tiles__button--active': activeTabIndex === 0}"
                            :style="{
                                '--default-background-color': data?.fields?.common_label_background_color,
                                '--active-background-color': data?.fields?.common_label_background_hover_color,
                            }"
                            class="tag-tiles__button"
                            data-geo-points-group-id="all"
                            type="button"
                            @click="handleTagTileClick(0)"
                        >
                            {{ `Все (${geoTagsAmpunt})` }}
                        </button>
                    </SwiperSlide>

                    <SwiperSlide
                        v-for="(item, index) in data.groups"
                        class="tag-tiles__el"
                    >
                        <button
                            :class="{'tag-tiles__button--active': activeTabIndex === (data?.groups?.length > 1 ? index + 1 : index)}"
                            :data-geo-points-group-id="item.name"
                            :style="{
                                '--default-background-color': item.label_bg_color ?? data?.fields?.common_label_background_color,
                                '--active-background-color': item.label_bg_hover_color ?? data?.fields?.common_label_background_hover_color,
                                 order: item?.order
                            }"
                            class="tag-tiles__button"
                            type="button"
                            @click="handleTagTileClick(data?.groups?.length > 1 ? index + 1 : index)"
                        >
                             <span :style="{'background-image': `url(${item.label_icon})`}"
                                   class="tag-tiles__icon">
                            </span>
                            {{ `${item.name} (${item.geotags?.length})` }}
                        </button>
                    </SwiperSlide>
                </Swiper>
            </div>
        </div>

    </section>
</template>
