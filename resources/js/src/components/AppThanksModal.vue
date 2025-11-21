<script setup lang="ts">
const props = defineProps({
    settingsData: Object,
});
</script>

<template>
    <div class="modal">
        <p class="modal__title">
            {{ settingsData?.form_success_title }}
        </p>
        <p class="modal__subtitle">
            {{ settingsData?.form_success_subtitle }}
        </p>
    </div>
</template>
