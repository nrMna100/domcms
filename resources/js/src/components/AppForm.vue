<script lang="ts" setup>
import { ref } from 'vue';
import { useFormValidation } from '@/composables/useFormValidation';
import { useFormSubmission } from '@/composables/useFormSubmission';

const emit = defineEmits(['success', 'submitStart']);

const {
    isFormValid,
    isSubmitting,
    updateFieldValidation,
    updateAgreementValidation,
    setSubmitting,
} = useFormValidation();

const { submitForm } = useFormSubmission();

const formElement = ref<HTMLFormElement>();

const handleSubmit = async (event: Event) => {
    event.preventDefault();

    if (!isFormValid.value || isSubmitting.value) return;

    setSubmitting(true);

    try {
        await submitForm(new FormData(formElement.value), () => {
            formElement.value?.reset();
            emit('success');
        });
    } finally {
        setSubmitting(false);
    }
};
</script>

<template>
    <form ref="formElement" @submit="handleSubmit">
        <slot
            :is-form-valid="isFormValid"
            :is-submitting="isSubmitting"
            :update-agreement-validation="updateAgreementValidation"
            :update-field-validation="updateFieldValidation"
        />
    </form>
</template>
