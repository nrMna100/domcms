<script lang="ts" setup>
import { FreeMode } from 'swiper/modules';
import { Swiper, SwiperSlide } from 'swiper/vue';
import { computed, ref, toRaw } from 'vue';
import {
    YandexMap,
    YandexMapControls,
    YandexMapDefaultFeaturesLayer,
    YandexMapDefaultSchemeLayer,
    YandexMapHint,
    YandexMapMarker,
    YandexMapZoomControl,
} from 'vue-yandex-maps';
import AppYandexMapPopup from '@/components/AppYandexMapPopup.vue';

const props = defineProps<{
    data: Object;
    hasBottomOffset?: boolean;
    order?: number;
}>();

const activeTabIndex = ref<null | number>(0);
const openedPopupName = ref<null | string>(null);

const geoTagsAmpunt = computed(() => {
    let amount = 0;

    props?.data?.groups?.forEach((group: Object) => {
        amount += toRaw(group.geotags).length;
    });

    return amount;
});
const handleTagTileClick = (index: number) => {
    activeTabIndex.value = index;
};
const handleMarkerClick = (name: string) => {
    openedPopupName.value = name;
};
const handleMarkerClosing = () => {
    openedPopupName.value = null;
};
</script>

<template>
    <section
        id="infrastructure"
        :class="{ 'main-content__has-bottom-offset': hasBottomOffset }"
        :style="{ order: order }"
        class="infrastructure section"
    >
        <div class="container">
            <h2
                v-if="data?.fields?.block_title"
                class="section__title section__title--color--black"
            >
                {{ data.fields.block_title }}
            </h2>
        </div>

        <div class="section__content infrastructure__wrapper">
            <div class="infrastructure__yandex-map">
                <YandexMap
                    :settings="{
                        behaviors: ['drag', 'dblClick'],
                        location: {
                            center: [
                                data?.fields?.map_center_longitude,
                                data?.fields?.map_center_latitude,
                            ],
                            zoom: data?.fields?.map_scale ?? 15,
                        },
                    }"
                >
                    <YandexMapDefaultSchemeLayer />
                    <YandexMapDefaultFeaturesLayer />
                    <YandexMapControls :settings="{ position: 'right' }">
                        <YandexMapZoomControl />
                    </YandexMapControls>

                    <YandexMapMarker
                        :settings="{
                            coordinates: [
                                data?.fields?.main_geotag_longitude,
                                data?.fields?.main_geotag_latitude,
                            ],
                            properties: {
                                hint: data?.fields?.main_geotag_name,
                            },
                            onClick: () => handleMarkerClick(data?.fields?.main_geotag_name),
                            zIndex: openedPopupName === data?.fields?.main_geotag_name ? 1 : 0,
                        }"
                    >
                        <img
                            :alt="data?.fields?.main_geotag_name"
                            class="yandex-map-marker yandex-map-marker--main"
                            :src="data?.fields?.main_geotag_icon"
                        />

                        <AppYandexMapPopup
                            v-if="openedPopupName === data?.fields?.main_geotag_name"
                            :handleMarkerClosing="handleMarkerClosing"
                            :name="data?.fields?.main_geotag_name"
                        />
                    </YandexMapMarker>

                    <template v-for="(group, groupIndex) in data?.groups" :key="groupIndex">
                        <YandexMapMarker
                            v-if="activeTabIndex === groupIndex + 1 || activeTabIndex === 0"
                            v-for="(tag, tagIndex) in group.geotags"
                            :key="tagIndex"
                            :settings="{
                                coordinates: [tag.longitude, tag.latitude],
                                properties: {
                                    hint: tag.name,
                                },
                                onClick: () => handleMarkerClick(`${groupIndex}-${tagIndex}`),
                                zIndex: openedPopupName === `${groupIndex}-${tagIndex}` ? 1 : 0,
                            }"
                        >
                            <img
                                :alt="tag.name"
                                class="yandex-map-marker"
                                :src="group.label_geotag_icon"
                            />

                            <AppYandexMapPopup
                                v-if="openedPopupName === `${groupIndex}-${tagIndex}`"
                                :handleMarkerClosing="handleMarkerClosing"
                                :name="tag.name"
                            />
                        </YandexMapMarker>
                    </template>

                    <YandexMapHint hint-property="hint" v-if="!openedPopupName">
                        <template #default="{ content }">
                            <div class="yandex-map-hint" v-html="content" />
                        </template>
                    </YandexMapHint>
                </YandexMap>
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
                    <SwiperSlide v-if="data?.groups?.length > 1" class="tag-tiles__el">
                        <button
                            :class="{ 'tag-tiles__button--active': activeTabIndex === 0 }"
                            :style="{
                                '--default-background-color':
                                    data?.fields?.block_label_background_color,
                                '--active-background-color':
                                    data?.fields?.block_background_hover_color,
                            }"
                            class="tag-tiles__button"
                            data-geo-points-group-id="all"
                            type="button"
                            @click="handleTagTileClick(0)"
                        >
                            {{ `Все (${geoTagsAmpunt})` }}
                        </button>
                    </SwiperSlide>

                    <SwiperSlide v-for="(item, index) in data.groups" class="tag-tiles__el">
                        <template v-if="item.geotags?.length > 0">
                            <button
                                :class="{
                                    'tag-tiles__button--active':
                                        activeTabIndex ===
                                        (data?.groups?.length > 1 ? index + 1 : index),
                                }"
                                :data-geo-points-group-id="item.name"
                                :style="{
                                    '--default-background-color':
                                        item.label_bg_color ??
                                        data?.fields?.block_label_background_color,
                                    '--active-background-color':
                                        item.label_bg_hover_color ??
                                        data?.fields?.block_background_hover_color,
                                    order: item?.order,
                                }"
                                class="tag-tiles__button"
                                type="button"
                                @click="
                                    handleTagTileClick(data?.groups?.length > 1 ? index + 1 : index)
                                "
                            >
                                <span
                                    :style="{ 'background-image': `url(${item.label_icon})` }"
                                    class="tag-tiles__icon"
                                >
                                </span>
                                {{ `${item.name} (${item.geotags?.length})` }}
                            </button>
                        </template>
                    </SwiperSlide>
                </Swiper>
            </div>
        </div>
    </section>
</template>
