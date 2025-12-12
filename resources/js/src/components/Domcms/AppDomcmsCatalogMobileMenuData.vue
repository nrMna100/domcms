<script setup lang="ts">
import AppButton from '@/components/AppButton.vue';
import Menu from '@/classes/Menu';
import AppResetFilterBtn from '@/components/AppResetFilterBtn.vue';
import { ref, watch } from 'vue';
import AppSwitch from '@/components/AppSwitch.vue';
import AppNumberOfRooms from '@/components/AppNumberOfRooms.vue';
import AppRangeSlider from '@/components/AppRangeSlider.vue';
import AppSelect from '@/components/AppSelect.vue';
import { setButtonColors } from '@/utils/helpers';
import { useDomcmsFiltersStore } from '@/stores/domcmsFilter';
import { storeToRefs } from 'pinia';

const props = defineProps<{
    fields?: Object;
    menu?: Menu;
}>();

const filtersStore = useDomcmsFiltersStore();

const { isLoading, defaultFilter, flats, pagination, filterDataForUpdate, showLoader } =
    storeToRefs(filtersStore);

const { getDefaultParams } = filtersStore;

const localFilter = ref(getDefaultParams());

const selectHouseRef = ref(null);
const priceRangeSliderRef = ref(null);
const areaRangeSliderRef = ref(null);
const resetFilter = () => {
    localFilter.value = {};

    selectHouseRef?.value?.clear();
    priceRangeSliderRef?.value?.clear();
    areaRangeSliderRef?.value?.clear();
};

watch(
    localFilter,
    (newValue) => {
        filterDataForUpdate.value = newValue;
    },
    { deep: true }
);
</script>

<template>
    <div
        class="full-size-flats-filter-menu"
        :style="{ '--accent-filter-color': fields?.main_color }"
    >
        <div class="container full-size-flats-filter-menu__wrapper">
            <div class="full-size-flats-filter-menu__header">
                <button
                    @click="menu.close()"
                    class="close-full-size-flats-filter-menu-btn"
                    type="button"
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

                    <span
                        v-if="fields?.close_menu_label"
                        class="close-full-size-flats-filter-menu-btn__label"
                    >
                        {{ fields.close_menu_label }}
                    </span>
                </button>

                <p class="full-size-flats-filter-menu__title">
                    {{ fields.filter_title_label }}
                </p>

                <AppResetFilterBtn
                    @click="resetFilter"
                    :disabled="showLoader"
                    size="small"
                    color="grey"
                    :label="fields.clear_filter_mobile_label"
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
                        :label="fields?.rooms_count_label"
                        :rooms="defaultFilter?.rooms"
                        v-model="localFilter.rooms"
                    />

                    <AppSelect
                        ref="selectHouseRef"
                        v-if="defaultFilter?.buildings && defaultFilter.buildings.length > 1"
                        :firstOptionIsSelected="false"
                        :multiple="true"
                        :options="defaultFilter?.buildings"
                        :label="fields?.building_number_label"
                        :niceSelectData="{
                            searchable: false,
                            placeholder: 'Выберите дом',
                            selectedtext: 'выбрано',
                        }"
                        v-model="localFilter.buildings"
                    />

                    <AppRangeSlider
                        ref="areaRangeSliderRef"
                        :label="fields?.area_label"
                        name="area"
                        v-model:min-value="localFilter.min_area"
                        v-model:max-value="localFilter.max_area"
                        :defaultMinValue="defaultFilter?.min_area"
                        :defaultMaxValue="defaultFilter?.max_area"
                        :format="{
                            mark: ',',
                            decimals: 2,
                        }"
                    />

                    <AppRangeSlider
                        ref="priceRangeSliderRef"
                        :label="fields?.cost_label"
                        name="price"
                        v-model:min-value="localFilter.min_price"
                        v-model:max-value="localFilter.max_price"
                        :defaultMinValue="defaultFilter?.min_price"
                        :defaultMaxValue="defaultFilter?.max_price"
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
                        :label="fields?.action_filter_label"
                    />
                </div>

                <div class="full-size-flats-filter-menu__button-wrapper">
                    <AppButton
                        :disabled="showLoader"
                        :labelPostfix="pagination?.total"
                        :colors="setButtonColors('submit_filter', fields)"
                        @click="menu.close()"
                        class="full-size-flats-filter-menu__show-filtered-flats-btn"
                        :label="fields?.search_results_prefix"
                    />
                </div>
            </div>
        </div>
    </div>
</template>
