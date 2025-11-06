<script setup lang="ts">
import { watch } from 'vue';
import ErrorHint from '@/components/ErrorHint.vue';
import AppCheckbox from '@/components/AppCheckbox.vue';
import { usePrivacyAgreement } from '@/composables/usePrivacyAgreement';

const { theme = 'black' } = defineProps<{
    theme?: "black" | "white";
    agreementText: string;
    agreementLinkText: string;
    customErrorColor?: string;
}>();

const emit = defineEmits(['agreementChange']);

const { errorMessage, validatePrivacyAgreement, isPrivacyAgreed } = usePrivacyAgreement();

watch(isPrivacyAgreed, (newValue) => {
    validatePrivacyAgreement(newValue);
    emit('agreementChange', newValue);
});

// watch(isPrivacyAgreed, (newValue) => {
//     const isValid = validatePrivacyAgreement(newValue);
//     emit('agreementChange', isValid); // Emit validation result, not just the value
// });
</script>

<template>
    <div>
        <AppCheckbox
            :theme="theme"
            name="agreement"
            v-model="isPrivacyAgreed"
        >
            {{ agreementText }} <a href="/policy">{{ agreementLinkText }}</a>
        </AppCheckbox>

        <ErrorHint :customErrorColor="customErrorColor">
            {{ errorMessage }}
        </ErrorHint>
    </div>
</template>
