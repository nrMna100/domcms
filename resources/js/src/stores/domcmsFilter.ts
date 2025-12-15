import { defineStore } from 'pinia';
import { computed, ref, toRaw, watch } from 'vue';
import axios from 'axios';
import { executeWithMinimumDelay } from '@/utils/helpers';

export const useDomcmsFiltersStore = defineStore('filters', () => {
    let apiResponse = ref<object | null>(null);

    let apartments = ref([]);
    let pagination = ref({});
    let defaultFilter = ref({});

    let activeFilters = ref({});
    let isLoading = ref<boolean>(true);
    let initFailed = ref<boolean | null>(false);
    let showLoader = ref<boolean | null>(false);

    const allApartmentsAreDisplayed = computed(
        () => apartments?.value?.length === pagination?.value?.total
    );

    async function initialize() {
        apiResponse.value = await executeWithMinimumDelay(fetchCatalogData(), 1500);
        /*
      When we click on an anchor link in the header, it usually takes more time to scroll to the section than load flats filter.
      If that's the case then page height change happens before the scroll can scroll to the section.
      That leads to the wrong scroll top offset value to the section
      */

        isLoading.value = false;

        if (!apiResponse?.value || apiResponse.value?.result?.items?.length === 0) {
            initFailed.value = true;
            return;
        }

        defaultFilter.value = apiResponse?.value?.result?.filters;
        pagination.value = apiResponse?.value?.result?.pagination;
        apartments.value = apiResponse?.value?.result?.items;
    }

    async function fetchCatalogData(queryParams?: Object) {
        try {
            showLoader.value = true;

            const defaultQueryParams = {
                limit: 9,
                type: 'apartment',
                sort: 'room_count',
            };

            const cleanFilterData = (params: Record<string, any>): Record<string, any> => {
                const result: Record<string, any> = {};

                for (const [key, value] of Object.entries(params)) {
                    const rawVal = toRaw(value);
                    if (rawVal === null || (Array.isArray(rawVal) && rawVal.length === 0)) {
                        continue;
                    }

                    result[key] = Array.isArray(rawVal) ? rawVal.join(',') : rawVal;
                }

                return result;
            };

            const cleanedCatalogParams = queryParams ? cleanFilterData(queryParams) : {};

            const response = await axios.get('/api/apartment.items.get', {
                params: { ...cleanedCatalogParams, ...defaultQueryParams },
            });

            showLoader.value = false;
            return response.data;
        } catch (error) {
            console.error('Error fetching catalog data:', error);
            showLoader.value = false;
            return null;
        }
    }

    const updateCatalogData = async (queryParams: Object) => {
        apiResponse.value = await fetchCatalogData(queryParams);

        if (!apiResponse?.value) {
            return;
        }

        pagination.value = apiResponse?.value?.result?.pagination;
        apartments.value = apiResponse?.value?.result?.items;
    };

    async function showMore() {
        apiResponse.value = await fetchCatalogData({
            ...activeFilters.value,
            ...{ page: pagination.value.current + 1 },
        });

        if (!apiResponse?.value) {
            return;
        }

        pagination.value = apiResponse?.value?.result?.pagination;
        apartments.value.push(...apiResponse?.value?.result?.items);
    }

    function resetFilter(refs?: Array<any>) {
        activeFilters.value = {};

        refs?.forEach((ref) => {
            ref.clear();
        });
    }

    watch(
        activeFilters,
        (newFilters) => {
            updateCatalogData(newFilters);
        },
        { deep: true }
    );

    return {
        apartments,
        pagination,
        defaultFilter,
        activeFilters,
        allApartmentsAreDisplayed,
        isLoading,
        initFailed,
        showLoader,
        resetFilter,
        initialize,
        showMore,
    };
});
