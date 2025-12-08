<script setup lang="ts">
interface Props {
    name?: string | null;
    label?: string | null;
    modelValue?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    name: null,
    label: null,
    modelValue: false,
});

const emit = defineEmits(['update:modelValue']);

const handleChange = (event: Event) => {
    emit('update:modelValue', (event.target as HTMLInputElement).checked);
};
</script>

<template>
    <label class="switch">
        <span class="switch__entity">
            <input
                class="switch__checkbox"
                :name="name"
                type="checkbox"
                :checked="modelValue"
                @change="handleChange"
            />
        </span>

        <span v-if="label" class="switch__label">
            {{ label }}
        </span>
    </label>
</template>
