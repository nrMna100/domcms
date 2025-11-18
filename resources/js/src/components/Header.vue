<script lang="ts" setup>
import HeaderData = App.Data.HeaderData;
import HeadData = App.Data.HeadData;
import { PropType } from 'vue';
import { getPhoneLink } from '@/utils/helpers';
import ContactIcon from '@/components/ContactIcon.vue';
import Menu from '@/classes/Menu';

const props = defineProps({
    headerData: Object as PropType<HeaderData>,
    headData: Object as PropType<HeadData>,
    menu: Menu,
});

const phoneLink = getPhoneLink(props?.headerData?.contacts?.phone?.value);
const socials = (['whatsapp', 'telegram'] as const)
    .filter((social) => props?.headerData?.contacts?.[social]?.value)
    .map((social) => props.headerData!.contacts![social]);
</script>

<template>
    <header class="header">
        <div class="header__wrapper">
            <div class="header__content">
                <div class="header__logo-hamburger-wrapper">
                    <button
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

                <nav v-if="headerData?.menu?.length > 0">
                    <ul class="anchor-menu header__anchor-menu">
                        <li v-for="item in headerData!.menu">
                            <a :href="`#${item.url}`" class="anchor-menu__item">
                                {{ item.label }}
                            </a>
                        </li>
                    </ul>
                </nav>

                <div class="header__contacts">
                    <ContactIcon
                        v-if="headerData?.contacts?.phone?.value"
                        :backgroundColor="headerData!.contacts!.phone!.background_color"
                        :href="phoneLink"
                        :icon="headerData!.contacts!.phone!.icon"
                    ></ContactIcon>

                    <ContactIcon
                        v-for="social in socials"
                        :backgroundColor="social?.background_color"
                        :href="social?.value"
                        :icon="social?.icon"
                    ></ContactIcon>
                </div>
            </div>
        </div>
    </header>
</template>
