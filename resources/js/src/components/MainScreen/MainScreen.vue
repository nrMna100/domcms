<script lang="ts" setup>
import { computed } from 'vue';
import Widgets from '@/components/MainScreen/Widget.vue';
import Slider from '@/components/MainScreen/Slider.vue';
import Descr from '@/components/MainScreen/Descr.vue';
import Menu from '@/classes/Menu';
import MainButton from '@/components/MainButton.vue';

const props = defineProps({
    data: Object,
    menu: Menu,
});

const widgetData = computed(() => {
    const positions = ['left', 'center', 'right'] as const;
    return positions
        .map((position) => ({
            title: props.data?.fields?.[`widget_${position}_title`],
            subtitle: props.data?.fields?.[`widget_${position}_subtitle`],
        }))
        .filter((widget) => widget.title || widget.subtitle);
});

const hasWidgets = computed(() => widgetData.value.length > 0);
const isFullScreen = props?.data?.fields?.slider_full_screen;

const swiperBreakpoints = isFullScreen
    ? {
          992: {
              allowTouchMove: true,
          },
          1376: {
              allowTouchMove: false,
          },
      }
    : {};

const emit = defineEmits(['open-modal']);

function openModal(modalData: Object) {
    emit('open-modal', modalData);
    props.menu?.open();
}
</script>

<template>
    <MainButton
        label="Открыть модалку"
        @click="
            openModal({
                title: 'Новый заголовок',
                subtitle: 'Новый подзаголовок',
            })
        "
    />

    <MainButton
        label="Открыть модалку2"
        @click="
            openModal({
                title: 'Новый заголовок2',
                subtitle: 'Новый подзаголовок2',
            })
        "
    />

    <div
        :class="{
            'main-screen--full-size': isFullScreen,
            'main-content__has-bottom-offset': data?.fields?.add_bottom_margin,
        }"
        :style="{
            '--widget-text-color': data?.fields?.widget_text_color,
            '--widget-background-color': data?.fields?.widget_background_color,
            '--widget-background-transparency': data?.fields?.widget_background_transparency,
            '--widget-divider-color': data?.fields?.widget_divider_color ?? 'gray',
        }"
        class="main-screen section"
        style="--accent-color: gray"
    >
        <div v-if="isFullScreen" class="main-screen__wrapper">
            <div class="container main-screen__container">
                <Descr :fields="data?.fields" />

                <Widgets v-if="hasWidgets" :widgetData="widgetData" class="main-screen__widget" />
            </div>

            <div class="main-screen__full-size-wrapper">
                <div class="main-screen__full-size-container">
                    <Slider
                        :isFullScreen="isFullScreen"
                        :slides="data?.slides"
                        :swiperBreakpoints="swiperBreakpoints"
                    />

                    <div v-if="hasWidgets" class="main-screen__widget-wrapper">
                        <Widgets :widgetData="widgetData" class="main-screen__widget" />
                    </div>
                </div>
            </div>
        </div>

        <div v-else class="container main-screen__wrapper">
            <Descr :fields="data?.fields" />

            <div class="main-screen__images-wrapper">
                <Slider
                    :isFullScreen="isFullScreen"
                    :slides="data?.slides"
                    :swiperBreakpoints="swiperBreakpoints"
                />

                <div v-if="widgetData.length > 0" class="main-screen__widget-wrapper">
                    <Widgets :widgetData="widgetData" class="main-screen__widget" />
                </div>
            </div>
        </div>
    </div>
</template>
