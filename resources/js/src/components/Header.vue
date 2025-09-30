<script lang="ts" setup>
import HeaderData = App.Data.HeaderData;
import HeadData = App.Data.HeadData;
import { PropType } from 'vue';
import { getPhoneLink } from '@/utils/helpers';
import ContactIcon from '@/components/ContactIcon.vue';

const props = defineProps({
    headerData: Object as PropType<HeaderData>,
    headData: Object as PropType<HeadData>,
});

const phoneLink = getPhoneLink(props?.headerData?.contacts?.phone?.value);
const socials: string[] = ['whatsapp', 'telegram']
        .filter(social => props?.headerData?.contacts?.[social]?.value)
        .map(social => props.headerData!.contacts![social])
</script>

<template>
    <header id="header" class="header">
        <div class="header__wrapper">
            <div class="header__content">
                <div class="header__logo-hamburger-wrapper">
                    <button
                        aria-label="Открыть меню"
                        class="header__hamburger hamburger"
                        type="button"
                    >
                        <span class="hamburger__content">
                            <span class="hamburger__part hamburger__part--top"></span>
                            <span class="hamburger__part hamburger__part--middle hamburger__part--middle-top"></span>
                            <span class="hamburger__part hamburger__part--middle hamburger__part--middle-bottom"></span>
                            <span class="hamburger__part hamburger__part--bottom"></span>
                        </span>
                    </button>

                    <a class="logo header__logo" href="/">
                        <img class="logo__image" :src="headerData?.logo" width="" height="" :alt="`Логотип сайта ${headData?.siteName}`" />
                    </a>
                </div>

                <nav v-if="headerData?.menu?.length > 0">
                    <ul class="anchor-menu header__anchor-menu">
                        <li v-for="menuEl in headerData!.menu">
                            <a class="anchor-menu__item" :href="`#${menuEl.url}`">
                                {{ menuEl.label }}
                            </a>
                        </li>
                    </ul>
                </nav>

                <div class="header__contacts">
                    <ContactIcon
                        v-if="headerData?.contacts?.phone?.value"
                        :href="phoneLink"
                        :icon="headerData!.contacts!.phone!.icon"
                        :backgroundColor="headerData!.contacts!.phone!.background_color"
                    ></ContactIcon>

                    <ContactIcon
                        v-for="social in socials"
                        :href="social.value"
                        :icon="social.icon"
                        :backgroundColor="social.background_color"
                    ></ContactIcon>
                </div>
            </div>
        </div>
    </header>
</template>
