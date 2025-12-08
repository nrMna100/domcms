<script setup lang="ts">
import { ref, onMounted, watch } from 'vue';
import { useRangeSlider } from '@/composables/useRangeSlider';

interface Props {
    label?: string | null;
    name?: string | null;
    minValue?: number;
    maxValue?: number;
    defaultMinValue?: number;
    defaultMaxValue?: number;
    shouldClear?: boolean | null;
    format?: Object | null;
}

const props = withDefaults(defineProps<Props>(), {
    label: null,
    name: null,
    minValue: 0,
    maxValue: 0,
    defaultMinValue: 0,
    defaultMaxValue: 0,
    format: null,
    shouldClear: false,
});

const emit = defineEmits<{
    'update:minValue': [value: number];
    'update:maxValue': [value: number];
    change: [min: number, max: number];
}>();

const lowerInputRef = ref<HTMLInputElement>();
const upperInputRef = ref<HTMLInputElement>();
const sliderLineRef = ref<HTMLElement>();

const { noUiSliderObj, initSlider, currentValues } = useRangeSlider({
    handlesValues: [props.minValue, props.maxValue],
    format: props.format,
    lowerInputRef,
    upperInputRef,
    sliderLineRef,
});

onMounted(() => {
    initSlider();
});

watch(currentValues, (newValues) => {
    emit('update:minValue', newValues[0]);
    emit('update:maxValue', newValues[1]);
    emit('change', newValues[0], newValues[1]);
});

watch(
    () => props.shouldClear,
    (newValue) => {
        if (newValue) {
            noUiSliderObj.value?.set([props.defaultMinValue, props.defaultMaxValue]);
        }
    }
);
</script>

<template>
    <div class="input-label-wrapper">
        <span v-if="label" class="input-label-wrapper__label">
            {{ label }}
        </span>

        <div class="range-slider input-label-wrapper__input">
            <div class="range-slider__inputs">
                <label class="range-slider__input">
                    <span class="range-slider__input-prefix">от</span>
                    <input
                        ref="lowerInputRef"
                        type="text"
                        class="range-slider__entity"
                        :name="`min-${name}`"
                    />
                </label>

                <label class="range-slider__input">
                    <span class="range-slider__input-prefix">до</span>
                    <input
                        ref="upperInputRef"
                        type="text"
                        class="range-slider__entity"
                        :name="`max-${name}`"
                    />
                </label>
            </div>

            <div class="noUi-range-slider range-slider__slider">
                <div ref="sliderLineRef" class="noUi-range-slider__entity"></div>
            </div>
        </div>
    </div>
</template>
