<script setup lang="ts">
import ErrorHint from '@/components/ErrorHint.vue';
import { ref, onMounted, watch } from 'vue';
import { usePhoneInputMask, useNameInputMask } from '@/composables/useInputMask';
import { useInputValidation } from '@/composables/useInputValidation';

interface Props {
    inputmode?: string;
    autocomplete?: string;
    isRequired?: boolean;
    value?: string;
    name?: string;
    type?: string;
    isDisabled?: boolean;
    isReadonly?: boolean;
    placeholder?: string;
    minlength?: number;
    maxlength?: number;
    canHaveError?: boolean;
    customErrorColor?: string | null;
}

const props = withDefaults(defineProps<Props>(), {
    inputmode: 'text',
    autocomplete: 'on',
    isRequired: false,
    value: '',
    name: '',
    type: 'text',
    isDisabled: false,
    isReadonly: false,
    placeholder: '',
    minlength: 0,
    maxlength: 100,
    canHaveError: true,
    customErrorColor: null
});

const emit = defineEmits(['update:value', 'validation']);

const localValue = ref(props.value);
const inputElement = ref<HTMLInputElement>();

const { errorMessage, hasError, validatePhone, validateRequired } = useInputValidation();

const validateInput = (value: string): boolean => {
    let isValid = true;

    if (props.name === 'phone') {
        isValid = validatePhone(value);
    } else if (props.isRequired) {
        isValid = validateRequired(value);
    }

    return isValid;
};

const handleInput = (event: Event) => {
    const newValue = (event.target as HTMLInputElement).value;
    localValue.value = newValue;
    emit('update:value', newValue);
};

const handleBlur = (event: Event) => {
    const value = (event.target as HTMLInputElement).value;
    const isValid = validateInput(value);
    emit('validation', isValid);
};

const applyMasks = () => {
    if (!inputElement.value) return;

    switch (props.name) {
        case 'phone':
            usePhoneInputMask(inputElement.value);
            break;
        case 'first_name':
            useNameInputMask(inputElement.value);
            break;
    }
};

watch(() => props.value, (newValue) => {
    localValue.value = newValue;
});

onMounted(() => {
    if (inputElement.value) {
        applyMasks();
    }
});

/* TODO доделать когда будут данные по цветам*/
const inputAccentColor = '#000000';
</script>

<template>
    <input
        v-if="type === 'hidden'"
        :type="type"
        :name="name"
        :value="value"
    />

    <div
        v-else
        class="input"
        :class="{ 'has-error': hasError }"
        :style="{ '--input-accent-color': inputAccentColor }"
    >
        <label class="input__field">
            <input
                ref="inputElement"
                class="input__text"
                :class="{'required': isRequired }"
                placeholder="&nbsp;"
                :type="type"
                :name="name"
                :inputmode="inputmode"
                :minlength="minlength"
                :maxlength="maxlength"
                :autocomplete="autocomplete"
                :disabled="isDisabled"
                :readonly="isReadonly"
                :value="localValue"
                @input="handleInput"
                @blur="handleBlur"
            >
            <span class="input__label">
                {{ placeholder }}{{ isRequired ? '*' : '' }}
            </span>
        </label>

        <ErrorHint v-if="canHaveError" :customErrorColor="customErrorColor">
            {{ errorMessage }}
        </ErrorHint>
    </div>
</template>
