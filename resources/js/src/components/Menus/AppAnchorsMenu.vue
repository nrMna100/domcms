<script setup lang="ts">
import HeaderData = App.Data.HeaderData;
import { PropType } from 'vue';
import Menu from '@/classes/Menu';

const props = defineProps({
    headerData: Object as PropType<HeaderData>,
    menu: Object,
});

function scrollTo(event: Event) {
    props?.menu?.close();

    setTimeout(() => {
        document.getElementById(event.target?.hash?.substring(1))?.scrollIntoView({
            behavior: 'smooth',
            block: 'start',
        });
    }, 300);
}
</script>

<template>
    <div class="anchors-menu" v-if="headerData?.menu?.length > 0">
        <div class="container">
            <nav>
                <ul class="anchors-menu__list">
                    <li v-for="item in headerData.menu">
                        <a
                            class="anchors-menu__link"
                            :href="`#${item.url}`"
                            @click.prevent="scrollTo"
                        >
                            {{ item.label }}
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</template>
