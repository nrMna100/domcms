<script lang="ts" setup>
import { PropType, ref, watch } from 'vue';
import AppForm from '@/components/AppForm.vue';
import AppInput from '@/components/AppInput.vue';
import MainButton from '@/components/MainButton.vue';
import Agreement from '@/components/Agreement.vue';
import FooterData = App.Data.FooterData;
import Menu from '@/classes/Menu';

const props = defineProps({
    footerData: Object as PropType<FooterData>,
    modalData: Object,
    thanksModalMenu: Menu,
    menu: Menu,
});

const formIsSubmitted = ref(false);
const firstName = ref('');
const phoneNumber = ref('');
const isAgreed = ref(false);

watch(formIsSubmitted, (newValue) => {
    if (newValue) {
        props?.thanksModalMenu?.open();
        props?.menu?.close();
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
    <div class="modal">
        <p class="modal__title">
            {{ modalData?.title }}
        </p>
        <p class="modal__subtitle">
            {{ modalData?.subtitle }}
        </p>

        <AppForm class="modal__form form" @success="handleFormSuccess">
            <template
                #default="{
                    updateAgreementValidation,
                    updateFieldValidation,
                    isFormValid,
                    isSubmitting,
                    registerValidator,
                }"
            >
                <div class="modal__inputs">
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
                    <AppInput name="flat" type="hidden" />
                </div>

                <Agreement
                    v-model="isAgreed"
                    :agreementLinkText="footerData?.agreement_link_text"
                    :agreementText="footerData?.agreement_text"
                    class="modal__agreement"
                    @agreementChange="updateAgreementValidation"
                    @registerValidator="registerValidator"
                />

                <MainButton
                    :button-data="{
                        type: 'submit',
                        disabled: !isFormValid || isSubmitting,
                        hasPreloader: true,
                        isLoading: isSubmitting,
                    }"
                    :label="modalData?.submit_label"
                    class="modal__submit-btn"
                />
            </template>
        </AppForm>
    </div>
</template>
