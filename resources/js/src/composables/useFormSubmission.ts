import { ComputedRef, ref } from 'vue';
import { inject } from 'vue';

export function useFormSubmission(
    yandexGoal?: ComputedRef<unknown>,
    yandexCounter?: string | null
) {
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
                    if (typeof ym == 'function' && yandexCounter && yandexGoal) {
                        // @ts-ignore
                        ym(yandexCounter, 'reachGoal', yandexGoal);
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
