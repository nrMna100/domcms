<script lang="ts" setup>
import { ref, inject } from 'vue';
import { useFormValidation } from '@/composables/useFormValidation';
import { useFormSubmission } from '@/composables/useFormSubmission';

const emit = defineEmits(['success']);

const {
    isFormValid,
    isSubmitting,
    updateFieldValidation,
    updateAgreementValidation,
    setSubmitting,
    validateAllFields,
    registerValidator,
} = useFormValidation();

const { submitForm } = useFormSubmission(inject('yandex_default_goal'), inject('yandex_counter'));

const formRef = ref<HTMLFormElement>();

const handleSubmit = async (event: Event) => {
    event.preventDefault();

    if (!validateAllFields() || isSubmitting.value) return;

    setSubmitting(true);

    try {
        await submitForm(new FormData(formRef.value), () => {
            emit('success');
        });
    } finally {
        setSubmitting(false);
    }
};
</script>

<template>
    <form ref="formRef" @submit="handleSubmit">
        <slot
            :is-form-valid="isFormValid"
            :is-submitting="isSubmitting"
            :register-validator="registerValidator"
            :update-agreement-validation="updateAgreementValidation"
            :update-field-validation="updateFieldValidation"
        />
    </form>
</template>
