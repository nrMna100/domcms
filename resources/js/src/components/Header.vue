<script lang="ts" setup>
import HeaderData = App.Data.HeaderData;
import { PropType } from 'vue';
import getPhoneLink from '@/utils/getPhoneLink';

const props = defineProps({
    headerData: Object as PropType<HeaderData>,
});

const hasPhoneVal = Boolean(props.headerData?.contacts?.phone?.value);
const phoneLink = hasPhoneVal ? getPhoneLink(props.headerData!.contacts.phone.value) : null;
const socials = ['whatsapp', 'telegram']
        .filter(social => props.headerData?.contacts?.[social]?.value)
        .map(social => props.headerData!.contacts[social])
</script>

<template>
    <header id="main-header" class="main-header">
        <div class="main-header__wrapper">
            <div class="main-header__content">
                <div class="main-header__logo-hamburger-wrapper">
                    <button
                        aria-label="Открыть меню"
                        class="main-header__hamburger hamburger js-open-full-size-anchor-menu-btn"
                        type="button"
                    >
                        <span class="hamburger__content">
                            <span class="hamburger__part hamburger__part--top"></span>
                            <span class="hamburger__part hamburger__part--middle hamburger__part--middle-top"></span>
                            <span class="hamburger__part hamburger__part--middle hamburger__part--middle-bottom"></span>
                            <span class="hamburger__part hamburger__part--bottom"></span>
                        </span>
                    </button>

                    <a class="logo main-header__logo" href="/">
                        <img class="logo__image" :src="headerData?.logo" width="" height="" alt="" />
                    </a>
                </div>

                <nav v-if="headerData?.menu?.length > 0">
                    <ul class="anchor-menu main-header__anchor-menu">
                        <li>
                            <a class="anchor-menu__item js-anchor-menu-item" href="#"> Элемент </a>
                        </li>
                    </ul>
                </nav>

                <div class="main-header__contacts">
                    <a v-if="hasPhoneVal"
                       class="contact"
                       :href="phoneLink"
                       :style="{
                           backgroundImage: `url('${headerData.contacts.phone.icon}')`,
                           backgroundColor: headerData.contacts.phone.background_color
                       }"
                    ></a>

                    <a v-for="social in socials"
                       class="contact"
                       :href="social.value"
                       :style="{
                           backgroundImage: `url('${social.icon}')`,
                           backgroundColor: social.background_color
                       }"
                    ></a>
                </div>
            </div>
        </div>
    </header>
</template>
