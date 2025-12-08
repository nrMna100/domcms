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

    const initSlider = () => {
        initializeInputs();
        createSlider();
        setupEventHandlers();
    };

    const initializeInputs = () => {
        if (
            !params.lowerInputRef.value ||
            !params.upperInputRef.value ||
            !params.sliderLineRef.value
        )
            return;

        const [min, max] = params.handlesValues;

        params.lowerInputRef.value.value = min.toString();
        params.upperInputRef.value.value = max.toString();
        params.sliderLineRef.value.dataset.min = min.toString();
        params.sliderLineRef.value.dataset.max = max.toString();

        [params.lowerInputRef.value, params.upperInputRef.value].forEach((input) =>
            resizeInput(input)
        );
    };

    const createSlider = () => {
        if (!params.sliderLineRef.value) return;

        noUiSliderObj.value = noUiSlider.create(params.sliderLineRef.value, {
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
        noUiSliderObj.value.on('change', handleSliderChange);
    };

    const setupEventHandlers = () => {
        if (!params.lowerInputRef.value || !params.upperInputRef.value) return;

        const createChangeHandler = (isLower: boolean) => (event: Event) => {
            const target = event.currentTarget as HTMLInputElement;
            noUiSliderObj.value?.set(isLower ? [target.value, null] : [null, target.value]);
        };

        const createResizeHandler = () => (event: Event) => {
            const target = event.currentTarget as HTMLInputElement;
            resizeInput(target);
        };

        registerHandlers(params.lowerInputRef.value, {
            change: createChangeHandler(true),
            input: createResizeHandler(),
            blur: createResizeHandler(),
        });

        registerHandlers(params.upperInputRef.value, {
            change: createChangeHandler(false),
            input: createResizeHandler(),
            blur: createResizeHandler(),
        });
    };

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

    const handleSliderUpdate = (values: (string | number)[], handle: number) => {
        const value = values[handle].toString();
        const input = handle === 0 ? params.lowerInputRef.value : params.upperInputRef.value;

        if (input) {
            input.value = value;
            resizeInput(input);
        }
    };
    const handleSliderChange = (values: (string | number)[], handle: number) => {
        const value = values[handle].toString();

        const input = handle === 0 ? params.lowerInputRef.value : params.upperInputRef.value;
        if (!input) return;

        input.value = value;
        resizeInput(input);

        const cleanValue = parseFloat(value.replace(/\s/g, '').replace(',', '.'));

        currentValues.value =
            handle === 0
                ? [cleanValue, currentValues.value[1]]
                : [currentValues.value[0], cleanValue];
    };

    return {
        noUiSliderObj,
        initSlider,
        currentValues,
    };
}
