import { ref } from 'vue';

export const usePrivacyAgreement = () => {
    const errorMessage = ref('');
    const isPrivacyAgreed = ref(false);

    const validatePrivacyAgreement = (isChecked: boolean): boolean => {
        isPrivacyAgreed.value = isChecked;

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
        isPrivacyAgreed,
        validatePrivacyAgreement,
    };
};
