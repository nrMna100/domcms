<script lang="ts" setup>
import AppButton from '@/components/AppButton.vue';
import AppSliderButton from '@/components/AppSliderButton.vue';
import AppSliderPagination from '@/components/AppSliderPagination.vue';
import { getModalData, setButtonColors } from '@/utils/helpers';
import { inject } from 'vue';

const props = defineProps<{
    fields: Object;
    sliderId: string;
}>();

const modalMenu = inject('modal_menu', null);
</script>

<template>
    <div class="main-screen-descr">
        <div class="main-screen-descr__wrapper">
            <span v-if="fields?.label_value" class="main-screen-descr__label text">
                {{ fields?.label_value }}
            </span>

            <h1 v-if="fields?.title_value" class="title-h1 main-screen-descr__title">
                {{ fields?.title_value }}
            </h1>

            <p v-if="fields?.subtitle_value" class="title-h3 main-screen-descr__subtitle">
                {{ fields.subtitle_value }}
            </p>

            <AppButton
                :label="fields?.button_value"
                class="main-screen-descr__open-modal-btn"
                :colors="setButtonColors('open_modal_button', fields)"
                @click="modalMenu?.open(getModalData('modal', fields))"
            />
        </div>

        <div class="main-screen-descr__navigation-wrapper">
            <div class="main-screen-descr__pagination">
                <AppSliderPagination :data-slider-id="sliderId" />
            </div>

            <div class="main-screen-descr__sliders-nav-buttons">
                <AppSliderButton
                    :data-slider-id="sliderId"
                    :is-prev="true"
                    class="main-screen-descr__navigation-button"
                />

                <AppSliderButton
                    :data-slider-id="sliderId"
                    class="main-screen-descr__navigation-button"
                />
            </div>
        </div>
    </div>
</template>
