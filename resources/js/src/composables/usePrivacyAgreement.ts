import { ref } from 'vue';

export const usePrivacyAgreement = () => {
    const errorMessage = ref('');
    const isPrivacyAgreed = ref(false);

    const validatePrivacyAgreement = (isChecked: boolean) => {
        isPrivacyAgreed.value = isChecked;

        if (!isChecked) {
            errorMessage.value = 'Требуется согласие на обработку данных';
        } else {
            errorMessage.value = '';
        }
    };

    return {
        errorMessage,
        isPrivacyAgreed,
        validatePrivacyAgreement
    };
};
