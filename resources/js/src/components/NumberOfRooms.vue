<script setup lang="ts">
import { defineProps, defineEmits } from 'vue';

interface Props {
    label?: string | null;
    rooms: number[];
    modelValue?: number[];
}

const props = withDefaults(defineProps<Props>(), {
    label: null,
    rooms: () => [],
    modelValue: () => [],
});

const emit = defineEmits(['update:modelValue']);

const formatRoomLabel = (room: number): string => {
    return room === 0 ? 'Студия' : room.toString();
};

const handleRoomChange = (room: number, event: Event): void => {
    const target = event.target as HTMLInputElement;
    const selectedRooms = [...props.modelValue];

    if (target.checked) {
        selectedRooms.push(room);
    } else {
        const index = selectedRooms.indexOf(room);
        if (index > -1) {
            selectedRooms.splice(index, 1);
        }
    }

    emit('update:modelValue', selectedRooms);
};
</script>

<template>
    <div class="input-label-wrapper">
        <span v-if="label" class="input-label-wrapper__label">
            {{ label }}
        </span>

        <div class="number-of-rooms input-label-wrapper__input">
            <label class="number-of-rooms__el" v-for="room in rooms" :key="room">
                <input
                    class="number-of-rooms__el-checkbox"
                    name="number-of-rooms[]"
                    type="checkbox"
                    :value="room"
                    :checked="rooms.length === 1 ? true : modelValue?.includes(room)"
                    :disabled="rooms.length === 1"
                    @change="handleRoomChange(room, $event)"
                />
                <span class="number-of-rooms__el-label">
                    {{ formatRoomLabel(room) }}
                </span>
            </label>
        </div>
    </div>
</template>
