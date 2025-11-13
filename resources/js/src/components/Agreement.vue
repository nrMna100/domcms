<script lang="ts" setup>
import { onMounted, watch } from 'vue';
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

const name = 'agreement';

const { errorMessage, validatePrivacyAgreement, isPrivacyAgreed } = usePrivacyAgreement();

watch(isPrivacyAgreed, (newValue) => {
    console.log('isPrivacyAgreed', newValue);
    const isValid = validatePrivacyAgreement(newValue);
    console.log('isValid', isValid);
    emit('agreementChange', isValid, name);
});
const forceValidate = (): boolean => {
    return validatePrivacyAgreement(isPrivacyAgreed.value);
};

onMounted(() => {
    emit('registerValidator', name, forceValidate);
});
</script>

<template>
    <div>
        <AppCheckbox v-model="isPrivacyAgreed" :name="name" :theme="theme">
            {{ agreementText }} <a href="/policy">{{ agreementLinkText }}</a>
        </AppCheckbox>

        <ErrorHint :customErrorColor="customErrorColor">
            {{ errorMessage }}
        </ErrorHint>
    </div>
</template>
