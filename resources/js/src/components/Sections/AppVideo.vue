<script lang="ts" setup>
import { Fancybox } from '@fancyapps/ui';

const props = defineProps<{
    data: Object;
    hasBottomOffset?: boolean;
    order?: number;
}>();
function onCardClick() {
    const fields = props?.data?.fields;
    if (!fields?.video_source) return;

    const videoConfig = getVideoConfig(fields);

    if (videoConfig) {
        Fancybox.show([videoConfig]);
    }
}

function getVideoConfig(fields: any) {
    const iframeAttributes = {
        type: 'iframe' as const,
        width: 960,
        height: 540,
        customClass: 'iframe-video',
    };

    switch (fields.video_source) {
        case 'local':
            if (fields.video) {
                return { src: fields.video };
            }
            break;

        case 'vk':
            if (fields.vk_domain && fields.vk_id) {
                const [oid, id] = fields.vk_id.trim().split('_');
                return {
                    src: `https://${fields.vk_domain}/video_ext.php?oid=${oid}&id=${id}`,
                    ...iframeAttributes,
                };
            }
            break;

        case 'rutube':
            if (fields.rutube_id) {
                return {
                    src: `https://rutube.ru/play/embed/${fields.rutube_id}`,
                    ...iframeAttributes,
                };
            }
            break;

        case 'dzen':
            if (fields.dzen_id) {
                return {
                    src: `https://dzen.ru/embed/${fields.dzen_id}`,
                    ...iframeAttributes,
                };
            }
            break;
    }

    return null;
}
</script>

<template>
    <section
        id="video"
        :class="{ 'main-content__has-bottom-offset': hasBottomOffset }"
        :style="{
            order: order,
            '--accent-color': data?.fields?.block_accent_color,
        }"
        class="section"
    >
        <div class="container">
            <h2 v-if="data.fields.block_title" class="section__title section__title--color--black">
                {{ data.fields.block_title }}
            </h2>

            <div class="section__content">
                <button
                    aria-label="Просмотреть видео о ЖК"
                    class="video-card"
                    type="button"
                    @click="onCardClick"
                >
                    <img
                        v-if="data?.fields?.preview"
                        :src="data.fields.preview"
                        alt="#"
                        class="video-card__preview"
                        height="560"
                        loading="lazy"
                        width="1320"
                    />

                    <span class="video-card__btn">
                        <svg
                            class="video-card__btn-icon"
                            fill="none"
                            height="22"
                            viewBox="0 0 19 22"
                            width="19"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                d="M18.5 10.134C19.1667 10.5189 19.1667 11.4811 18.5 11.866L2 21.3923C1.33333 21.7772 0.5 21.2961 0.5 20.5263V1.47372C0.5 0.703919 1.33333 0.222795 2 0.607695L18.5 10.134Z"
                                fill="white"
                            />
                        </svg>
                    </span>
                </button>
            </div>
        </div>
    </section>
</template>
