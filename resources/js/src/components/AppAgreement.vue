<script lang="ts" setup>
import { onMounted } from 'vue';
import AppErrorHint from '@/components/AppErrorHint.vue';
import AppCheckbox from '@/components/AppCheckbox.vue';
import { usePrivacyAgreement } from '@/composables/usePrivacyAgreement';

interface Props {
    theme?: 'black' | 'white';
    agreementText?: string;
    customErrorColor?: string;
    modelValue?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    theme: 'black',
    modelValue: false,
});

const emit = defineEmits(['agreementChange', 'registerValidator', 'update:modelValue']);

const { errorMessage, validatePrivacyAgreement } = usePrivacyAgreement();

const name = 'agreement';

const handleModelUpdate = (newValue: boolean) => {
    emit('update:modelValue', newValue);

    const isValid = validatePrivacyAgreement(newValue);
    emit('agreementChange', isValid, name);
};

onMounted(() => {
    emit('registerValidator', name, (): boolean => validatePrivacyAgreement(props?.modelValue));
});

const cleanedText = props.agreementText
    ?.replace(/<p>/g, '') // Remove opening <p> tags
    .replace(/<\/p>/g, '<br>'); // Replace closing </p> tags with line breaks
</script>

<template>
    <div>
        <AppCheckbox
            :modelValue="modelValue"
            :name="name"
            :theme="theme"
            @update:modelValue="handleModelUpdate"
        >
            <span v-html="cleanedText"></span>
        </AppCheckbox>

        <AppErrorHint :customErrorColor="customErrorColor">
            {{ errorMessage }}
        </AppErrorHint>
    </div>
</template>
