<script setup lang="ts">
import HeaderData = App.Data.HeaderData;
import { PropType } from 'vue';

const props = defineProps({
    headerData: Object as PropType<HeaderData>,
});
</script>

<template>
    <div class="anchors-menu" v-if="headerData?.menu?.length > 0">
        <div class="container">
            <nav>
                <ul class="anchors-menu__list">
                    <li v-for="item in headerData.menu">
                        <a class="anchors-menu__link"
                           :href="`#${item.url}`"
                        >
                            {{ item.label }}
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</template>
