<script lang="ts" setup>

import { getModalData, setButtonColors } from '@/utils/helpers';
import { inject } from 'vue';
import AppButton from '@/components/AppButton.vue';
import AppApartmentTagTiles from '@/components/AppApartmentTagTiles.vue';
import AppApartmentPrice from '@/components/AppApartmentPrice.vue';
import { Swiper, SwiperSlide } from 'swiper/vue';

const props = defineProps<{
    apartment?: Object;
    apartments?: Object;
    settingsData?: Object;
    hasBottomOffset?: boolean;
}>();

const modalMenu = inject('modal_menu', null);
const flatName = `${props?.apartment?.room_count}-комнатная №${props?.apartment?.number}`;

const modalData = {
    ...getModalData('modal', props?.apartments),
    ...{ flat: flatName },
};
</script>

<template>
    <section
        :class="{ 'main-content__has-bottom-offset': hasBottomOffset }"
        class="apartment-screen section"
    >
        <div class="container apartment-screen__container">
            <div class="apartment-screen__slider-wrapper">
                <div v-if="apartment?.media?.length > 0" class="apartment-screen-slider">
                    <Swiper>
                        <SwiperSlide v-for="(image, index) in apartment.media" :key="index">
                            <img
                                :src="image.logo"
                                alt="#"
                                class="bank-partners-slide__image"
                                height="80"
                                loading="lazy"
                                width="200"
                            />
                        </SwiperSlide>
                    </Swiper>
                </div>
            </div>

            <div class="apartment-screen__content">
                <AppApartmentTagTiles :apartment="apartment" />

                <h1 class="title-h3 section__title section__title--color--black apartment-screen__title">
                    {{ flatName }}
                </h1>

                <div class="apartment-screen__descr-wrapper">
                    <div v-if="apartment?.building" class="apartment-screen__descr-el">
                        <p class="text apartment-screen__descr-el-name">
                            Дом
                        </p>

                        <strong class="text">
                            {{ apartment.building }}
                        </strong>
                    </div>

                    <div v-if="apartment?.area" class="apartment-screen__descr-el">
                        <p class="text apartment-screen__descr-el-name">
                            Площадь
                        </p>

                        <strong class="text">
                            {{ apartment.area }}м²
                        </strong>
                    </div>

                    <div v-if="apartment?.building_floors && apartment?.floor" class="apartment-screen__descr-el">
                        <p class="text apartment-screen__descr-el-name">
                            Этаж
                        </p>

                        <strong class="text">
                            {{ `${apartment.floor}/${apartment.building_floors}` }}
                        </strong>
                    </div>

                    <div v-if="apartment?.entrance" class="apartment-screen__descr-el">
                        <p class="text apartment-screen__descr-el-name">
                            Подъезд
                        </p>

                        <strong class="text">
                            {{ apartment.entrance }}
                        </strong>
                    </div>

                    <div v-if="apartment?.finishing_type" class="apartment-screen__descr-el">
                        <p class="text apartment-screen__descr-el-name">
                            Отделка
                        </p>

                        <strong class="text">
                            {{ apartment.finishing_type }}
                        </strong>
                    </div>
                </div>

                <div class="apartment-screen__descr-el apartment-screen__price-block">
                    <p class="text">
                        Стоимость
                    </p>

                    <AppApartmentPrice
                        :apartment="apartment"
                        :settingsData="settingsData"
                        class="apartment-screen__apartment-price"
                    />
                </div>

                <div v-if="apartment?.tags?.length > 0" class="apartment-screen__tags-wrapper">
                    <ul class="apartment-screen__tags">
                        <li
                            v-for="(tag, key) in apartment.tags"
                            :key="key"
                            class="apartment-screen__tag"
                        >
                            {{ tag.name }}
                        </li>
                    </ul>
                </div>

                <AppButton
                    :colors="setButtonColors('apartment_card_button', apartments)"
                    :label="apartments?.modal_action_button_label"
                    class="apartment-screen__open-modal-btn"
                    @click="modalMenu?.open(modalData)"
                />
            </div>
        </div>
    </section>
</template>
