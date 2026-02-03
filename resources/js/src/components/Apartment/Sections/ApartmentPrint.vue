<script setup lang="ts">
import AppApartmentTagTiles from '@/components/AppApartmentTagTiles.vue';
import AppApartmentPrice from '@/components/AppApartmentPrice.vue';

const props = defineProps<{
    apartment?: Object;
    headerData?: Object;
    flatName?: string;
    settingsData?: Object;
}>();
</script>

<template>
    <div class="apartment-print">
        <div class="apartment-print__header">
            <img
                v-if="headerData?.logo"
                class="apartment-print__logo"
                alt=""
                :src="headerData.logo"
            />

            <span v-if="headerData?.contacts?.phone" class="apartment-print__phone">
                {{ headerData.contacts.phone }}
            </span>
        </div>

        <div class="apartment-print__content-wrapper">
            <picture  v-if="apartment?.media?.length > 0">
                <source :srcset="apartment.media[0].resizes?.['400']?.original" />

                <img
                    :src="apartment.media[0].original"
                    alt=""
                    class="apartment-print__image"
                />
            </picture>

            <div class="apartment-print__content">
                <AppApartmentTagTiles :apartment="apartment" />

                <p class="apartment-print__title">
                    {{ flatName }}
                </p>

                <div class="apartment-print__descr-wrapper">
                    <div v-if="apartment?.building" class="apartment-print__descr-el">
                        <p class="small-text apartment-print__descr-el-name">Дом</p>

                        <strong class="small-text">
                            {{ apartment.building }}
                        </strong>
                    </div>

                    <div v-if="apartment?.area" class="apartment-print__descr-el">
                        <p class="small-text apartment-print__descr-el-name">Площадь</p>

                        <strong class="small-text"> {{ apartment.area }}м² </strong>
                    </div>

                    <div
                        v-if="apartment?.building_floors && apartment?.floor"
                        class="apartment-print__descr-el"
                    >
                        <p class="small-text apartment-print__descr-el-name">Этаж</p>

                        <strong class="small-text">
                            {{ `${apartment.floor}/${apartment.building_floors}` }}
                        </strong>
                    </div>

                    <div v-if="apartment?.entrance" class="apartment-print__descr-el">
                        <p class="small-text apartment-print__descr-el-name">Подъезд</p>

                        <strong class="small-text">
                            {{ apartment.entrance }}
                        </strong>
                    </div>

                    <div v-if="apartment?.finishing_type" class="apartment-print__descr-el">
                        <p class="small-text apartment-print__descr-el-name">Отделка</p>

                        <strong class="small-text">
                            {{ apartment.finishing_type }}
                        </strong>
                    </div>
                </div>

                <div class="apartment-print__descr-el apartment-print__price-block">
                    <p class="small-text">Стоимость</p>

                    <AppApartmentPrice
                        :apartment="apartment"
                        :settingsData="settingsData"
                        class="apartment-print__apartment-price"
                    />
                </div>

                <div v-if="apartment?.tags?.length > 0" class="apartment-print__tags-wrapper">
                    <ul class="apartment-print__tags">
                        <li
                            v-for="(tag, key) in apartment.tags"
                            :key="key"
                            class="apartment-print__tag"
                        >
                            {{ tag.name }}
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div
            v-if="apartment?.description"
            class="apartment-print__descr"
            v-html="apartment.description"
        ></div>

        <div
            v-if="apartment?.media?.length > 1"
            class="apartment-print__floor-wrapper"
        >
            <p class="apartment-print__floor-title">На этаже</p>

            <picture>
                <source :srcset="apartment.media[1].resizes?.['800']?.original" />

                <img
                    :src="apartment.media[1].original"
                    alt=""
                    class="apartment-print__floor-image"
                />
            </picture>
        </div>
    </div>
</template>
