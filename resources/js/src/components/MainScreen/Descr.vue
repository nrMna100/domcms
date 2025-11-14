<script lang="ts" setup>
import MainButton from '@/components/MainButton.vue';
import SliderButton from '@/components/SliderButton.vue';
import SliderPagination from '@/components/SliderPagination.vue';
import Menu from '@/classes/Menu';
import { getButtonColors, getModalData } from '@/utils/helpers';

const props = defineProps({
    fields: Object,
    menu: Menu,
});

const emit = defineEmits(['open-modal']);
</script>

<template>
    <div class="main-screen-descr">
        <div class="main-screen-descr__wrapper">
            <span
                v-if="fields?.label_value"
                :style="{
                    '--label-background-color': fields?.label_background_color,
                    '--label-text-color': fields?.label_color,
                }"
                class="main-screen-descr__label"
            >
                {{ fields?.label_value }}
            </span>

            <h1 :style="{ '--title-color': fields?.title_color }" class="main-screen-descr__title">
                {{ fields?.title_value }}
            </h1>

            <p
                v-if="fields?.subtitle_value"
                :style="{ '--subtitle-color': fields?.subtitle_color }"
                class="main-screen-descr__subtitle"
            >
                {{ fields.subtitle_value }}
            </p>

            <MainButton
                :colors="getButtonColors(fields)"
                :label="fields?.button_value"
                :modalData="getModalData(fields)"
                class="main-screen-descr__open-modal-btn"
                @click="menu?.open()"
                @open-modal="emit('open-modal', $event)"
            />
        </div>

        <div class="main-screen-descr__navigation-wrapper">
            <div class="main-screen-descr__pagination">
                <SliderPagination />
            </div>

            <div class="main-screen-descr__sliders-nav-buttons">
                <SliderButton class="main-screen-descr__navigation-button" />

                <SliderButton :is-prev="false" class="main-screen-descr__navigation-button" />
            </div>
        </div>
    </div>
</template>
