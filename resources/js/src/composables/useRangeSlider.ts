import noUiSlider, { API } from 'nouislider';
import { ref, onUnmounted } from 'vue';
// @ts-ignore
import wNumb from 'wnumb';

export interface RangeSliderParams {
    element: HTMLElement;
    handlesValues: [number, number];
    format?: Object | null;
}

export function useRangeSlider(params: RangeSliderParams) {
    const noUiSliderObj = ref<API | null>(null);
    const rangeLowerInput = ref<HTMLInputElement | null>(null);
    const rangeUpperInput = ref<HTMLInputElement | null>(null);
    const rangeSliderLine = ref<HTMLElement | null>(null);

    const currentValues = ref<[number, number]>(params.handlesValues);

    const initSlider = (
        lowerInput: HTMLInputElement,
        upperInput: HTMLInputElement,
        sliderLine: HTMLElement
    ) => {
        rangeLowerInput.value = lowerInput;
        rangeUpperInput.value = upperInput;
        rangeSliderLine.value = sliderLine;

        // Set initial values
        rangeLowerInput.value.value = params.handlesValues[0].toString();
        rangeUpperInput.value.value = params.handlesValues[1].toString();
        rangeSliderLine.value.dataset.min = params.handlesValues[0].toString();
        rangeSliderLine.value.dataset.max = params.handlesValues[1].toString();

        // Initialize noUiSlider
        noUiSliderObj.value = noUiSlider.create(rangeSliderLine.value, {
            start: [params.handlesValues[0], params.handlesValues[1]],
            connect: true,
            format: wNumb(params.format),
            handleAttributes: [
                { 'aria-label': 'Левый ползунок' },
                { 'aria-label': 'Правый ползунок' },
            ],
            range: {
                min: Number(rangeSliderLine.value.dataset.min),
                max: Number(rangeSliderLine.value.dataset.max),
            },
        });

        // Handle input changes
        rangeLowerInput.value.addEventListener('change', (e) => {
            const target = e.currentTarget as HTMLInputElement;
            noUiSliderObj.value?.set([target.value, null]);
        });

        rangeUpperInput.value.addEventListener('change', (e) => {
            const target = e.currentTarget as HTMLInputElement;
            noUiSliderObj.value?.set([null, target.value]);
        });

        // Handle slider updates
        noUiSliderObj.value.on('update', (values: (string | number)[], handle: number) => {
            const value = values[handle].toString();

            if (handle === 0 && rangeLowerInput.value) {
                rangeLowerInput.value.value = value;
                resizeInput(rangeLowerInput.value);
                currentValues.value = [Number(value), currentValues.value[1]];
            } else if (handle === 1 && rangeUpperInput.value) {
                rangeUpperInput.value.value = value;
                resizeInput(rangeUpperInput.value);
                currentValues.value = [currentValues.value[0], Number(value)];
            }
        });

        // Add input resize listeners
        [rangeLowerInput.value, rangeUpperInput.value].forEach((input) => {
            if (input) {
                input.addEventListener('input', () => resizeInput(input));
                input.addEventListener('blur', () => resizeInput(input));
                resizeInput(input); // Initial resize
            }
        });
    };

    const resizeInput = (input: HTMLInputElement) => {
        input.style.width = input.value.length + 2 + 'ch';
    };

    const setValues = (values: [number, number]) => {
        if (noUiSliderObj.value) {
            noUiSliderObj.value.set(values);
            currentValues.value = values;
        }
    };

    const destroy = () => {
        if (noUiSliderObj.value) {
            noUiSliderObj.value.destroy();
            noUiSliderObj.value = null;
        }
    };

    onUnmounted(() => {
        destroy();
    });

    return {
        initSlider,
        setValues,
        destroy,
        currentValues,
        getLine: () => rangeSliderLine.value,
        getLowerInput: () => rangeLowerInput.value,
        getUpperInput: () => rangeUpperInput.value,
    };
}
