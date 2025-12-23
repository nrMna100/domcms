<script setup lang="ts">

import {
    YandexMap,
    YandexMapControls,
    YandexMapDefaultFeaturesLayer, YandexMapDefaultSchemeLayer,
    YandexMapHint,
    YandexMapMarker,
    YandexMapZoomControl,
} from 'vue-yandex-maps';
import AppYandexMapPopup from '@/components/AppYandexMapPopup.vue';
import { ref } from 'vue';

const props = defineProps({
    data: Object,
});

const openedPopupName = ref<null | string>(null);
const handleMarkerClick = (name: string) => {
    openedPopupName.value = name;
};

const handleMarkerClosing = () => {
    openedPopupName.value = null;
};
</script>

<template>
    <div class="company-location-menu">
        <YandexMap
            :settings="{
                behaviors: ['drag', 'dblClick'],
                location: {
                    center: [
                        data?.fields?.map_longitude,
                        data?.fields?.map_latitude,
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
                        data?.fields?.map_longitude,
                        data?.fields?.map_latitude,
                    ],
                    properties: {
                        hint: data?.fields?.map_marker_name,
                    },
                    onClick: () => handleMarkerClick(data?.fields?.map_marker_name),
                }"
            >
                <img
                    :alt="data?.fields?.map_marker_name"
                    class="yandex-map-marker yandex-map-marker--main"
                    :src="data?.fields?.map_icon"
                />

                <AppYandexMapPopup
                    v-if="openedPopupName === data?.fields?.map_marker_name"
                    :handleMarkerClosing="handleMarkerClosing"
                    :name="data?.fields?.map_marker_name"
                />
            </YandexMapMarker>

            <YandexMapHint hint-property="hint" v-if="!openedPopupName">
                <template #default="{ content }">
                    <div class="yandex-map-hint" v-html="content" />
                </template>
            </YandexMapHint>
        </YandexMap>
    </div>
</template>
