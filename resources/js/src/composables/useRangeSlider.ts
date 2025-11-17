import noUiSlider, { API } from 'nouislider';
import { ref, onUnmounted, watch, type Ref } from 'vue';
// @ts-ignore
import wNumb from 'wnumb';

export interface RangeSliderParams {
    handlesValues: [number, number];
    format?: Object | null;
    lowerInputRef: Ref<HTMLInputElement | undefined>;
    upperInputRef: Ref<HTMLInputElement | undefined>;
    sliderLineRef: Ref<HTMLElement | undefined>;
}

type EventHandler = (e: Event) => void;

export function useRangeSlider(params: RangeSliderParams) {
    const noUiSliderObj = ref<API | null>(null);
    const currentValues = ref<[number, number]>(params.handlesValues);

    const eventRegistry = new Map<HTMLInputElement, Map<string, EventHandler>>();

    const resizeInput = (input: HTMLInputElement) => {
        input.style.width = `${Math.max(input.value.length, 4) + 2}ch`;
    };

    const registerHandlers = (input: HTMLInputElement, handlers: Record<string, EventHandler>) => {
        const inputHandlers = new Map<string, EventHandler>();

        Object.entries(handlers).forEach(([event, handler]) => {
            input.addEventListener(event, handler);
            inputHandlers.set(event, handler);
        });

        eventRegistry.set(input, inputHandlers);
    };

    const unregisterAllHandlers = () => {
        eventRegistry.forEach((handlers, input) => {
            handlers.forEach((handler, event) => {
                input.removeEventListener(event, handler);
            });
        });
        eventRegistry.clear();
    };

    const initializeInputs = () => {
        const { lowerInputRef, upperInputRef, sliderLineRef } = params;

        if (!lowerInputRef.value || !upperInputRef.value || !sliderLineRef.value) return;

        const [min, max] = params.handlesValues;

        lowerInputRef.value.value = min.toString();
        upperInputRef.value.value = max.toString();
        sliderLineRef.value.dataset.min = min.toString();
        sliderLineRef.value.dataset.max = max.toString();

        [lowerInputRef.value, upperInputRef.value].forEach((input) => resizeInput(input));
    };

    const createSlider = () => {
        const { sliderLineRef } = params;
        if (!sliderLineRef.value) return;

        noUiSliderObj.value = noUiSlider.create(sliderLineRef.value, {
            start: params.handlesValues,
            connect: true,
            format: wNumb(params.format),
            handleAttributes: [
                { 'aria-label': 'Левый ползунок' },
                { 'aria-label': 'Правый ползунок' },
            ],
            range: {
                min: params.handlesValues[0],
                max: params.handlesValues[1],
            },
        });

        noUiSliderObj.value.on('update', handleSliderUpdate);
    };

    const setupEventHandlers = () => {
        const { lowerInputRef, upperInputRef } = params;
        if (!lowerInputRef.value || !upperInputRef.value) return;

        // Handler factories
        const createChangeHandler = (isLower: boolean) => (event: Event) => {
            const target = event.currentTarget as HTMLInputElement;
            noUiSliderObj.value?.set(isLower ? [target.value, null] : [null, target.value]);
        };

        const createResizeHandler = () => (event: Event) => {
            const target = event.currentTarget as HTMLInputElement;
            resizeInput(target);
        };

        // Register handlers for both inputs
        registerHandlers(lowerInputRef.value, {
            change: createChangeHandler(true),
            input: createResizeHandler(),
            blur: createResizeHandler(),
        });

        registerHandlers(upperInputRef.value, {
            change: createChangeHandler(false),
            input: createResizeHandler(),
            blur: createResizeHandler(),
        });
    };

    const handleSliderUpdate = (values: (string | number)[], handle: number) => {
        const { lowerInputRef, upperInputRef } = params;
        const value = values[handle].toString();

        const input = handle === 0 ? lowerInputRef.value : upperInputRef.value;
        if (!input) return;

        input.value = value;
        resizeInput(input);

        // Update current values with clean numbers
        const cleanValue = Number(value.replace(/\s/g, ''));
        currentValues.value =
            handle === 0
                ? [cleanValue, currentValues.value[1]]
                : [currentValues.value[0], cleanValue];
    };

    const initSlider = () => {
        const { lowerInputRef, upperInputRef, sliderLineRef } = params;

        if (lowerInputRef.value && upperInputRef.value && sliderLineRef.value) {
            initializeInputs();
            createSlider();
            setupEventHandlers();
        }
    };

    const setValues = (values: [number, number]) => {
        noUiSliderObj.value?.set(values);
        currentValues.value = values;
    };

    const destroy = () => {
        unregisterAllHandlers();
        noUiSliderObj.value?.destroy();
    };

    onUnmounted(destroy);

    return {
        initSlider,
        setValues,
        currentValues,
    };
}
