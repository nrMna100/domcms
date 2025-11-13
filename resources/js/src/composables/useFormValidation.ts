import { computed, ref } from 'vue';

export function useFormValidation() {
    const fieldValidations = ref<Record<string, boolean>>({});
    const isAgreementValid = ref(false);
    const isSubmitting = ref(false);
    const agreementTouched = ref(false);

    const isFormValid = computed(() => {
        const allFieldsValid = Object.values(fieldValidations.value).every((valid) => valid);

        if (agreementTouched.value) {
            return allFieldsValid && isAgreementValid.value;
        } else {
            return allFieldsValid;
        }
    });

    const updateFieldValidation = (isValid: boolean, fieldName: string) => {
        fieldValidations.value[fieldName] = isValid;
    };

    const updateAgreementValidation = (isValid: boolean) => {
        isAgreementValid.value = isValid;
        agreementTouched.value = true;
    };

    const setSubmitting = (submitting: boolean) => {
        isSubmitting.value = submitting;
    };

    return {
        isFormValid,
        isSubmitting,
        updateFieldValidation,
        updateAgreementValidation,
        setSubmitting,
    };
}
