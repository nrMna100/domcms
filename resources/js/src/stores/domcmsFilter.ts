import { defineStore } from 'pinia';
import { onMounted, ref, toRaw, watch } from 'vue';
import axios from 'axios';

export const useDomcmsFiltersStore = defineStore('filters', () => {
    let catalogApiResponse = ref<object | null>(null);

    let flats = ref([]);
    let pagination = ref({});
    let defaultFilter = ref({});

    let filterDataForUpdate = ref({});
    let isLoading = ref<boolean>(true);
    let initFailed = ref<boolean | null>(null);
    let showLoader = ref<boolean | null>(null);

    let isInitialized = ref<boolean | null>(null);

    if (!isInitialized.value) init();

    async function useFetchCatalogData(queryParams?: Object) {
        try {
            const defaultQueryParams = {
                limit: 1,
                type: 'apartment',
                sort: 'room_count',
            };

            const cleanQueryParams = (params: Record<string, any>): Record<string, any> => {
                const result: Record<string, any> = {};

                for (const [key, value] of Object.entries(params)) {
                    const rawVal = toRaw(value);
                    if (
                        rawVal === null ||
                        rawVal === undefined ||
                        (Array.isArray(rawVal) && rawVal.length === 0)
                    ) {
                        continue;
                    }

                    result[key] = Array.isArray(rawVal) ? rawVal.join(',') : rawVal;
                }

                return result;
            };

            const cleanedCatalogParams = queryParams ? cleanQueryParams(queryParams) : {};

            const response = await axios.get('/api/apartment.items.get', {
                params: { ...cleanedCatalogParams, ...defaultQueryParams },
            });

            return response.data;
        } catch (error) {
            console.error('Error fetching catalog data:', error);
            return null;
        }
    }
    async function init() {
        catalogApiResponse.value = await useFetchCatalogData();
        isInitialized.value = true;
        isLoading.value = false;

        if (!catalogApiResponse?.value) {
            initFailed.value = true;
            return;
        }

        defaultFilter.value = catalogApiResponse?.value?.result?.filters;
        pagination.value = catalogApiResponse?.value?.result?.pagination;
        flats.value = catalogApiResponse?.value?.result?.items;

        if (catalogApiResponse?.value?.result?.items?.length === 0) {
            initFailed.value = true;
            return;
        }
    }

    const fetchCatalogData = async (queryParams: Object) => {
        showLoader.value = true;

        catalogApiResponse.value = await useFetchCatalogData(queryParams);
        showLoader.value = false;

        if (!catalogApiResponse?.value) {
            return;
        }

        pagination.value = catalogApiResponse?.value?.result?.pagination;
        flats.value = catalogApiResponse?.value?.result?.items;
    };

    async function showMore() {
        showLoader.value = true;

        catalogApiResponse.value = await useFetchCatalogData({
            ...filterDataForUpdate.value,
            ...{ page: pagination.value.current + 1 },
        });
        showLoader.value = false;

        if (!catalogApiResponse?.value) {
            return;
        }

        pagination.value = catalogApiResponse?.value?.result?.pagination;

        flats.value.push(...catalogApiResponse?.value?.result?.items);
    }

    const getDefaultParams = () => {
        return {
            rooms: [],
            buildings: [],
            min_area: defaultFilter.value?.min_area,
            max_area: defaultFilter.value?.max_area,
            min_price: defaultFilter.value?.min_price,
            max_price: defaultFilter.value?.max_price,
            is_promotional: false,
        };
    };

    watch(
        filterDataForUpdate,
        (newFilters) => {
            fetchCatalogData(newFilters);
        },
        { deep: true }
    );

    return {
        flats,
        pagination,
        defaultFilter,
        filterDataForUpdate,
        getDefaultParams,
        isLoading,
        initFailed,
        showLoader,
        showMore,
    };
});
