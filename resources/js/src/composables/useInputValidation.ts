// composables/useInputValidation.ts
import { ref, computed } from 'vue'

interface ValidationRule {
    validator: (value: string) => boolean
    message: string
}

export function useInputValidation() {
    const errorMessage = ref('')
    const hasError = computed(() => !!errorMessage.value)

    const validatePhone = (value: string): boolean => {
        const cleanValue = value.replace(/\D/g, '')

        if (value.length === 0) {
            errorMessage.value = 'Поле обязательно для заполнения'
            return false
        } else if (cleanValue.length !== 11) {
            errorMessage.value = 'Введите корректный номер'
            return false
        }

        errorMessage.value = ''
        return true
    }

    const validateRequired = (value: string): boolean => {
        if (value.length === 0) {
            errorMessage.value = 'Поле обязательно для заполнения'
            return false
        }

        errorMessage.value = ''
        return true
    }

    const validateWithRules = (value: string, rules: ValidationRule[]): boolean => {
        for (const rule of rules) {
            if (!rule.validator(value)) {
                errorMessage.value = rule.message
                return false
            }
        }

        errorMessage.value = ''
        return true
    }

    const clearError = () => {
        errorMessage.value = ''
    }

    return {
        errorMessage,
        hasError,
        validatePhone,
        validateRequired,
        validateWithRules,
        clearError
    }
}
