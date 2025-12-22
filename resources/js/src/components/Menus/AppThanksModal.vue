<script setup lang="ts">
const props = defineProps({
    settingsData: Object,
});
</script>

<template>
    <div class="modal">
        <p class="title-h2">
            {{ settingsData?.form_success_title }}
        </p>
        <p class="modal__subtitle text">
            {{ settingsData?.form_success_subtitle }}
        </p>
    </div>
</template>
