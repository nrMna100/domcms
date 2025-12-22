<script lang="ts" setup>
import { useId } from 'vue';
import Widgets from '@/components/Sections/MainScreen/Widget.vue';
import Slider from '@/components/Sections/MainScreen/Slider.vue';
import Descr from '@/components/Sections/MainScreen/Descr.vue';

const props = defineProps<{
    data: Object;
    title?: string;
}>();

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

const sliderId = useId();
</script>

<template>
    <div
        id="slider"
        :class="{
            'main-screen--full-size': isFullScreen,
            'main-content__has-bottom-offset': data?.fields?.block_bottom_margin,
        }"
        :style="{
            '--widget-text-color': data?.fields?.widget_text_color,
            '--widget-background-color': data?.fields?.widget_background_color,
            '--widget-background-transparency': `${data?.fields?.widget_background_transparency}%`,
            '--widget-divider-color': data?.fields?.widget_divider_color,
            '--info-block-background-color': data?.fields?.info_block_background_color,
            '--widget-subtitle-color-on-tablet': data?.fields?.widget_subtitle_color_on_tablet,
            '--label-background-color': data?.fields?.label_background_color,
            '--label-text-color': data?.fields?.label_color,
            '--title-color': data?.fields?.title_color,
            '--subtitle-color': data?.fields?.subtitle_color,
            order: data?.order,
        }"
        class="main-screen section"
    >
        <div v-if="isFullScreen" class="main-screen__wrapper">
            <div class="container main-screen__container">
                <Descr :fields="data?.fields" :sliderId="sliderId" :title="title" />

                <Widgets
                    v-if="data?.widget_cards?.length > 0"
                    :widgetData="data.widget_cards"
                    class="main-screen__widget"
                />
            </div>

            <div class="main-screen__full-size-wrapper">
                <div class="main-screen__full-size-container">
                    <Slider
                        :isFullScreen="isFullScreen"
                        :sliderId="sliderId"
                        :slides="data?.slides"
                        :swiperBreakpoints="swiperBreakpoints"
                    />

                    <div v-if="data?.widget_cards?.length > 0" class="main-screen__widget-wrapper">
                        <Widgets :widgetData="data.widget_cards" class="main-screen__widget" />
                    </div>
                </div>
            </div>
        </div>

        <div v-else class="container main-screen__wrapper">
            <Descr :fields="data?.fields" :sliderId="sliderId" :title="title" />

            <div class="main-screen__images-wrapper">
                <Slider
                    :isFullScreen="isFullScreen"
                    :sliderId="sliderId"
                    :slides="data?.slides"
                    :swiperBreakpoints="swiperBreakpoints"
                />

                <div v-if="data?.widget_cards?.length > 0" class="main-screen__widget-wrapper">
                    <Widgets :widgetData="data.widget_cards" class="main-screen__widget" />
                </div>
            </div>
        </div>
    </div>
</template>
