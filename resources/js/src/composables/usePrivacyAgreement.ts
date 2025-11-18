import { ref } from 'vue';

export const usePrivacyAgreement = () => {
    const errorMessage = ref('');

    const validatePrivacyAgreement = (isChecked: boolean): boolean => {
        if (!isChecked) {
            errorMessage.value = 'Требуется согласие на обработку данных';
            return false;
        } else {
            errorMessage.value = '';
            return true;
        }
    };

    return {
        errorMessage,
        validatePrivacyAgreement,
    };
};
