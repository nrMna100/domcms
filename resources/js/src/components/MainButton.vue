<script lang="ts" setup>
import { computed, useSlots } from 'vue';

interface Props {
    theme?: 'dark' | 'hollow';
    label?: string;
    isLink?: boolean;
    ariaLabel?: string;
    colors?: Object;
    buttonData?: {
        type?: string;
        hasPreloader?: boolean;
        disabled?: boolean;
        isLoading?: boolean;
    };
    linkData?: {
        href?: string;
        target?: string;
    };
    dataAttr?: Record<string, any>;
    modalData?: Object;
}

const props = withDefaults(defineProps<Props>(), {
    theme: 'dark',
    isLink: false,
    buttonData: () => ({}),
    linkData: () => ({}),
    dataAttr: () => ({}),
});

// Computed properties
const tag = computed(() => (props.isLink ? 'a' : 'button'));
const btnClasses = computed(() => [
    `btn--theme--${props.theme}`,
    {
        'btn--loading': showPreloader.value && (props.buttonData.isLoading || isSubmitting.value),
        'btn--disabled': disabled.value,
    },
]);

// Enhanced preloader logic
const showPreloader = computed(() => !props.isLink && props.buttonData.hasPreloader);
const isSubmitting = computed(() => props.buttonData.isLoading || false);

// Link specific
const href = computed(() => (props.isLink ? props.linkData.href || '#' : undefined));
const target = computed(() => (props.isLink ? props.linkData.target || '_self' : undefined));

// Button specific
const type = computed(() => (!props.isLink ? props.buttonData.type || 'button' : undefined));
const disabled = computed(() => {
    if (props.isLink) return undefined;
    return props.buttonData.disabled || isSubmitting.value;
});

// Data attributes
const dataAttributes = computed(() => {
    const attributes: Record<string, any> = {};

    // Regular data attributes
    if (props.dataAttr && Object.keys(props.dataAttr).length > 0) {
        Object.entries(props.dataAttr).forEach(([key, value]) => {
            attributes[`data-${key}`] = value;
        });
    }

    // Add loading state as data attribute if needed
    if (isSubmitting.value) {
        attributes['data-loading'] = 'true';
    }

    return attributes;
});

const emit = defineEmits(['open-modal']);

function handleClick() {
    if (props.modalData) {
        emit('open-modal', props.modalData);
    }
}

const slots = useSlots();
const hasIconSlot = computed(() => !!slots.icon);
</script>

<template>
    <component
        :is="tag"
        :aria-label="ariaLabel"
        :class="btnClasses"
        :disabled="disabled"
        :href="href"
        :target="target"
        :type="type"
        class="btn"
        v-bind="dataAttributes"
        @click="handleClick"
        :style="{
            '--button-label-color': colors?.labelColor,
            '--button-background-color': colors?.backgroundColor,
            '--button-border-color': colors?.borderColor,
            '--button-icon-fill-color': colors?.iconFillColor,
            '--button-icon-border-color': colors?.iconBorderColor,

            '--button-label-hover-color': colors?.labelHoverColor,
            '--button-background-hover-color': colors?.backgroundHoverColor,
            '--button-border-hover-color': colors?.borderHoverColor,
            '--button-icon-fill-hover-color': colors?.iconFillHoverColor,
            '--button-icon-border-hover-color': colors?.iconBorderHoverColor,
        }"
    >
        <span class="btn__icon" v-if="hasIconSlot">
            <slot name="icon"></slot>
        </span>

        <span :class="{ 'btn__label--hidden': isSubmitting }" class="btn__label">
            {{ label }}
        </span>

        <span
            v-if="showPreloader"
            :class="{ 'btn__preloader--active': isSubmitting }"
            class="btn__preloader"
        >
            <span class="btn__preloader-el"></span>
            <span class="btn__preloader-el"></span>
            <span class="btn__preloader-el"></span>
        </span>
    </component>
</template>
