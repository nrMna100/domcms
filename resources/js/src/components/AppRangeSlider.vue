<script setup lang="ts">
import { ref, onMounted, watch, nextTick } from 'vue';
import { useRangeSlider } from '@/composables/useRangeSlider';

interface Props {
    label?: string | null;
    name?: string | null;
    minValue?: number;
    maxValue?: number;
    format?: Object | null;
}

const props = withDefaults(defineProps<Props>(), {
    label: null,
    name: null,
    minValue: 0,
    maxValue: 0,
    format: null,
});

const emit = defineEmits<{
    'update:minValue': [value: number];
    'update:maxValue': [value: number];
    change: [min: number, max: number];
}>();

// Template refs
const lowerInputRef = ref<HTMLInputElement>();
const upperInputRef = ref<HTMLInputElement>();
const sliderLineRef = ref<HTMLElement>();

// Composable
const {
    initSlider,
    setValues,
    currentValues,
    destroy: destroySlider,
} = useRangeSlider({
    element: sliderLineRef.value!,
    handlesValues: [props.minValue, props.maxValue],
    format: props.format,
});

// Initialize slider when component is mounted
onMounted(() => {
    if (lowerInputRef.value && upperInputRef.value && sliderLineRef.value) {
        initSlider(lowerInputRef.value, upperInputRef.value, sliderLineRef.value);

        // Watch for value changes from the slider
        watch(currentValues, (newValues) => {
            emit('update:minValue', newValues[0]);
            emit('update:maxValue', newValues[1]);
            emit('change', newValues[0], newValues[1]);
        });
    }
});

// Watch for external prop changes
watch(
    () => [props.minValue, props.maxValue],
    ([newMin, newMax]) => {
        if (currentValues.value[0] !== newMin || currentValues.value[1] !== newMax) {
            setValues([newMin as number, newMax as number]);
        }
    }
);
</script>

<template>
    <div class="input-label-wrapper">
        <span class="input-label-wrapper__label">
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
