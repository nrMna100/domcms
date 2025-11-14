<script setup lang="ts">

import Button from '@/components/MainButton.vue';

import { computed } from 'vue';
import { useStorage } from '@vueuse/core';

const cookieAccepted = useStorage('cookie_accepted', false);
const showPopup = computed(() => !cookieAccepted.value);

const acceptCookies = () => { cookieAccepted.value = true; };
</script>

<template>
    <div class="cookie-agreement-popup"
         v-if="showPopup"
    >
        <div class="cookie-agreement-popup__container">
            <div class="cookie-agreement-popup__content">
                <div class="cookie-agreement-popup__text">
                    Текст
                </div>

                <Button
                    theme="dark"
                    label="Learn More"
                    @click="acceptCookies"
                    :buttonData="{
                                type: 'button',
                                hasPreloader: false,
                                disabled: false
                            }"
                />
            </div>
        </div>
    </div>
</template>
