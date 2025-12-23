<script lang="ts" setup>
import { ref, inject, computed } from 'vue';
import { useFormValidation } from '@/composables/useFormValidation';
import { useFormSubmission } from '@/composables/useFormSubmission';

const props = defineProps<{
    yaGoal?: string;
}>();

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

const defaultYandexGoal = inject('yandex_default_goal', null);
const yandexGoal = computed(() => props?.yaGoal ?? defaultYandexGoal);
const yandexCounter = inject('yandex_counter', null);

const { submitForm } = useFormSubmission(yandexGoal, yandexCounter);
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
