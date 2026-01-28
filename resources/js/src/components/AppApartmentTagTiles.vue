<script lang="ts" setup>

const props = defineProps<{
    apartment?: Object;
}>();

</script>

<template>
    <ul v-if="apartment?.is_promotional || apartment?.labels?.length > 0" class="apartment-tag-tiles">
        <li
            v-if="apartment?.is_promotional"
            class="apartment-tag-tiles__el apartment-tag-tiles__el--theme--accent"
        >
            Акция
        </li>

        <li
            v-for="(item, index) in apartment?.labels"
            :key="index"
            :style="{
                        '--text-color': item.text_color,
                        '--background-color': item.bg_color,
                    }"
            class="apartment-tag-tiles__el"
        >
            {{ item.name }}
        </li>
    </ul>
</template>
