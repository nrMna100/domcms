<script setup lang="ts">

const props = defineProps<{
    customErrorColor?: string,
}>();

</script>

<template>
      <span
          class="error-hint"
          :style="{ color: customErrorColor }"
      >
            <slot/>
        </span>
</template>
