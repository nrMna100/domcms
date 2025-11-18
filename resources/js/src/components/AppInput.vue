<script lang="ts" setup>
import ErrorHint from '@/components/ErrorHint.vue';
import { onMounted, ref, watch } from 'vue';
import { useNameInputMask, usePhoneInputMask } from '@/composables/useInputMask';
import { useInputValidation } from '@/composables/useInputValidation';

interface Props {
    inputmode?: string;
    autocomplete?: string;
    isRequired?: boolean;
    modelValue?: string;
    name?: string;
    type?: string;
    isDisabled?: boolean;
    isReadonly?: boolean;
    placeholder?: string;
    minlength?: number;
    maxlength?: number;
    customErrorColor?: string | null;
}

const props = withDefaults(defineProps<Props>(), {
    inputmode: 'text',
    autocomplete: 'on',
    isRequired: false,
    modelValue: '',
    name: '',
    type: 'text',
    isDisabled: false,
    isReadonly: false,
    placeholder: '',
    minlength: 0,
    maxlength: 100,
    customErrorColor: null,
});

const emit = defineEmits(['validation', 'registerValidator', 'update:modelValue']);

const inputRef = ref<HTMLInputElement>();

const { errorMessage, hasError, validatePhone, validateRequired } = useInputValidation();

const validateInput = (): boolean => {
    if (props.name === 'phone') {
        return validatePhone(props.modelValue || '');
    } else if (props.isRequired) {
        return validateRequired(props.modelValue || '');
    }
    return true;
};

const handleInput = (event: Event) => {
    emit('update:modelValue', (event.target as HTMLInputElement).value);
};
const handleBlur = () => {
    const isValid = validateInput();
    emit('validation', isValid, props.name);
};

const applyMasks = () => {
    if (!inputRef.value) return;

    if (props.name === 'phone') {
        usePhoneInputMask(inputRef.value);
    } else if (props.name === 'first_name') {
        useNameInputMask(inputRef.value);
    }
};

onMounted(() => {
    applyMasks();

    emit('registerValidator', props.name, validateInput);
});

/* TODO доделать когда будут данные по цветам*/
const inputAccentColor = '#000000';

const inputLabel = props.placeholder + (props.isRequired ? '*' : '');
</script>

<template>
    <input v-if="type === 'hidden'" :name="name" :type="type" :value="modelValue" />

    <div
        v-else
        :class="{ 'has-error': hasError }"
        :style="{ '--input-accent-color': inputAccentColor }"
        class="input"
    >
        <label class="input__field">
            <input
                ref="inputRef"
                :autocomplete="autocomplete"
                :class="{ required: isRequired }"
                :disabled="isDisabled"
                :inputmode="inputmode"
                :maxlength="maxlength"
                :minlength="minlength"
                :name="name"
                :readonly="isReadonly"
                :type="type"
                :value="modelValue"
                class="input__text"
                placeholder="&nbsp;"
                @blur="handleBlur"
                @input="handleInput"
            />
            <span class="input__label"> {{ inputLabel }} </span>
        </label>

        <ErrorHint :customErrorColor="customErrorColor">
            {{ errorMessage }}
        </ErrorHint>
    </div>
</template>
