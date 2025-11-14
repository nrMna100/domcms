import { computed, ref } from 'vue';

export function useFormValidation() {
    const fieldValidations = ref<Record<string, boolean>>({});
    const isAgreementValid = ref(false);
    const isSubmitting = ref(false);
    const agreementTouched = ref(false);
    const fieldValidators = ref<Record<string, () => boolean>>({});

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

    const updateAgreementValidation = (isValid: boolean, fieldName: string) => {
        fieldValidations.value[fieldName] = isValid;
        isAgreementValid.value = isValid;
        agreementTouched.value = true;
    };

    const setSubmitting = (submitting: boolean) => {
        isSubmitting.value = submitting;
    };

    const registerValidator = (fieldName: string, validator: () => boolean) => {
        fieldValidators.value[fieldName] = validator;
    };

    const validateAllFields = (): boolean => {
        let allValid = true;

        for (const [fieldName, validator] of Object.entries(fieldValidators.value)) {
            const isValid = validator();
            fieldValidations.value[fieldName] = isValid;

            if (!isValid) {
                allValid = false;
            }
        }

        return allValid && isAgreementValid.value;
    };

    return {
        isFormValid,
        isSubmitting,
        updateFieldValidation,
        updateAgreementValidation,
        setSubmitting,
        validateAllFields,
        registerValidator,
    };
}
