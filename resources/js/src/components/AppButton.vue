<script lang="ts" setup>
import { computed, useSlots } from 'vue';

interface Colors {
    labelColor?: string;
    backgroundColor?: string;
    borderColor?: string;
    iconFillColor?: string;
    iconBorderColor?: string;
    labelHoverColor?: string;
    backgroundHoverColor?: string;
    borderHoverColor?: string;
    iconFillHoverColor?: string;
    iconBorderHoverColor?: string;
}

interface Props {
    theme?: 'dark' | 'hollow';
    label?: string;
    isLink?: boolean;
    ariaLabel?: string;
    colors?: Colors;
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
    modalData?: Object;
    labelPostfix?: string | number;
}

const props = withDefaults(defineProps<Props>(), {
    theme: 'dark',
    isLink: false,
    buttonData: () => ({
        type: 'button',
        hasPreloader: false,
        disabled: false,
        isLoading: false,
    }),
    linkData: () => ({
        href: '/',
        target: '_self',
    }),
});

const emit = defineEmits(['open-modal']);

const tag = computed(() => (props.isLink ? 'a' : 'button'));

const buttonProps = computed(() => {
    if (props.isLink) return null;

    return {
        type: props.buttonData.type,
        disabled: props.buttonData.disabled || props.buttonData.isLoading,
        isLoading: props.buttonData.isLoading,
        hasPreloader: props.buttonData.hasPreloader,
    };
});

const linkProps = computed(() => {
    if (!props.isLink) return null;

    return {
        href: props.linkData.href,
        target: props.linkData.target,
    };
});

const btnClasses = computed(() => [
    `btn--theme--${props.theme}`,
    {
        'btn--loading': buttonProps.value?.hasPreloader && buttonProps.value?.isLoading,
    },
]);

const slots = useSlots();
const hasIconSlot = computed(() => !!slots.icon);

function handleClick() {
    if (props.modalData) {
        emit('open-modal', props.modalData);
    }
}
</script>

<template>
    <component
        class="btn"
        :class="btnClasses"
        :is="tag"
        :aria-label="ariaLabel"
        :disabled="buttonProps?.disabled"
        :href="linkProps?.href"
        :target="linkProps?.target"
        :type="buttonProps?.type"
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
        @click="handleClick"
    >
        <span class="btn__icon" v-if="hasIconSlot">
            <slot name="icon"></slot>
        </span>

        <span class="btn__label">
            {{ label }}

            <span v-if="labelPostfix">
                {{ labelPostfix }}
            </span>
        </span>

        <span v-if="buttonProps?.hasPreloader" class="btn__preloader">
            <span class="btn__preloader-el"></span>
            <span class="btn__preloader-el"></span>
            <span class="btn__preloader-el"></span>
        </span>
    </component>
</template>
