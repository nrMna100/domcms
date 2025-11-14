<script lang="ts" setup>
import { onMounted } from 'vue';
import ErrorHint from '@/components/ErrorHint.vue';
import AppCheckbox from '@/components/AppCheckbox.vue';
import { usePrivacyAgreement } from '@/composables/usePrivacyAgreement';

const { theme = 'black' } = defineProps<{
    theme?: 'black' | 'white';
    agreementText: string;
    agreementLinkText: string;
    customErrorColor?: string;
}>();

const emit = defineEmits(['agreementChange', 'registerValidator']);

const { errorMessage, validatePrivacyAgreement, isPrivacyAgreed } = usePrivacyAgreement();

const name = 'agreement';

onMounted(() => {
    emit('registerValidator', name, (): boolean => validatePrivacyAgreement(isPrivacyAgreed.value));
});

const handleModelUpdate = (newValue: boolean) => {
    const isValid = validatePrivacyAgreement(newValue);
    emit('agreementChange', isValid, name);
};
</script>

<template>
    <div>
        <AppCheckbox
            v-model="isPrivacyAgreed"
            :name="name"
            :theme="theme"
            @update:modelValue="handleModelUpdate"
        >
            {{ agreementText }} <a href="/policy">{{ agreementLinkText }}</a>
        </AppCheckbox>

        <ErrorHint :customErrorColor="customErrorColor">
            {{ errorMessage }}
        </ErrorHint>
    </div>
</template>
