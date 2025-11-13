// composables/useInputValidation.ts
import { computed, ref } from 'vue';

interface ValidationRule {
    validator: (value: string) => boolean;
    message: string;
}

export function useInputValidation() {
    const errorMessage = ref('');
    const hasError = computed(() => Boolean(errorMessage.value));

    const validatePhone = (value: string): boolean => {
        const cleanValue = value.replace(/\D/g, '');

        if (value.length === 0) {
            errorMessage.value = 'Поле обязательно для заполнения';
            return false;
        } else if (cleanValue.length !== 11) {
            errorMessage.value = 'Введите корректный номер';
            return false;
        }

        errorMessage.value = '';
        return true;
    };

    const validateRequired = (value: string): boolean => {
        if (value.length === 0) {
            errorMessage.value = 'Поле обязательно для заполнения';
            return false;
        }

        errorMessage.value = '';
        return true;
    };

    return {
        errorMessage,
        hasError,
        validatePhone,
        validateRequired,
    };
}
