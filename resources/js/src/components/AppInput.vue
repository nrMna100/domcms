<script lang="ts" setup>
import ErrorHint from '@/components/ErrorHint.vue';
import { onMounted, ref, watch } from 'vue';
import { useNameInputMask, usePhoneInputMask } from '@/composables/useInputMask';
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
    customErrorColor: null,
});

const emit = defineEmits(['validation', 'registerValidator']);

const localValue = ref(props.value);
const inputElement = ref<HTMLInputElement>();

const { errorMessage, hasError, validatePhone, validateRequired } = useInputValidation();

const validateInput = (): boolean => {
    let isValid = true;

    if (props.name === 'phone') {
        isValid = validatePhone(localValue.value);
    } else if (props.isRequired) {
        isValid = validateRequired(localValue.value);
    }

    return isValid;
};

const handleInput = (event: Event) => {
    localValue.value = (event.target as HTMLInputElement).value;
};

const handleBlur = () => {
    const isValid = validateInput();
    emit('validation', isValid, props.name);
};

const applyMasks = () => {
    if (!inputElement.value) return;

    if (props.name === 'phone') {
        usePhoneInputMask(inputElement.value);
    } else if (props.isRequired) {
        useNameInputMask(inputElement.value);
    }
};

watch(
    () => props.value,
    (newValue) => {
        localValue.value = newValue;
    }
);

onMounted(() => {
    applyMasks();

    emit('registerValidator', props.name, validateInput);
});

/* TODO доделать когда будут данные по цветам*/
const inputAccentColor = '#000000';

const inputLabel = props.placeholder + (props.isRequired ? '*' : '');
</script>

<template>
    <input v-if="type === 'hidden'" :name="name" :type="type" :value="value" />

    <div
        v-else
        :class="{ 'has-error': hasError }"
        :style="{ '--input-accent-color': inputAccentColor }"
        class="input"
    >
        <label class="input__field">
            <input
                ref="inputElement"
                :autocomplete="autocomplete"
                :class="{ required: isRequired }"
                :disabled="isDisabled"
                :inputmode="inputmode"
                :maxlength="maxlength"
                :minlength="minlength"
                :name="name"
                :readonly="isReadonly"
                :type="type"
                :value="localValue"
                class="input__text"
                placeholder="&nbsp;"
                @blur="handleBlur"
                @input="handleInput"
            />
            <span class="input__label"> {{ inputLabel }} </span>
        </label>

        <ErrorHint v-if="canHaveError" :customErrorColor="customErrorColor">
            {{ errorMessage }}
        </ErrorHint>
    </div>
</template>
