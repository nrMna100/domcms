<script lang="ts" setup>
import { PropType, ref, watch } from 'vue';
import AppForm from '@/components/AppForm.vue';
import AppInput from '@/components/AppInput.vue';
import MainButton from '@/components/MainButton.vue';
import Agreement from '@/components/Agreement.vue';
import FooterData = App.Data.FooterData;

const props = defineProps({
    footerData: Object as PropType<FooterData>,
    menuIsOpened: Boolean,
    modalData: Object,
});

const formIsSubmitted = ref(false);

watch(
    () => props.menuIsOpened,
    (newValue) => {
        if (!newValue && formIsSubmitted.value) {
            setTimeout(() => {
                formIsSubmitted.value = false;
            }, 300);
        }
    }
);

const handleFormSuccess = () => {
    formIsSubmitted.value = true;
};
</script>

<template>
    <div class="modal">
        <p class="modal__title">
            {{ formIsSubmitted ? 'Спасибо!' : modalData?.title }}
        </p>
        <p class="modal__subtitle">
            {{ formIsSubmitted ? 'Спасибо еще раз!' : modalData?.subtitle }}
        </p>

        <AppForm v-if="!formIsSubmitted" class="modal__form form" @success="handleFormSuccess">
            <template
                #default="{
                    updateAgreementValidation,
                    updateFieldValidation,
                    isFormValid,
                    isSubmitting,
                    registerFieldValidator,
                }"
            >
                <div class="modal__inputs">
                    <AppInput
                        :maxlength="100"
                        inputmode="text"
                        name="first_name"
                        placeholder="Имя"
                        type="text"
                    />

                    <AppInput
                        inputmode="tel"
                        isRequired
                        name="phone"
                        placeholder="Телефон"
                        type="tel"
                        @registerValidator="registerFieldValidator"
                        @validation="updateFieldValidation"
                    />

                    <AppInput name="ya_goal" type="hidden" />
                    <AppInput name="email_title" type="hidden" />
                    <AppInput name="flat" type="hidden" />
                </div>

                <Agreement
                    :agreementLinkText="footerData?.agreement_link_text"
                    :agreementText="footerData?.agreement_text"
                    class="modal__agreement"
                    @agreementChange="updateAgreementValidation"
                    @registerValidator="registerFieldValidator"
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
