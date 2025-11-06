// composables/useFormSubmission.ts
import { ref } from 'vue'

declare global {
    interface Window {
        leadgets?: (type: string, data: FormData, callback: (response: any) => void) => void
    }
}

export interface SubmissionResponse {
    status: number
    errors?: string[]
}

export function useFormSubmission() {
    const isSubmitting = ref(false)

    const submitForm = async (
        formData: FormData,
        onSuccess: () => void,
        onError: (error: string) => void
    ): Promise<void> => {
        if (isSubmitting.value) return

        isSubmitting.value = true

        try {
            if (typeof window.leadgets !== 'function') {
                throw new Error('Leadgets не подключен')
            }

            window.leadgets('lead', formData, (response: SubmissionResponse) => {
                isSubmitting.value = false

                if (response?.status === 1) {
                    onSuccess()
                } else {
                    const errorMessage = response?.errors
                        ? `Ошибка! ${response.errors.join(', ')}`
                        : 'Неизвестная ошибка при отправке формы'
                    onError(errorMessage)
                }
            })
        } catch (error) {
            isSubmitting.value = false
            onError(error instanceof Error ? error.message : 'Произошла ошибка при отправке формы')
        }
    }

    return {
        isSubmitting,
        submitForm
    }
}
