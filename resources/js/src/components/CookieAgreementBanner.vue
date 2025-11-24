<script setup lang="ts">
import { computed } from 'vue';
import { useStorage } from '@vueuse/core';
import MainButton from '@/components/MainButton.vue';

const props = defineProps({
    settingsData: Object,
});

const cookieAccepted = useStorage('cookie_accepted', false);
const showPopup = computed(() => !cookieAccepted.value);

const acceptCookies = () => {
    cookieAccepted.value = true;
};
</script>

<template>
    <div
        class="cookie-agreement-popup"
        v-if="showPopup"
        :style="{ '--border-color': settingsData?.popup_cookie_border_color }"
    >
        <div class="cookie-agreement-popup__container">
            <div class="cookie-agreement-popup__content">
                <div
                    class="cookie-agreement-popup__text"
                    v-html="settingsData?.popup_cookie_agreement_text"
                ></div>

                <MainButton
                    theme="dark"
                    :label="settingsData?.popup_cookie_button_label"
                    @click="acceptCookies"
                    :colors="{
                        labelColor: settingsData?.popup_cookie_button_label_color,
                        backgroundColor: settingsData?.popup_cookie_button_background_color,
                        borderColor: settingsData?.popup_cookie_button_border_color,
                        iconFillColor: settingsData?.popup_cookie_button_icon_fill_color,
                        iconBorderColor: settingsData?.popup_cookie_button_icon_border_color,
                        labelHoverColor: settingsData?.popup_cookie_button_label_hover_color,
                        backgroundHoverColor:
                            settingsData?.popup_cookie_button_background_hover_color,
                        borderHoverColor: settingsData?.popup_cookie_button_border_hover_color,
                        iconFillHoverColor: settingsData?.popup_cookie_button_icon_fill_hover_color,
                        iconBorderHoverColor:
                            settingsData?.popup_cookie_button_icon_border_hover_color,
                    }"
                    :buttonData="{
                        type: 'button',
                        hasPreloader: false,
                        disabled: false,
                    }"
                />
            </div>
        </div>
    </div>
</template>
