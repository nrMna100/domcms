<script setup lang="ts">
import { getModalData, getPhoneLink, setButtonColors } from '@/utils/helpers';
import AppButton from '@/components/AppButton.vue';
import { inject, ref } from 'vue';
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
import AppContactIcon from '@/components/AppContactIcon.vue';

const props = defineProps<{
    settingsData: Object;
    data: Object;
    menu: Object;
    hasBottomOffset?: boolean;
    order?: number;
}>();

const modalMenu = inject('modal_menu', null);

const openedPopupName = ref<null | string>(null);
const handleMarkerClick = (name: string) => {
    openedPopupName.value = name;
};

const handleMarkerClosing = () => {
    openedPopupName.value = null;
};
</script>

<template>
    <section
        class="contacts section"
        :class="{ 'main-content__has-bottom-offset': hasBottomOffset }"
        :style="{ order: order }"
        id="contacts"
    >
        <div class="contacts__wrapper">
            <div class="contacts__yandex-maps">
                <YandexMap
                    :settings="{
                        behaviors: ['drag', 'dblClick'],
                        location: {
                            center: [data?.fields?.map_longitude, data?.fields?.map_latitude],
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
                            coordinates: [data?.fields?.map_longitude, data?.fields?.map_latitude],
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

            <div class="contacts-info contacts__contacts-info">
                <h2
                    v-if="data?.fields?.block_title"
                    class="section__title section__title--color--black"
                >
                    {{ data.fields.block_title }}
                </h2>

                <div class="contacts-info__part">
                    <template v-if="settingsData?.contacts_sale_department_text">
                        <p v-if="settingsData.contacts_sale_department_label" class="title-h4">
                            {{ settingsData.contacts_sale_department_label }}
                        </p>

                        <p class="contacts-info__value">
                            {{ settingsData.contacts_sale_department_text }}
                        </p>
                    </template>

                    <button
                        class="contacts-info__open-yandex-map-btn"
                        type="button"
                        :style="{ '--active-color': data?.fields?.map_open_button_color }"
                        @click="menu?.open()"
                    >
                        {{ data?.fields?.map_open_button_label }}
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="24"
                            height="24"
                            viewBox="0 0 24 24"
                            fill="none"
                        >
                            <path
                                d="M9 6L14.2929 11.2929C14.6834 11.6834 14.6834 12.3166 14.2929 12.7071L9 18"
                                stroke="#1C1C1C"
                                stroke-width="1.5"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>
                    </button>
                </div>

                <div v-if="settingsData?.contacts_work_hours_text" class="contacts-info__part">
                    <p
                        v-if="settingsData.contacts_work_hours_label"
                        class="contacts-info__title small-text"
                    >
                        {{ settingsData.contacts_work_hours_label }}
                    </p>

                    <div
                        class="contacts-info__value"
                        v-html="settingsData.contacts_work_hours_text"
                    ></div>
                </div>

                <div
                    v-if="settingsData?.phones?.length > 0"
                    v-for="phone in settingsData.phones"
                    class="contacts-info__row-wrapper"
                >
                    <div class="contacts-info__part">
                        <p v-if="phone.label" class="contacts-info__title small-text">
                            {{ phone.label }}
                        </p>

                        <a
                            v-if="phone.phone"
                            class="contacts-info__value"
                            :href="getPhoneLink(phone.phone)"
                        >
                            {{ phone.phone }}
                        </a>
                    </div>

                    <div class="contacts-info__socials">
                        <AppContactIcon
                            v-if="phone.whatsapp_url"
                            target="_blank"
                            :backgroundColor="phone.whatsapp_icon_bg"
                            :href="phone.whatsapp_url"
                            :icon="phone.whatsapp_icon"
                        ></AppContactIcon>

                        <AppContactIcon
                            v-if="phone.telegram_url"
                            target="_blank"
                            :backgroundColor="phone.telegram_icon_bg"
                            :href="phone.telegram_url"
                            :icon="phone.telegram_icon"
                        ></AppContactIcon>
                    </div>
                </div>

                <div v-if="settingsData?.contacts_email_text" class="contacts-info__part">
                    <p
                        v-if="settingsData.contacts_email_label"
                        class="contacts-info__title small-text"
                    >
                        {{ settingsData.contacts_email_label }}
                    </p>

                    <a
                        class="contacts-info__value"
                        :href="`mailto:${settingsData.contacts_email_text}`"
                    >
                        {{ settingsData.contacts_email_text }}
                    </a>
                </div>

                <AppButton
                    :label="data?.fields?.modal_open_button_label"
                    class="contacts-info__open-modal-btn"
                    :colors="setButtonColors('modal_open_button', data?.fields)"
                    @click="modalMenu?.open(getModalData('modal', data?.fields))"
                />
            </div>
        </div>
    </section>
</template>
