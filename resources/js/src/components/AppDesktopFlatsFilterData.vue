<script setup lang="ts">
import AppSwitch from '@/components/AppSwitch.vue';
import { ref, watch } from 'vue';
import AppNumberOfRooms from '@/components/AppNumberOfRooms.vue';
import AppSelect from '@/components/AppSelect.vue';
import AppRangeSlider from '@/components/AppRangeSlider.vue';
import AppResetFilterBtn from '@/components/AppResetFilterBtn.vue';

const props = defineProps<{
    defaultFilter?: Object;
    pagination?: Object;
    modelValue?: Object;
    shouldClear?: Boolean;
}>();

const emit = defineEmits(['update:modelValue', 'update:shouldClear']);

const localFilter = ref({
    rooms: [],
    buildings: [],
    min_area: props?.defaultFilter?.min_area,
    max_area: props?.defaultFilter?.max_area,
    min_price: props?.defaultFilter?.min_price,
    max_price: props?.defaultFilter?.max_price,
    is_promotional: false,
});

const resetFilter = () => {
    localFilter.value = {
        rooms: [],
        buildings: [],
        min_area: props?.defaultFilter?.min_area,
        max_area: props?.defaultFilter?.max_area,
        min_price: props?.defaultFilter?.min_price,
        max_price: props?.defaultFilter?.max_price,
        is_promotional: false,
    };

    emit('update:shouldClear', true);
};

watch(
    localFilter,
    (newValue) => {
        emit('update:modelValue', newValue);
    },
    { deep: true }
);
</script>

<template>
    <div class="desktop-flats-filter__wrapper">
        <div class="desktop-flats-filter__inputs">
            <AppNumberOfRooms
                v-if="defaultFilter?.rooms"
                label="Количество комнат"
                :rooms="defaultFilter?.rooms"
                v-model="localFilter.rooms"
            />

            <AppSelect
                v-if="defaultFilter?.buildings && defaultFilter.buildings.length > 1"
                :firstOptionIsSelected="false"
                :multiple="true"
                :options="defaultFilter?.buildings"
                label="Дома"
                :shouldClear="shouldClear"
                :niceSelectData="{
                    searchable: false,
                    placeholder: 'Выберите дом',
                    selectedtext: 'выбрано',
                }"
                v-model="localFilter.buildings"
            />

            <AppRangeSlider
                label="Площадь"
                name="area"
                v-model:min-value="localFilter.min_area"
                v-model:max-value="localFilter.max_area"
                :defaultMinValue="defaultFilter?.min_area"
                :defaultMaxValue="defaultFilter?.max_area"
                :shouldClear="shouldClear"
                :format="{
                    mark: ',',
                    decimals: 2,
                }"
            />

            <AppRangeSlider
                label="Цена"
                name="price"
                v-model:min-value="localFilter.min_price"
                v-model:max-value="localFilter.max_price"
                :defaultMinValue="defaultFilter?.min_price"
                :defaultMaxValue="defaultFilter?.max_price"
                :shouldClear="shouldClear"
                :format="{
                    thousand: ' ',
                    decimals: 0,
                }"
            />
        </div>

        <AppSwitch
            v-if="props?.defaultFilter?.is_promotional"
            v-model="localFilter.is_promotional"
            name="has_sale"
            label="Только по акции"
        />

        <div class="desktop-flats-filter__footer-wrapper">
            <span class="desktop-flats-filter__found-flats">
                Найдено
                <span class="desktop-flats-filter__amount-found-flats">
                    {{ props?.pagination?.total }}
                </span>
            </span>

            <AppResetFilterBtn @click="resetFilter" size="default" color="black" label="Сбросить" />
        </div>
    </div>
</template>
