<script setup lang="ts">
import { computed, onMounted, ref, watch } from 'vue';
// @ts-ignore
import NiceSelect from '@node/nice-select2/dist/js/nice-select2';

interface Props {
    firstOptionIsSelected?: boolean;
    multiple?: boolean;
    placeholder?: string | null;
    inputClass?: string | null;
    options: string[];
    label?: string | null;
    shouldClear?: boolean | null;
    niceSelectData?: object | null;
    modelValue?: number[];
}

const props = withDefaults(defineProps<Props>(), {
    firstOptionIsSelected: true,
    multiple: false,
    placeholder: null,
    label: null,
    niceSelectData: null,
    shouldClear: false,
    options: () => [],
    modelValue: () => [],
});

const emit = defineEmits(['update:modelValue']);

const selectRef = ref<HTMLSelectElement>();
let niceSelectInstance: Object | null = null;

const hasOptions = computed(() => props.options.length > 0);
const isDisabled = computed(() => props.options?.length === 1);
const ariaLabel = computed(() => props.label || props.placeholder || '');

const getSelectedValues = (select: HTMLSelectElement) => {
    if (props.multiple) {
        return Array.from(select.selectedOptions).map((option) => option.value);
    }
    return select.value;
};

const handleChange = (event: Event) => {
    const target = event.target as HTMLSelectElement;
    const selectedValues = getSelectedValues(target);

    emit('update:modelValue', selectedValues);
};

onMounted(() => {
    niceSelectInstance = new NiceSelect(selectRef.value, props.niceSelectData);
});

watch(
    () => props.shouldClear,
    (newValue) => {
        if (newValue) {
            niceSelectInstance?.clear();
        }
    }
);
</script>

<template>
    <div class="select input-label-wrapper">
        <span class="input-label-wrapper__label">
            {{ label }}
        </span>

        <select
            ref="selectRef"
            class="input-label-wrapper__input"
            :aria-label="ariaLabel"
            :multiple="multiple"
            :disabled="isDisabled"
            :data-placeholder="placeholder"
            @change="handleChange"
        >
            <option
                v-for="(option, index) in options"
                :key="index"
                :value="option"
                :selected="firstOptionIsSelected && index === 0"
            >
                {{ option }}
            </option>
        </select>
    </div>
</template>
