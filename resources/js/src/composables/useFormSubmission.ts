import { ref } from 'vue';
import { inject } from 'vue';

const yandexDefaultGoal = inject('yandex_default_goal');
const yandexCounter = inject('yandex_counter');

export function useFormSubmission() {
    const isSubmitting = ref(false);

    const submitForm = async (formData: object, onSuccess: () => void): Promise<void> => {
        if (isSubmitting.value) return;

        isSubmitting.value = true;

        try {
            // @ts-ignore
            if (typeof window.leadgets !== 'function') {
                throw new Error('Leadgets не подключен');
            }

            // @ts-ignore
            window.leadgets('lead', formData, (response: any) => {
                isSubmitting.value = false;

                if (response?.status === 1) {
                    // @ts-ignore
                    if (typeof ym == 'function' && yandexCounter && yandexDefaultGoal) {
                        // @ts-ignore
                        ym(yandexCounter, 'reachGoal', yandexDefaultGoal);
                    }

                    onSuccess();
                } else {
                    const errorMessage = response?.errors
                        ? `Ошибка! ${response.errors.join(', ')}`
                        : 'Неизвестная ошибка при отправке формы';
                    console.error(errorMessage);
                }
            });
        } catch (error) {
            isSubmitting.value = false;
            console.error(
                error instanceof Error ? error.message : 'Произошла ошибка при отправке формы'
            );
        }
    };

    return {
        isSubmitting,
        submitForm,
    };
}
