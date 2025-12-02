<script setup lang="ts">
import AppSwitch from '@/components/AppSwitch.vue';
import { ref } from 'vue';
import AppNumberOfRooms from '@/components/AppNumberOfRooms.vue';
import AppSelect from '@/components/AppSelect.vue';
import AppRangeSlider from '@/components/AppRangeSlider.vue';
import AppResetFilterBtn from '@/components/AppResetFilterBtn.vue';

const isEnabled = ref(false);
const selectedRooms = ref([]);

const minArea = ref(0);
const maxArea = ref(50);

const minPrice = ref(0);
const maxPrice = ref(100000);
</script>

<template>
    <div class="desktop-flats-filter__wrapper">
        <div class="desktop-flats-filter__inputs">
            <AppNumberOfRooms
                label="Number of Rooms"
                :rooms="[0, 1, 2, 3, 4]"
                v-model="selectedRooms"
            />

            <AppSelect
                :firstOptionIsSelected="false"
                :multiple="true"
                :options="['Дом1', 'Дом2']"
                label="Дома"
            />

            <AppRangeSlider
                label="Площадь"
                name="area"
                v-model:min-value="minArea"
                v-model:max-value="maxArea"
                :format="{
                    mark: ',',
                    decimals: 2,
                }"
            />

            <AppRangeSlider
                label="Цена"
                name="price"
                v-model:min-value="minPrice"
                v-model:max-value="maxPrice"
                :format="{
                    thousand: ' ',
                    decimals: 0,
                }"
            />
        </div>

        <AppSwitch v-model="isEnabled" name="has_sale" label="Только по акции" />

        <div class="desktop-flats-filter__footer-wrapper">
            <span class="desktop-flats-filter__found-flats">
                Найдено
                <span class="desktop-flats-filter__amount-found-flats js-number-found-flats"></span>
            </span>

            <AppResetFilterBtn size="default" color="black" label="Сбросить" />
        </div>
    </div>
</template>
