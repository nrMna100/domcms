<script setup lang="ts">
import { useWindowSize } from '@vueuse/core';
import AppButton from '@/components/AppButton.vue';
// import FlatsFilter from '@/classes/FlatsFilter';
import { watch, ref, computed, type Ref, onMounted } from 'vue';
import { useGetDataForRendering, useGetFlatsInResidentialComplex } from '@/composables/useCatalog';
import { executeWithMinimumDelay } from '@/utils/helpers';
import AppDesktopFlatsFilterData from '@/components/AppDesktopFlatsFilterData.vue';
import AppFlatCard from '@/components/Domcms/AppFlatCard.vue';
import { Fancybox } from '@fancyapps/ui';
import Menu from '@/classes/Menu';
import AppResetFilterBtn from '@/components/AppResetFilterBtn.vue';
import AppMobileFlatsFilterData from '@/components/AppMobileFlatsFilterData.vue';
const { width } = useWindowSize();
interface Props {
    limit?: number;
    type?: string;
    sort?: string;
    residentialComplexId?: string;
    menu?: Menu;
}

const props = withDefaults(defineProps<Props>(), {
    limit: 9,
    type: 'apartment',
    sort: 'room_count',
    // residentialComplexId: '9fe42bdb-79a6-4813-9d69-6a1a2bff4d7b', // стройиндустрия
    residentialComplexId: '9dfb5a79-bcf3-4cc0-a99c-3080fcd2b876', // Domcms
});

let allFlatsInResidentialComplexResponse = ref<object | null>(null);
let isLoading = ref<boolean>(true);
let noFlatsInResidentialComplex = ref<boolean | null>(null);
let allBuildings = ref<object | null>(null);
let initFailed = ref<boolean | null>(null);
let showLoader = ref<boolean | null>(null);
let allFlatsAreLoaded = ref<boolean | null>(null);
let flats = ref([]);

let defaultFilter = ref({});
let filterDataForUpdate = ref({});

let pagination = ref({});

async function init() {
    try {
        allFlatsInResidentialComplexResponse.value = await useGetFlatsInResidentialComplex(
            {
                limit: props.limit,
                type: props.type,
                sort: props.sort,
            },
            props.residentialComplexId
        );

        isLoading.value = false;

        if (!allFlatsInResidentialComplexResponse?.value) {
            initFailed.value = true;
            return;
        }

        defaultFilter.value = JSON.parse(
            JSON.stringify(allFlatsInResidentialComplexResponse?.value?.apartments?.filters)
        );

        pagination.value = allFlatsInResidentialComplexResponse?.value?.apartments?.pagination;

        flats.value = allFlatsInResidentialComplexResponse?.value?.apartments?.items;

        noFlatsInResidentialComplex.value =
            allFlatsInResidentialComplexResponse?.value?.apartments?.items?.length === 0;

        if (noFlatsInResidentialComplex.value) {
            initFailed.value = true;
            return;
        }

        allBuildings = allFlatsInResidentialComplexResponse?.value?.apartments?.filters?.buildings;
    } catch (error) {
        initFailed.value = true;
        console.error('An error occurred during initialization:', error);
    }
}

const fetchCatalogData = async (filterDataForUpdate, params) => {
    showLoader.value = true;

    try {
        allFlatsInResidentialComplexResponse.value = await useGetDataForRendering(
            filterDataForUpdate,
            params
        );

        showLoader.value = false;

        pagination.value = allFlatsInResidentialComplexResponse?.value?.apartments?.pagination;

        flats.value = allFlatsInResidentialComplexResponse?.value?.apartments?.items;

        allFlatsAreLoaded.value = flats.value.length === pagination.value.total;
    } catch (error) {
        showLoader.value = false;
        console.error('Failed to fetch:', error);
    }
};

async function showMore(filterDataForUpdate) {
    const params = {
        limit: props.limit,
        type: props.type,
        sort: props.sort,
        page: pagination.value.current + 1,
    };

    showLoader.value = true;

    try {
        allFlatsInResidentialComplexResponse.value = await useGetDataForRendering(
            filterDataForUpdate,
            params
        );

        showLoader.value = false;

        pagination.value = allFlatsInResidentialComplexResponse?.value?.apartments?.pagination;

        flats.value.push(...allFlatsInResidentialComplexResponse?.value?.apartments?.items);

        allFlatsAreLoaded.value = flats.value.length === pagination.value.total;
    } catch (error) {
        showLoader.value = false;
        console.error('Failed to fetch:', error);
    }
}

watch(
    filterDataForUpdate,
    (newFilters) => {
        fetchCatalogData(newFilters, {
            limit: props.limit,
            type: props.type,
            sort: props.sort,
        });
    },
    { deep: true }
);

onMounted(() => {
    init();
});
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

                <AppMobileFlatsFilterData
                    v-else
                    v-model="filterDataForUpdate"
                    :defaultFilter="defaultFilter"
                    :pagination="pagination"
                />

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
