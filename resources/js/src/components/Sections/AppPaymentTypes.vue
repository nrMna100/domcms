<script setup lang="ts">
import { getModalData, setButtonColors } from '@/utils/helpers';
import AppButton from '@/components/AppButton.vue';
import { inject } from 'vue';

const props = defineProps({
    data: Object,
});

const modalMenu = inject('modal_menu', null);
</script>

<template>
    <section
        id="payment_types"
        :class="{ 'main-content__has-bottom-offset': data?.fields?.block_bottom_margin }"
        :style="{ order: data?.order }"
        class="payment-types section"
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
                    class="payment-types-descr payment-types__descr"
                    v-if="data?.label_cards?.length > 0"
                >
                    <div class="payment-types-descr__content">
                        <div class="payment-types-descr__content-part">
                            <p
                                v-if="data.fields?.text_block_title"
                                class="payment-types-descr__title"
                            >
                                {{ data.fields.text_block_title }}
                            </p>

                            <ul
                                class="payment-types-descr__list"
                                :style="{
                                    '--text-block-title-color': data.fields?.text_block_title_color,
                                }"
                            >
                                <li v-for="(label_card, index) in data.label_cards" :key="index">
                                    <span
                                        v-if="label_card.title"
                                        class="payment-types-descr__list-el-title"
                                    >
                                        {{ label_card.title }}
                                    </span>

                                    <p
                                        v-if="label_card.subtitle"
                                        class="payment-types-descr__list-el-subtitle"
                                    >
                                        {{ label_card.subtitle }}
                                    </p>
                                </li>
                            </ul>

                            <AppButton
                                :label="data.fields?.text_block_button_label"
                                :colors="setButtonColors('text_block_button', data.fields)"
                                class="payment-types-descr__open-modal-btn"
                                @click="
                                    modalMenu?.open(
                                        getModalData('text_block_modal_form', data.fields)
                                    )
                                "
                            />
                        </div>

                        <div
                            v-if="data.fields?.text_block_image"
                            class="payment-types-descr__content-part"
                        >
                            <div
                                class="payment-types-descr__background-image"
                                :style="{
                                    'background-image': `url(${data.fields.text_block_image})`,
                                }"
                            ></div>
                        </div>
                    </div>
                </div>

                <div
                    v-if="data?.cards?.length > 0"
                    class="payment-types__cards"
                    :style="{
                        '--active-card-color': data.fields?.cards_background_hover,
                    }"
                >
                    <button
                        type="button"
                        v-for="(card, index) in data.cards"
                        :key="index"
                        class="payment-types-card"
                        @click="
                            modalMenu?.open({
                                ...getModalData('form', card),
                                ...{ title: card.title },
                            })
                        "
                    >
                        <span v-if="card.title" class="payment-types-card__title">
                            {{ card.title }}
                        </span>

                        <span
                            class="payment-types-card__btn"
                            :style="{
                                'background-color':
                                    data.fields?.cards_block_button_background_color,
                                'border-color': data.fields?.cards_block_button_border_color,
                                'icon-border-color':
                                    data.fields?.cards_block_button_icon_border_color,
                            }"
                        >
                            <span class="payment-types-card__btn-icon">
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
                            </span>
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </section>
</template>
