<script setup lang="ts">
import AppButton from '@/components/AppButton.vue';
import Menu from '@/classes/Menu';
import AppResetFilterBtn from '@/components/AppResetFilterBtn.vue';
import { ref, watch, watchEffect } from 'vue';
import AppSwitch from '@/components/AppSwitch.vue';
import AppNumberOfRooms from '@/components/AppNumberOfRooms.vue';
import AppRangeSlider from '@/components/AppRangeSlider.vue';
import AppSelect from '@/components/AppSelect.vue';

const props = defineProps<{
    menu?: Menu;

    pagination?: Object;
    defaultFilter?: Object;

    filterDataForUpdate?: Object;
    isLoading?: Boolean;
    showLoader?: Boolean;

    shouldClear?: Boolean;
}>();

const emit = defineEmits(['update:filterDataForUpdate', 'update:shouldClear']);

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
        emit('update:filterDataForUpdate', newValue);
    },
    { deep: true }
);
</script>

<template>
    <div class="full-size-flats-filter-menu" style="">
        <div class="container full-size-flats-filter-menu__wrapper">
            <div class="full-size-flats-filter-menu__header">
                <button
                    @click="menu.close()"
                    class="close-full-size-flats-filter-menu-btn"
                    type="button"
                    aria-label="Закрыть меню"
                >
                    <svg
                        class="close-full-size-flats-filter-menu-btn__icon"
                        xmlns="http://www.w3.org/2000/svg"
                        width="24"
                        height="24"
                        viewBox="0 0 24 24"
                        fill="none"
                    >
                        <path
                            d="M15 6L9.70711 11.2929C9.31658 11.6834 9.31658 12.3166 9.70711 12.7071L15 18"
                            stroke="#FF563A"
                            stroke-width="1.5"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>

                    <span class="close-full-size-flats-filter-menu-btn__label"> Назад </span>
                </button>

                <p class="full-size-flats-filter-menu__title">Фильтр</p>

                <AppResetFilterBtn
                    @click="resetFilter"
                    :disabled="showLoader"
                    size="small"
                    color="grey"
                    label="Сбросить"
                />
            </div>

            <div
                class="full-size-flats-filter-menu__content js-ajax-content-placeholder js-ajax-content-placeholder--background--dark"
                :class="{ 'js-active-ajax-content-placeholder': showLoader }"
            >
                <div v-if="isLoading" class="full-size-flats-filter-menu__placeholders-loading">
                    <div v-for="i in 4" class="placeholder-loading">
                        <div class="placeholder-loading__el"></div>
                    </div>
                </div>

                <div v-else class="full-size-flats-filter-menu__inputs">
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
                        :niceSelectData="{
                            searchable: false,
                            placeholder: 'Выберите дом',
                            selectedtext: 'выбрано',
                        }"
                        :shouldClear="shouldClear"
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

                    <AppSwitch
                        class="full-size-flats-filter-menu__switch"
                        v-if="props?.defaultFilter?.is_promotional"
                        v-model="localFilter.is_promotional"
                        name="has_sale"
                        label="Только по акции"
                    />
                </div>

                <!--                <AppMobileFlatsFilterData-->
                <!--                    v-else-->
                <!--                    @update:modelValue="updateFilterData"-->
                <!--                    :defaultFilter="defaultFilter"-->
                <!--                    :pagination="pagination"-->
                <!--                    :shouldClear="shouldClear"-->
                <!--                />-->

                <div class="full-size-flats-filter-menu__button-wrapper">
                    <AppButton
                        :disabled="showLoader"
                        :labelPostfix="pagination?.total"
                        @click="menu.close()"
                        class="full-size-flats-filter-menu__show-filtered-flats-btn"
                        label="Показать"
                    />
                </div>
            </div>
        </div>
    </div>
</template>
