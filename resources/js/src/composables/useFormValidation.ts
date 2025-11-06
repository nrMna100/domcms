// composables/useFormValidation.ts
import { ref, computed, type Ref } from 'vue'

export interface FormValidationState {
    isValid: boolean
    errors: Record<string, string>
    isSubmitting: boolean
}

export function useFormValidation() {
    // Set default validation state to true
    const validationState = ref<FormValidationState>({
        isValid: true, // Changed from false to true
        errors: {},
        isSubmitting: false
    })

    const fieldValidations = ref<Record<string, boolean>>({})
    const isAgreementValid = ref(false) // Agreement starts as false since it's required

    const validatePhone = (phone: string): boolean => {
        const cleanedPhone = phone.replace(/\D/g, '')
        return cleanedPhone.length === 11
    }

    const validateRequired = (value: string): boolean => {
        return value.trim().length > 0
    }

    const updateFieldValidation = (fieldName: string, isValid: boolean) => {
        fieldValidations.value[fieldName] = isValid

        if (!isValid) {
            validationState.value.errors[fieldName] = getErrorMessage(fieldName)
        } else {
            delete validationState.value.errors[fieldName]
        }

        updateFormValidity()
    }

    const updateAgreementValidation = (isValid: boolean) => {
        isAgreementValid.value = isValid

        if (!isValid) {
            validationState.value.errors.agreement = 'Требуется согласие на обработку данных'
        } else {
            delete validationState.value.errors.agreement
        }

        updateFormValidity()
    }

    const updateFormValidity = () => {
        const allFieldsValid = Object.values(fieldValidations.value).every(valid => valid)
        validationState.value.isValid = allFieldsValid && isAgreementValid.value
    }

    const getErrorMessage = (fieldName: string): string => {
        const messages: Record<string, string> = {
            phone: 'Введите корректный номер',
            first_name: 'Поле обязательно для заполнения',
            agreement: 'Требуется согласие на обработку данных'
        }

        return messages[fieldName] || 'Поле заполнено некорректно'
    }

    const setSubmitting = (isSubmitting: boolean) => {
        validationState.value.isSubmitting = isSubmitting
    }

    // Optional: Reset form to initial valid state
    const resetValidation = () => {
        validationState.value = {
            isValid: true,
            errors: {},
            isSubmitting: false
        }
        fieldValidations.value = {}
        isAgreementValid.value = false
    }

    return {
        validationState: computed(() => validationState.value),
        updateFieldValidation,
        updateAgreementValidation,
        setSubmitting,
        validatePhone,
        validateRequired,
        resetValidation
    }
}
