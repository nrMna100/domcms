<script setup lang="ts">
import { getModalData, setButtonColors } from '@/utils/helpers';
import AppButton from '@/components/AppButton.vue';
import { inject } from 'vue';

const props = defineProps<{
    data: Object;
    hasBottomOffset?: boolean;
    order?: number;
}>();

const modalMenu = inject('modal_menu', null);
</script>

<template>
    <section
        v-if="data?.cards?.length > 0"
        id="non_residential"
        :class="{ 'main-content__has-bottom-offset': hasBottomOffset }"
        :style="{ order: order }"
        class="nonresidential-premises section"
    >
        <div class="container">
            <h2 v-if="data.fields?.block_title" class="section__title section__title--color--black">
                {{ data.fields.block_title }}
            </h2>

            <div class="section__content">
                <ul
                    class="nonresidential-premises__cards"
                    :style="{
                        '--accent-color': data.fields?.accent_color,
                    }"
                >
                    <li
                        class="nonresidential-premise-card"
                        v-for="(card, index) in data.cards"
                        :key="index"
                    >
                        <div class="nonresidential-premise-card__top-wrapper">
                            <p
                                v-if="card.title"
                                class="nonresidential-premise-card__title title-h3"
                            >
                                {{ card.title }}
                            </p>

                            <span
                                v-if="card.price"
                                class="nonresidential-premise-card__price title-h3"
                            >
                                {{ card.price }}
                            </span>

                            <div
                                v-if="card.description"
                                class="nonresidential-premise-card__descr"
                                v-html="card.description"
                            ></div>
                        </div>

                        <AppButton
                            :label="card.button_label"
                            :colors="setButtonColors('modal_button', data.fields)"
                            class="nonresidential-premise-card__open-modal-btn"
                            @click="modalMenu?.open(getModalData('form', card))"
                        />
                    </li>
                </ul>
            </div>
        </div>
    </section>
</template>
