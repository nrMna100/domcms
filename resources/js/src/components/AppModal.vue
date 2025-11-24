<script lang="ts" setup>
import { PropType, ref, watch } from 'vue';
import AppForm from '@/components/AppForm.vue';
import AppInput from '@/components/AppInput.vue';
import AppButton from '@/components/AppButton.vue';
import AppAgreement from '@/components/AppAgreement.vue';
import Menu from '@/classes/Menu';
import ColorsData = App.Data.ColorsData;

const props = defineProps({
    settingsData: Object,
    modalData: Object,
    thanksModalMenu: Menu,
    menu: Menu,
    colorsData: Object as PropType<ColorsData>,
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
                        :placeholder="settingsData?.form_name_placeholder"
                        type="text"
                    />

                    <AppInput
                        v-model="phoneNumber"
                        inputmode="tel"
                        isRequired
                        name="phone"
                        :placeholder="settingsData?.form_phone_placeholder"
                        type="tel"
                        @registerValidator="registerValidator"
                        @validation="updateFieldValidation"
                    />

                    <AppInput name="ya_goal" type="hidden" />
                    <AppInput name="email_title" type="hidden" />
                    <AppInput name="flat" type="hidden" />
                </div>

                <AppAgreement
                    v-model="isAgreed"
                    :agreementText="settingsData?.form_agreement_text"
                    class="modal__agreement"
                    @agreementChange="updateAgreementValidation"
                    @registerValidator="registerValidator"
                />

                <AppButton
                    :button-data="{
                        type: 'submit',
                        disabled: !isFormValid || isSubmitting,
                        hasPreloader: true,
                        isLoading: isSubmitting,
                    }"
                    :colors="{
                        labelColor: colorsData?.modal_submit_label_color,
                        backgroundColor: colorsData?.modal_submit_background_color,
                        borderColor: colorsData?.modal_submit_border_color,
                        iconFillColor: colorsData?.modal_submit_icon_fill_color,
                        iconBorderColor: colorsData?.modal_submit_icon_border_color,
                        labelHoverColor: colorsData?.modal_submit_label_hover_color,
                        backgroundHoverColor: colorsData?.modal_submit_background_hover_color,
                        borderHoverColor: colorsData?.modal_submit_border_hover_color,
                        iconFillHoverColor: colorsData?.modal_submit_icon_fill_hover_color,
                        iconBorderHoverColor: colorsData?.modal_submit_icon_border_hover_color,
                    }"
                    :label="modalData?.submit_label"
                    class="modal__submit-btn"
                />
            </template>
        </AppForm>
    </div>
</template>
