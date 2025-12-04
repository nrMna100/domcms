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
    niceSelectData?: object | null;
    modelValue?: number[];
}

const props = withDefaults(defineProps<Props>(), {
    firstOptionIsSelected: true,
    multiple: false,
    placeholder: null,
    label: null,
    niceSelectData: null,
    options: () => [],
    modelValue: () => [],
});

const emit = defineEmits(['update:modelValue', 'nice-select-init']);

const selectRef = ref<HTMLSelectElement>();

const hasOptions = computed(() => {
    return props.options.length > 0;
});

const isDisabled = computed(() => {
    return props.options?.length === 1;
});

const ariaLabel = computed(() => {
    return props.label || props.placeholder || '';
});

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
    // Create NiceSelect instance
    const niceSelectInstance = new NiceSelect(selectRef.value, props.niceSelectData);

    // Emit the instance to parent
    emit('nice-select-init', niceSelectInstance);
});

// let niceSelect = null;
// onMounted(() => {
//     niceSelect = new NiceSelect(selectRef.value, props.niceSelectData);
// });
//
// watch(
//     () => props.modelValue,
//     (newValue) => {
//         if (newValue.length === 0 && niceSelect !== null) {
//             niceSelect.clear();
//         }
//     }
// );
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
