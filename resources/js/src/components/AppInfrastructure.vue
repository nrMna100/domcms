<script lang="ts" setup>

import { FreeMode } from 'swiper/modules';
import { Swiper, SwiperSlide } from 'swiper/vue';
import { computed, ref, toRaw } from 'vue';

import {
    YandexMap,
    YandexMapDefaultFeaturesLayer,
    YandexMapDefaultSchemeLayer, YandexMapHint,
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
            <div class="infrastructure__yandex-maps yandex-maps">
                <yandex-map
                    :settings="{
                        location: {
                          center: [data?.fields?.map_center_latitude, data?.fields?.map_center_longitude],
                          zoom: data?.fields?.map_scale ?? 15,
                        },
                      }"
                >
                    <yandex-map-default-scheme-layer />
                    <yandex-map-default-features-layer />

                    <yandex-map-marker
                        :settings="{
                            coordinates: [data?.fields?.main_geotag_latitude, data?.fields?.main_geotag_longitude]
                    }">
                        <img
                            alt="Главная геометка"
                            class="yandex-maps__main-marker"
                            :src="data?.fields?.main_geotag_icon"
                        >
                    </yandex-map-marker>


                </yandex-map>
            </div>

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
