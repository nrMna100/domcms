<script setup lang="ts">
import AppButton from '@/components/AppButton.vue';
import { inject, onMounted, ref } from 'vue';
import AppDomcmsFlatCard from '@/components/Domcms/AppDomcmsFlatCard.vue';
import AppNumberOfRooms from '@/components/AppNumberOfRooms.vue';
import AppSwitch from '@/components/AppSwitch.vue';
import AppSelect from '@/components/AppSelect.vue';
import AppRangeSlider from '@/components/AppRangeSlider.vue';
import AppResetFilterBtn from '@/components/AppResetFilterBtn.vue';
import { getModalData, setButtonColors } from '@/utils/helpers';
import { useDomcmsFiltersStore } from '@/stores/domcmsFilter';
import { storeToRefs } from 'pinia';
import AppDomoplanerFlatCard from '@/components/Domoplaner/AppDomoplanerFlatCard.vue';

const props = defineProps<{
    fields?: Object;
    order?: Number;
    hasBottomOffset?: boolean;
    settingsData?: Object;
}>();

const filtersStore = useDomcmsFiltersStore();

const {
    initFailed,
    isLoading,
    defaultFilter,
    apartments,
    pagination,
    activeFilters,
    showLoader,
    allApartmentsAreDisplayed,
} = storeToRefs(filtersStore);

const { showMore, initialize, resetFilter } = filtersStore;

const selectHouseRef = ref(null);
const priceRangeSliderRef = ref(null);
const areaRangeSliderRef = ref(null);
const defaultModalData = getModalData('modal', props?.fields);

onMounted(() => {
    initialize();
});

const filterMenu = inject('filter_menu', null);
</script>

<template>
    <div
        class="flats section"
        :class="{ 'main-content__has-bottom-offset': hasBottomOffset }"
        :style="{ order: order }"
        id="apartments"
    >
        <div class="container">
            <h2 v-if="fields?.block_title" class="section__title section__title--color--black">
                {{ fields.block_title }}
            </h2>

            <div class="section__content">
                <template v-if="!initFailed">
                    <div class="desktop-flats-filter flats__desktop-flats-filter">
                        <div
                            class="js-ajax-content-placeholder js-ajax-content-placeholder--background--dark"
                            :class="{ 'js-active-ajax-content-placeholder': showLoader }"
                        >
                            <div v-if="isLoading" class="desktop-flats-filter-placeholders-loading">
                                <div
                                    v-for="i in 6"
                                    class="desktop-flats-filter-placeholders-loading__el placeholder-loading"
                                >
                                    <div class="placeholder-loading__el"></div>
                                </div>
                            </div>

                            <div
                                v-else
                                class="desktop-flats-filter__wrapper"
                                :style="{ '--accent-filter-color': fields?.main_color }"
                            >
                                <div class="desktop-flats-filter__inputs">
                                    <AppNumberOfRooms
                                        v-if="defaultFilter?.rooms"
                                        :label="fields?.rooms_count_label"
                                        :rooms="defaultFilter?.rooms"
                                        v-model="activeFilters.rooms"
                                    />

                                    <AppSelect
                                        ref="selectHouseRef"
                                        v-if="
                                            defaultFilter?.buildings &&
                                            defaultFilter.buildings.length > 1
                                        "
                                        :firstOptionIsSelected="false"
                                        :multiple="true"
                                        :options="defaultFilter?.buildings"
                                        :label="fields?.building_number_label"
                                        :niceSelectData="{
                                            searchable: false,
                                            placeholder: 'Выберите дом',
                                            selectedtext: 'выбрано',
                                        }"
                                        v-model="activeFilters.buildings"
                                    />

                                    <AppRangeSlider
                                        ref="areaRangeSliderRef"
                                        :label="fields?.area_label"
                                        name="area"
                                        v-model:min-value="activeFilters.min_area"
                                        v-model:max-value="activeFilters.max_area"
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
                                        v-model:min-value="activeFilters.min_price"
                                        v-model:max-value="activeFilters.max_price"
                                        :defaultMinValue="defaultFilter?.min_price"
                                        :defaultMaxValue="defaultFilter?.max_price"
                                        :format="{
                                            thousand: ' ',
                                            decimals: 0,
                                        }"
                                    />
                                </div>

                                <AppSwitch
                                    v-if="props?.defaultFilter?.is_promotional"
                                    v-model="activeFilters.is_promotional"
                                    name="has_sale"
                                    :label="fields?.action_filter_label"
                                />

                                <div class="desktop-flats-filter__footer-wrapper">
                                    <span class="text">
                                        {{ fields?.search_results_prefix }}
                                        <span class="desktop-flats-filter__amount-found-flats">
                                            {{ pagination?.total }}
                                        </span>
                                    </span>

                                    <AppResetFilterBtn
                                        @click="
                                            resetFilter([
                                                selectHouseRef,
                                                priceRangeSliderRef,
                                                areaRangeSliderRef,
                                            ])
                                        "
                                        size="default"
                                        color="black"
                                        :label="fields?.clear_filter_label"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>

                    <AppButton
                        class="flats__open-filter-menu-btn"
                        :label="fields?.open_filter_label"
                        :colors="setButtonColors('open_filter', fields)"
                        @click="filterMenu?.open()"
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
                                    d="M18.0733 13.8106H12.0109C11.8505 13.3442 11.5486 12.9396 11.1472 12.653C10.7458 12.3665 10.2649 12.2124 9.77174 12.2122C8.72774 12.2122 7.86374 12.8818 7.53974 13.8106H6.47414C6.07814 13.8106 5.75414 14.1346 5.75414 14.5306C5.75414 14.9266 6.07814 15.2506 6.47414 15.2506H7.50374C7.79174 16.2442 8.69174 16.9714 9.77894 16.9714C10.8661 16.9714 11.7589 16.2442 12.0469 15.2506H18.0733C18.4693 15.2506 18.7933 14.9266 18.7933 14.5306C18.7933 14.1346 18.4693 13.8106 18.0733 13.8106ZM9.77894 15.5314C9.26054 15.5314 8.84294 15.1138 8.84294 14.5882C8.84294 14.0626 9.26054 13.6522 9.77894 13.6522C10.2973 13.6522 10.7149 14.0698 10.7149 14.5954C10.7149 15.121 10.2973 15.5314 9.77894 15.5314ZM6.43094 9.49781H11.6221C11.9317 10.5418 12.8821 11.305 14.0269 11.305C15.1717 11.305 16.1149 10.5418 16.4317 9.49781H18.0301C18.4261 9.49781 18.7501 9.17381 18.7501 8.77781C18.7501 8.38181 18.4261 8.05781 18.0301 8.05781H16.4317C16.1221 7.02101 15.1645 6.25781 14.0269 6.25781C12.8893 6.25781 11.9389 7.02101 11.6293 8.05781H6.43094C6.03494 8.05781 5.71094 8.38181 5.71094 8.77781C5.71094 9.17381 6.03494 9.49781 6.43094 9.49781ZM14.0269 7.69781C14.6245 7.69781 15.1069 8.18021 15.1069 8.78501C15.1069 9.38981 14.6245 9.86501 14.0269 9.86501C13.4293 9.86501 12.9469 9.38261 12.9469 8.77781C12.9469 8.17301 13.4293 7.69781 14.0269 7.69781Z"
                                    fill="#FF563A"
                                />
                            </svg>
                        </template>
                    </AppButton>

                    <div class="flats-catalog flats__catalog">
                        <div
                            class="js-ajax-content-placeholder js-ajax-content-placeholder--background--dark"
                            :class="{ 'js-active-ajax-content-placeholder': showLoader }"
                        >
                            <div class="flats-catalog__list">
                                <div
                                    v-if="isLoading"
                                    v-for="i in 9"
                                    class="flats-catalog__placeholder-loading-el placeholder-loading"
                                >
                                    <div class="placeholder-loading__el"></div>
                                </div>

                                <p
                                    v-else-if="apartments.length === 0"
                                    class="flats-catalog-error-text title-h4"
                                >
                                    По вашему запросу найдено 0 планировок. Измените настройки
                                    фильтра или сбросьте его.
                                </p>

                                <template v-else v-for="flat in apartments" :key="flat.id">
                                    <AppDomcmsFlatCard
                                        :fields="fields"
                                        :settingsData="settingsData"
                                        :flat="flat"
                                        :buildings="defaultFilter?.buildings"
                                        :defaultModalData="defaultModalData"
                                    />
                                </template>
                            </div>

                            <AppButton
                                v-if="!allApartmentsAreDisplayed"
                                :disabled="showLoader"
                                class="flats-catalog__show-more-btn"
                                @click="showMore"
                                :button-data="{
                                    type: 'submit',
                                    hasPreloader: true,
                                }"
                                :colors="setButtonColors('show_more', fields)"
                                :label="fields?.show_more_label"
                            />
                        </div>
                    </div>
                </template>

                <p v-else class="flats-catalog-error-text title-h4">Что-то пошло не так</p>
            </div>
        </div>
    </div>
</template>
