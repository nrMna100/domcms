<script setup lang="ts">
import { computed, onMounted, ref } from 'vue';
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
}

const props = withDefaults(defineProps<Props>(), {
    firstOptionIsSelected: true,
    multiple: false,
    placeholder: null,
    label: null,
    niceSelectData: null,
});

const selectRef = ref<HTMLInputElement>();

const hasOptions = computed(() => {
    return props.options.length > 0;
});

const isDisabled = computed(() => {
    return props.options?.length === 1;
});

const ariaLabel = computed(() => {
    return props.label || props.placeholder || '';
});

onMounted(() => {
    new NiceSelect(selectRef.value, props.niceSelectData);
});
</script>

<template>
    <div class="select input-label-wrapper" :style="{ '--input-accent-color': '#000000' }">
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
