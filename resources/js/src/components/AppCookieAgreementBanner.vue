<script setup lang="ts">
import { computed } from 'vue';
import { useStorage } from '@vueuse/core';
import MainButton from '@/components/AppButton.vue';
import { setButtonColors } from '@/utils/helpers';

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
                    :colors="setButtonColors('popup_cookie_button', settingsData)"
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
