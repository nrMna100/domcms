import { computed, ref } from 'vue';

export function useFormValidation() {
    const fieldValidations = ref<Record<string, boolean>>({});
    const isAgreementValid = ref(false);
    const isSubmitting = ref(false);
    const agreementTouched = ref(false);
    const fieldValidators = ref<Record<string, () => boolean>>({});

    const isFormValid = computed(() => {
        console.log(Object.entries(fieldValidations.value));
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
        console.log(`📝 Обновление валидации согласия:`, isValid);
        fieldValidations.value[fieldName] = isValid;
        isAgreementValid.value = isValid;
        agreementTouched.value = true;
    };

    const setSubmitting = (submitting: boolean) => {
        isSubmitting.value = submitting;
    };

    const registerFieldValidator = (fieldName: string, validator: () => boolean) => {
        console.log(`📝 Регистрация валидатора для:`, fieldName);
        fieldValidators.value[fieldName] = validator;
    };

    const validateAllFields = (): boolean => {
        console.log('🔍 Запуск валидации всех полей...');

        let allValid = true;

        // Вызываем все зарегистрированные валидаторы
        for (const [fieldName, validator] of Object.entries(fieldValidators.value)) {
            const isValid = validator();
            console.log(`📋 Валидация ${fieldName}:`, isValid);
            fieldValidations.value[fieldName] = isValid;

            if (!isValid) {
                allValid = false;
            }
        }

        const finalResult = allValid && isAgreementValid.value;
        console.log('🎯 Результат валидации:', finalResult);
        return finalResult;
    };

    return {
        isFormValid,
        isSubmitting,
        updateFieldValidation,
        updateAgreementValidation,
        setSubmitting,
        validateAllFields,
        registerFieldValidator,
    };
}
