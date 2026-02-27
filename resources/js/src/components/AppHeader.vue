<script lang="ts" setup>
import HeaderData = App.Data.HeaderData;
import HeadData = App.Data.HeadData;
import { computed, inject, onUnmounted, PropType, ref } from 'vue';
import { getPhoneLink } from '@/utils/helpers';
import AppContactIcon from '@/components/AppContactIcon.vue';
import { useWindowScroll } from '@vueuse/core';

const props = defineProps({
    headerData: Object as PropType<HeaderData>,
    headData: Object as PropType<HeadData>,
});
function scrollTo(event: Event) {
    document.getElementById(event.target?.hash?.substring(1))?.scrollIntoView({
        behavior: 'smooth',
        block: 'start',
    });
}

const phoneLink = getPhoneLink(props?.headerData?.contacts?.phone);

const { y } = useWindowScroll();
const isScrolled = computed(() => y.value > 0);

const menu = inject('anchors_menu', null);

const isMainPage = window.location.pathname === '/';
</script>

<template>
    <header
        class="header"
        :class="{
            'header--is-scrolled': isScrolled,
            'header--full-size': headerData?.settings?.header_full_screen,
        }"
    >
        <div class="header__wrapper">
            <div class="header__content">
                <div class="header__logo-hamburger-wrapper">
                    <button
                        v-if="headerData?.menu?.length > 0 && isMainPage"
                        aria-label="Открыть меню"
                        class="header__hamburger hamburger"
                        type="button"
                        @click="menu?.open()"
                    >
                        <span class="hamburger__content">
                            <span class="hamburger__part hamburger__part--top"></span>
                            <span
                                class="hamburger__part hamburger__part--middle hamburger__part--middle-top"
                            ></span>
                            <span
                                class="hamburger__part hamburger__part--middle hamburger__part--middle-bottom"
                            ></span>
                            <span class="hamburger__part hamburger__part--bottom"></span>
                        </span>
                    </button>

                    <a class="logo header__logo" href="/">
                        <img
                            :alt="`Логотип сайта ${headData?.siteName}`"
                            :src="headerData?.logo"
                            :style="{
                                'max-width': `${headerData?.settings?.header_logo_max_width}px`,
                                'max-height': `${headerData?.settings?.header_logo_max_height}px`,
                            }"
                            class="logo__image"
                        />
                    </a>
                </div>

                <nav v-if="headerData?.menu?.length > 0 && isMainPage">
                    <ul class="anchor-menu header__anchor-menu">
                        <li v-for="item in headerData!.menu">
                            <a
                                :href="`#${item.url}`"
                                class="anchor-menu__item"
                                @click.prevent="scrollTo"
                            >
                                {{ item.label }}
                            </a>
                        </li>
                    </ul>
                </nav>

                <div class="header__contacts">
                    <AppContactIcon
                        v-if="headerData?.contacts?.phone"
                        :backgroundColor="headerData!.contacts!.icon_bg"
                        :href="phoneLink"
                        :icon="headerData!.contacts!.icon"
                    ></AppContactIcon>

                    <AppContactIcon
                        v-if="headerData?.contacts?.whatsapp_url"
                        target="_blank"
                        :backgroundColor="headerData!.contacts!.whatsapp_icon_bg"
                        :href="headerData!.contacts!.whatsapp_url"
                        :icon="headerData!.contacts!.whatsapp_icon"
                    ></AppContactIcon>

                    <AppContactIcon
                        v-if="headerData?.contacts?.telegram_url"
                        target="_blank"
                        :backgroundColor="headerData!.contacts!.telegram_icon_bg"
                        :href="headerData!.contacts!.telegram_url"
                        :icon="headerData!.contacts!.telegram_icon"
                    ></AppContactIcon>
                </div>
            </div>
        </div>
    </header>
</template>
