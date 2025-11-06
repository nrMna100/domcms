<script setup lang="ts">

import AppInput from '@/components/AppInput.vue';
import MainButton from '@/components/MainButton.vue';
import Agreement from '@/components/Agreement.vue';
import { PropType } from 'vue';
import FooterData = App.Data.FooterData;

const props = defineProps({
    footerData: Object as PropType<FooterData>,
});

</script>

<template>
    <div class="modal">
        <p class="modal__title">Заголовок</p>
        <p class="modal__subtitle">Подзаголовок</p>

        <form class="modal__form form">
            <div class="modal__inputs">
                <AppInput
                    inputmode="text"
                    name="first_name"
                    type="text"
                    placeholder="Имя"
                    :maxlength="100"
                />

                <AppInput
                    inputmode="tel"
                    name="phone"
                    type="tel"
                    placeholder="Телефон"
                    :is-required="true"
                />

                <AppInput
                    name="ya_goal"
                    type="hidden"
                />

                <AppInput
                    name="email_title"
                    type="hidden"
                />

                <AppInput
                    name="flat"
                    type="hidden"
                />
            </div>

            <Agreement class="modal__agreement"
                       :agreementText="footerData?.agreement_text"
                       :agreementLinkText="footerData?.agreement_link_text"
            />

            <MainButton class="modal__submit-btn"
                        :button-data="{
                          type: 'submit',
                          disabled: false,
                          hasPreloader: true
                        }" />

        </form>
    </div>
</template>
