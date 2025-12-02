<script setup lang="ts">
interface Props {
    size?: string;
    color?: string;
    label?: string | null;
}

const props = withDefaults(defineProps<Props>(), {
    size: 'small',
    color: 'grey',
    label: null,
});
</script>

<template>
    <button
        class="reset-filter-btn js-reset-filter-btn"
        :class="`reset-filter-btn__label--size--${size} reset-filter-btn__label--color--${color}`"
        type="button"
        disabled
    >
        <span class="reset-filter-btn__label">
            {{ label }}
        </span>
        <svg
            class="reset-filter-btn__icon"
            xmlns="http://www.w3.org/2000/svg"
            width="24"
            height="24"
            viewBox="0 0 24 24"
            fill="none"
        >
            <path
                fill-rule="evenodd"
                clip-rule="evenodd"
                d="M17.5304 7.53033C17.8233 7.23744 17.8233 6.76256 17.5304 6.46967C17.2375 6.17678 16.7626 6.17678 16.4698 6.46967L12.0001 10.9393L7.63092 6.57017C7.33802 6.27728 6.86315 6.27728 6.57026 6.57017C6.27737 6.86307 6.27736 7.33794 6.57026 7.63083L10.9394 12L6.57026 16.3692C6.27736 16.6621 6.27736 17.1369 6.57026 17.4298C6.86315 17.7227 7.33802 17.7227 7.63092 17.4298L12.0001 13.0607L16.4698 17.5303C16.7626 17.8232 17.2375 17.8232 17.5304 17.5303C17.8233 17.2374 17.8233 16.7626 17.5304 16.4697L13.0607 12L17.5304 7.53033Z"
                fill="#FF563A"
            />
        </svg>
    </button>
</template>
