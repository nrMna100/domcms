<script setup lang="ts">

const { theme = 'black' } = defineProps<{
    theme?: "black" | "white";
    modelValue?: boolean;
    name?: string
}>();

const emit = defineEmits<{
    'update:modelValue': [value: boolean];
    change: [event: Event];
}>();

const handleChange = (event: Event) => {
    const isChecked = (event.target as HTMLInputElement).checked;
    emit('update:modelValue', isChecked);
    emit('change', event);
};
</script>

<template>
    <label
        class="checkbox"
        :class="`checkbox--theme--${theme}`"
    >
        <input
            class="checkbox__input"
            type="checkbox"
            :name="name"
            :checked="modelValue"
            @change="handleChange"
        >
        <span class="checkbox__custom">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
              <path d="M6.33356 12L3 8.49991L3.95225 7.50009L6.33457 9.99859L6.33356 9.99965L12.0477 4L13 4.99982L7.28581 11.0002L6.33423 11.9993L6.33356 12Z"
                    fill="#FCFCFC" />
            </svg>
          </span>

        <span class="checkbox__text">
            <slot/>
        </span>
    </label>
</template>
