<script setup lang="ts">
import { getModalData, setButtonColors } from '@/utils/helpers';
import AppButton from '@/components/AppButton.vue';
import { inject } from 'vue';

const props = defineProps({
    data: Object,
});

const modalMenu = inject('modal_menu');
</script>

<template>
    <section
        id="payment_types"
        :class="{ 'main-content__has-bottom-offset': data?.fields?.block_bottom_margin }"
        :style="{ order: data?.order }"
        class="purchase-methods section"
    >
        <div class="container">
            <h2
                v-if="data?.fields?.block_title"
                class="section__title section__title--color--black"
            >
                {{ data.fields.block_title }}
            </h2>

            <div class="section__content">
                <div
                    class="purchase-methods-descr purchase-methods__descr"
                    v-if="data?.label_cards?.length > 0"
                >
                    <div class="purchase-methods-descr__content">
                        <div class="purchase-methods-descr__content-part">
                            <p
                                v-if="data.fields?.text_block_title"
                                class="purchase-methods-descr__title"
                            >
                                {{ data.fields.text_block_title }}
                            </p>

                            <ul
                                class="purchase-methods-descr__list"
                                :style="{
                                    '--text-block-title-color': data.fields?.text_block_title_color,
                                }"
                            >
                                <li v-for="(label_card, index) in data.label_cards" :key="index">
                                    <span
                                        v-if="label_card.title"
                                        class="purchase-methods-descr__list-el-title"
                                    >
                                        {{ label_card.title }}
                                    </span>

                                    <p
                                        v-if="label_card.subtitle"
                                        class="purchase-methods-descr__list-el-subtitle"
                                    >
                                        {{ label_card.subtitle }}
                                    </p>
                                </li>
                            </ul>

                            <AppButton
                                :label="data.fields?.text_block_button_label"
                                :colors="setButtonColors('text_block_button', data.fields)"
                                class="purchase-methods-descr__open-modal-btn"
                                @click="
                                    modalMenu?.open(
                                        getModalData('text_block_modal_form', data.fields)
                                    )
                                "
                            />
                        </div>

                        <div
                            v-if="data.fields?.text_block_image"
                            class="purchase-methods-descr__content-part"
                        >
                            <div
                                class="purchase-methods-descr__background-image"
                                :style="{
                                    'background-image': `url(${data.fields.text_block_image})`,
                                }"
                            ></div>
                        </div>
                    </div>
                </div>

                <div
                    v-if="data?.cards?.length > 0"
                    class="purchase-methods__cards"
                    :style="{
                        '--active-card-color': data.fields?.cards_background_hover,
                    }"
                >
                    <div
                        v-for="(card, index) in data.cards"
                        :key="index"
                        class="purchase-methods-card"
                    >
                        <span v-if="card.title" class="purchase-methods-card__title">
                            {{ card.title }}
                        </span>

                        <AppButton
                            class="purchase-methods-card__btn"
                            :colors="setButtonColors('cards_block_button', data.fields)"
                            @click="
                                modalMenu?.open({
                                    ...getModalData('form', card),
                                    ...{ title: card.title },
                                })
                            "
                        >
                            <template v-slot:icon>
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="24"
                                    height="24"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                >
                                    <path
                                        d="M9 6L14.2929 11.2929C14.6834 11.6834 14.6834 12.3166 14.2929 12.7071L9 18"
                                        stroke="white"
                                        stroke-width="1.5"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />
                                </svg>
                            </template>
                        </AppButton>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
