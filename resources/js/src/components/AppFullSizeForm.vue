<script setup lang="ts">
import AppForm from '@/components/AppForm.vue';
import { PropType, ref, watch } from 'vue';
import Agreement from '@/components/Agreement.vue';
import AppInput from '@/components/AppInput.vue';
import MainButton from '@/components/MainButton.vue';
import FooterData = App.Data.FooterData;
import Menu from '@/classes/Menu';

const props = defineProps({
    footerData: Object as PropType<FooterData>,
    thanksModalMenu: Menu,
});

const formIsSubmitted = ref(false);
const firstName = ref('');
const phoneNumber = ref('');
const isAgreed = ref(false);

watch(formIsSubmitted, (newValue) => {
    if (newValue) {
        props?.thanksModalMenu?.open();
        formIsSubmitted.value = false;
    }
});

const handleFormSuccess = () => {
    formIsSubmitted.value = true;
    isAgreed.value = false;
    firstName.value = '';
    phoneNumber.value = '';
};
</script>

<template>
    <div class="full-size-form section" :style="{ '--background-color': 'green' }">
        <div class="container">
            <h2 class="section__title section__title--color--white full-size-form__title">
                Заголовок
            </h2>

            <p class="full-size-form__subtitle">Подзаголовок</p>

            <AppForm class="full-size-form__form" @success="handleFormSuccess">
                <template
                    #default="{
                        updateAgreementValidation,
                        updateFieldValidation,
                        isFormValid,
                        isSubmitting,
                        registerValidator,
                    }"
                >
                    <AppInput
                        v-model="firstName"
                        :maxlength="100"
                        inputmode="text"
                        name="first_name"
                        placeholder="Имя"
                        type="text"
                    />

                    <AppInput
                        v-model="phoneNumber"
                        inputmode="tel"
                        isRequired
                        name="phone"
                        placeholder="Телефон"
                        type="tel"
                        @registerValidator="registerValidator"
                        @validation="updateFieldValidation"
                    />

                    <AppInput name="ya_goal" type="hidden" />
                    <AppInput name="email_title" type="hidden" />

                    <MainButton
                        :button-data="{
                            type: 'submit',
                            disabled: !isFormValid || isSubmitting,
                            hasPreloader: true,
                            isLoading: isSubmitting,
                        }"
                        label="Отправить"
                    />

                    <Agreement
                        v-model="isAgreed"
                        :agreementLinkText="footerData?.agreement_link_text"
                        :agreementText="footerData?.agreement_text"
                        class="full-size-form__agreement"
                        theme="white"
                        @agreementChange="updateAgreementValidation"
                        @registerValidator="registerValidator"
                    />
                </template>
            </AppForm>
        </div>
    </div>
</template>
