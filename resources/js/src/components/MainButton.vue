<script setup lang="ts">
import { computed } from 'vue';

interface Props {
    theme?: 'dark' | 'hollow';
    label?: string;
    isLink?: boolean;
    ariaLabel?: string;
    buttonData?: {
        type?: string;
        hasPreloader?: boolean;
        disabled?: boolean;
    };
    linkData?: {
        href?: string;
        target?: string;
    };
    dataAttr?: Record<string, any>;
}

const props = withDefaults(defineProps<Props>(), {
    theme: 'dark',
    isLink: false,
    buttonData: () => ({}),
    linkData: () => ({}),
    dataAttr: () => ({})
});

// Computed properties
const tag = computed(() => props.isLink ? 'a' : 'button');
const btnClasses = computed(() => [`btn--theme--${props.theme}`]);
const showPreloader = computed(() => !props.isLink && (props.buttonData.type === 'submit' || props.buttonData.hasPreloader));

// Link specific
const href = computed(() => props.isLink ? props.linkData.href || '#' : undefined);
const target = computed(() => props.isLink ? props.linkData.target || '_self' : undefined);

// Button specific
const type = computed(() => !props.isLink ? props.buttonData.type || 'button' : undefined);
const disabled = computed(() => !props.isLink ? props.buttonData.disabled || false : undefined);

// Data attributes
const dataAttributes = computed(() => {
    const attributes: Record<string, any> = {};

    // Regular data attributes
    if (props.dataAttr && Object.keys(props.dataAttr).length > 0) {
        Object.entries(props.dataAttr).forEach(([key, value]) => {
            attributes[`data-${key}`] = value;
        });
    }

    return attributes;
});
</script>

<template>
    <component
        :is="tag"
        class="btn"
        :class="btnClasses"
        :href="href"
        :target="target"
        :type="type"
        :disabled="disabled"
        :aria-label="ariaLabel"
        v-bind="dataAttributes"
    >
        <span class="btn__label">
            {{ label }}
        </span>

        <span
            v-if="showPreloader"
            class="btn__preloader"
        >
            <span class="btn__preloader-el"></span>
            <span class="btn__preloader-el"></span>
        </span>
    </component>
</template>
