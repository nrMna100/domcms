<script setup lang="ts">
import AppInput from '@/components/AppInput.vue';
import MainButton from '@/components/MainButton.vue';
import Agreement from '@/components/Agreement.vue';
import { PropType, ref, onMounted } from 'vue';
import FooterData = App.Data.FooterData;
import { useFormValidation } from '@/composables/useFormValidation';
import { useFormSubmission } from '@/composables/useFormSubmission';

const props = defineProps({
    footerData: Object as PropType<FooterData>,
});

const emit = defineEmits(['success', 'error', 'close']);

const {
    validationState,
    updateFieldValidation,
    updateAgreementValidation,
    setSubmitting
} = useFormValidation();

const { submitForm, isSubmitting } = useFormSubmission();

const formData = ref({
    first_name: '',
    phone: '',
    ya_goal: '',
    email_title: '',
    flat: ''
});

const handleFieldValidation = (fieldName: string, isValid: boolean) => {
    updateFieldValidation(fieldName, isValid);
};

const handleAgreementChange = (isAgreed: boolean) => {
    updateAgreementValidation(isAgreed);
};

const handleFieldUpdate = (fieldName: string, value: string) => {
    formData.value[fieldName as keyof typeof formData.value] = value;
};

const handleSubmit = async (event: Event) => {
    event.preventDefault();

    if (!validationState.value.isValid || isSubmitting.value) {
        return;
    }

    setSubmitting(true);

    const formDataObj = new FormData();
    Object.entries(formData.value).forEach(([key, value]) => {
        if (value) {
            formDataObj.append(key, value);
        }
    });

    await submitForm(
        formDataObj,
        // onSuccess
        () => {
            // Reset form
            Object.keys(formData.value).forEach(key => {
                formData.value[key as keyof typeof formData.value] = '';
            });
            emit('success');
        },
        // onError
        (errorMessage) => {
            emit('error', errorMessage);
        }
    );

    setSubmitting(false);
};
</script>

<template>
    <div class="modal">
        <p class="modal__title">Заголовок</p>
        <p class="modal__subtitle">Подзаголовок</p>

        <form class="modal__form form" @submit="handleSubmit">
            <div class="modal__inputs">
                <AppInput
                    inputmode="text"
                    name="first_name"
                    type="text"
                    placeholder="Имя"
                    :maxlength="100"
                    @update:value="(value) => handleFieldUpdate('first_name', value)"
                    @validation="(isValid) => handleFieldValidation('first_name', isValid)"
                />

                <AppInput
                    inputmode="tel"
                    name="phone"
                    type="tel"
                    placeholder="Телефон"
                    :is-required="true"
                    @update:value="(value) => handleFieldUpdate('phone', value)"
                    @validation="(isValid) => handleFieldValidation('phone', isValid)"
                />

                <AppInput
                    name="ya_goal"
                    type="hidden"
                    :value="formData.ya_goal"
                />

                <AppInput
                    name="email_title"
                    type="hidden"
                    :value="formData.email_title"
                />

                <AppInput
                    name="flat"
                    type="hidden"
                    :value="formData.flat"
                />
            </div>

            <Agreement
                class="modal__agreement"
                :agreementText="footerData?.agreement_text"
                :agreementLinkText="footerData?.agreement_link_text"
                @agreementChange="handleAgreementChange"
            />

            <MainButton
                class="modal__submit-btn"
                :button-data="{
                  type: 'submit',
                  disabled: !validationState.isValid,
                  hasPreloader: true,
                  isLoading: isSubmitting
                }"
                label="Отправить"
            />
        </form>
    </div>
</template>
