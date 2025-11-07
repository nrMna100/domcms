<!-- components/AppForm.vue -->
<script setup lang="ts">
import { ref } from 'vue';
import { useFormValidation } from '@/composables/useFormValidation';
import { useFormSubmission } from '@/composables/useFormSubmission';

const emit = defineEmits<{
    success: [];
    error: [message: string];
    submit: [formDataObj: object];
    fieldUpdate: [fieldName: string, value: string];
    validationChange: [isValid: boolean];
}>();

// Form logic
const {
    validationState,
    updateFieldValidation,
    updateAgreementValidation,
    setSubmitting
} = useFormValidation();

const { submitForm, isSubmitting } = useFormSubmission();


// Reference to the form element
const formElement = ref<HTMLFormElement>();

const handleFieldValidation = (fieldName: string, isValid: boolean) => {
    updateFieldValidation(fieldName, isValid);
    emit('validationChange', validationState.value.isValid);
};

const handleAgreementChange = (isAgreed: boolean) => {
    updateAgreementValidation(isAgreed);
    emit('validationChange', validationState.value.isValid);
};

const handleFieldUpdate = (fieldName: string, value: string) => {
    emit('fieldUpdate', fieldName, value);
};

const handleSubmit = async (event: Event) => {
    event.preventDefault();

    if (!validationState.value.isValid || isSubmitting.value) {
        return;
    }

    setSubmitting(true);

    try {
        // Create FormData automatically from the form element
        const formDataObj = new FormData(formElement.value!);

        emit('submit', formDataObj);

        // Use default leadgets submission
        await submitForm(
            formDataObj,
            // onSuccess
            () => {
                // Reset form
                formElement.value?.reset();
                emit('success');
            },
            // onError
            (errorMessage) => {
                emit('error', errorMessage);
            }
        );
    } catch (error) {
        const errorMessage = error instanceof Error ? error.message : 'Произошла ошибка при отправке формы';
        emit('error', errorMessage);
    } finally {
        setSubmitting(false);
    }
};

// Expose form methods and state for parent component
defineExpose({
    validationState,
    isSubmitting,
    resetForm: () => {
        formElement.value?.reset();
    },
    validateForm: () => validationState.value.isValid
});
</script>

<template>
    <form
        ref="formElement"
        @submit="handleSubmit"
    >
        <slot
            :validation-state="validationState"
            :is-submitting="isSubmitting"
            :handle-field-validation="handleFieldValidation"
            :handle-agreement-change="handleAgreementChange"
            :handle-field-update="handleFieldUpdate"
        />
    </form>
</template>
