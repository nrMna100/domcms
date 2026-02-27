<script lang="ts" setup>
import HeaderData = App.Data.HeaderData;
import { PropType } from 'vue';
import { getPhoneLink } from '@/utils/helpers';

const props = defineProps({
    headerData: Object as PropType<HeaderData>,
});

const phoneLink = getPhoneLink(props?.headerData?.contacts?.phone);
</script>

<template>
    <div class="socials-widget">
        <a
            v-if="headerData?.contacts?.phone"
            class="socials-widget__el socials-widget__el--has-border"
            :href="phoneLink"
            :style="{
                backgroundColor: headerData!.contacts!.icon_bg,
            }"
        >
            <span
                class="socials-widget__el-icon"
                :style="{
                    backgroundImage: headerData!.contacts!.icon
                        ? `url('${headerData!.contacts!.icon}')`
                        : null,
                }"
            >
            </span>
        </a>

        <a
            v-if="headerData?.contacts?.whatsapp_url"
            class="socials-widget__el"
            target="_blank"
            :href="headerData!.contacts!.whatsapp_url"
            :style="{
                backgroundColor: headerData!.contacts!.whatsapp_icon_bg,
            }"
        >
            <span
                class="socials-widget__el-icon"
                :style="{
                    backgroundImage: headerData!.contacts!.whatsapp_icon
                        ? `url('${headerData!.contacts!.whatsapp_icon}')`
                        : null,
                }"
            >
            </span>
        </a>

        <a
            v-if="headerData?.contacts?.telegram_url"
            class="socials-widget__el"
            target="_blank"
            :href="headerData!.contacts!.telegram_url"
            :style="{
                backgroundColor: headerData!.contacts!.telegram_icon_bg,
            }"
        >
            <span
                class="socials-widget__el-icon"
                :style="{
                    backgroundImage: headerData!.contacts!.telegram_icon
                        ? `url('${headerData!.contacts!.telegram_icon}')`
                        : null,
                }"
            >
            </span>
        </a>

        <a
            v-if="headerData?.contacts?.max_url"
            class="socials-widget__el"
            target="_blank"
            :href="headerData!.contacts!.max_url"
            :style="{
                backgroundColor: headerData!.contacts!.max_icon_bg,
            }"
        >
            <span
                class="socials-widget__el-icon"
                :style="{
                    backgroundImage: headerData!.contacts!.max_icon
                        ? `url('${headerData!.contacts!.max_icon}')`
                        : null,
                }"
            >
            </span>
        </a>
    </div>
</template>
