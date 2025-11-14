<script setup lang="ts">

const props = defineProps<{
    customErrorColor?: string,
}>();

</script>

<template>
      <span
          class="error-hint"
          :style="{ '--custom-color': customErrorColor }"
      >
            <slot/>
        </span>
</template>
