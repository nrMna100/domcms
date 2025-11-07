<!-- components/AppForm.vue -->
<script setup lang="ts">
import { reactive } from 'vue';
import { useFormValidation } from '@/composables/useFormValidation';
import { useFormSubmission } from '@/composables/useFormSubmission';

interface Props {
    initialData?: Record<string, string>;
    hiddenFields?: Record<string, string>;
    submitHandler?: (formData: FormData) => Promise<void>;
}

const props = withDefaults(defineProps<Props>(), {
    initialData: () => ({}),
    hiddenFields: () => ({}),
    submitHandler: undefined
});

const emit = defineEmits<{
    success: [];
    error: [message: string];
    submit: [formData: FormData];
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

// Reactive form data - merge initial data with hidden fields
const formData = reactive({
    first_name: '',
    phone: '',
    ya_goal: '',
    email_title: '',
    flat: '',
    ...props.initialData,
    ...props.hiddenFields
});

const handleFieldValidation = (fieldName: string, isValid: boolean) => {
    updateFieldValidation(fieldName, isValid);
    emit('validationChange', validationState.value.isValid);
};

const handleAgreementChange = (isAgreed: boolean) => {
    updateAgreementValidation(isAgreed);
    emit('validationChange', validationState.value.isValid);
};

const handleFieldUpdate = (fieldName: string, value: string) => {
    formData[fieldName as keyof typeof formData] = value;
    emit('fieldUpdate', fieldName, value);
};

const handleSubmit = async (event: Event) => {
    event.preventDefault();

    if (!validationState.value.isValid || isSubmitting.value) {
        return;
    }

    setSubmitting(true);

    const formDataObj = new FormData();

    // Add all form data
    Object.entries(formData).forEach(([key, value]) => {
        if (value) {
            formDataObj.append(key, value);
        }
    });

    // Add agreement if it exists in form data
    if (formData.agreement) {
        formDataObj.append('agreement', 'on');
    }

    try {
        emit('submit', formDataObj);

        if (props.submitHandler) {
            // Use custom submit handler if provided
            await props.submitHandler(formDataObj);
            emit('success');
        } else {
            // Use default leadgets submission
            await submitForm(
                formDataObj,
                // onSuccess
                () => {
                    // Reset form
                    Object.keys(formData).forEach(key => {
                        if (!props.hiddenFields[key] && !props.initialData[key]) {
                            formData[key as keyof typeof formData] = '';
                        }
                    });
                    emit('success');
                },
                // onError
                (errorMessage) => {
                    emit('error', errorMessage);
                }
            );
        }
    } catch (error) {
        const errorMessage = error instanceof Error ? error.message : 'Произошла ошибка при отправке формы';
        emit('error', errorMessage);
    } finally {
        setSubmitting(false);
    }
};

// Expose form methods and state for parent component
defineExpose({
    formData,
    validationState,
    isSubmitting,
    resetForm: () => {
        Object.keys(formData).forEach(key => {
            if (!props.hiddenFields[key] && !props.initialData[key]) {
                formData[key as keyof typeof formData] = '';
            }
        });
    },
    validateForm: () => validationState.value.isValid
});
</script>

<template>
    <form
        class="app-form"
        @submit="handleSubmit"
        :class="{ 'app-form--submitting': isSubmitting }"
    >
        <slot
            :form-data="formData"
            :validation-state="validationState"
            :is-submitting="isSubmitting"
            :handle-field-validation="handleFieldValidation"
            :handle-agreement-change="handleAgreementChange"
            :handle-field-update="handleFieldUpdate"
        />
    </form>
</template>
