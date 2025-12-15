import { defineStore } from 'pinia';
import { computed, ref, toRaw, watch } from 'vue';
import axios from 'axios';
import { executeWithMinimumDelay } from '@/utils/helpers';

export const useDomoplanerFilterStore = defineStore('domoplanerFilter', () => {
    let apartments = <Array<any>>[];

    let defaultVisibleCount = ref(9);
    let visibleCount = ref(defaultVisibleCount.value);

    let activeFilters = ref({});
    let defaultFilterData = ref({});
    let foundApartments = ref<Array<any>>([]);

    let isLoading = ref<boolean>(true);
    let initFailed = ref<boolean | null>(false);

    const allApartmentsAreDisplayed = computed(
        () => foundApartments?.value?.length === visibleCount?.value
    );

    async function initialize(domoplaner_feed_id: string) {
        const apiResponse = await executeWithMinimumDelay(getCatalogData(domoplaner_feed_id), 1500);
        /*
      When we click on an anchor link in the header, it usually takes more time to scroll to the section than load flats filter.
      If that's the case then page height change happens before the scroll can scroll to the section.
      That leads to the wrong scroll top offset value to the section
      */

        isLoading.value = false;

        if (
            !apiResponse?.success ||
            !apiResponse?.data?.data ||
            apiResponse.data.data.length === 0
        ) {
            initFailed.value = true;
            return;
        }

        apartments = [...apiResponse.data.data];

        foundApartments.value = apartments;
        defaultFilterData.value = getDefaultFilterData();
    }
    async function getCatalogData(domoplaner_feed_id: string) {
        try {
            const response = await axios.get('/api/domoplaner.feed.get', {
                params: { feed_id: domoplaner_feed_id },
            });

            const data = response.data;

            if (data.success) {
                return data;
            } else {
                console.error('Error fetching catalog data:', data.error_message);
                return null;
            }
        } catch (error) {
            console.error('Error fetching catalog data:', error);
            return null;
        }
    }

    function getDefaultFilterData() {
        if (apartments.length === 0) return {};

        const prices = apartments.map((a) => a.price);
        const areas = apartments.map((a) => a.area);

        return {
            min_price: Math.min(...prices),
            max_price: Math.max(...prices),
            min_area: Math.min(...areas),
            max_area: Math.max(...areas),
            rooms: [...new Set(apartments.map((a) => a.rooms))].sort((a, b) => a - b),
            floors: [...new Set(apartments.map((a) => a.floor))].sort((a, b) => a - b),
        };
    }

    function getFilteredApartments(filterData: Object) {
        return apartments.filter((apartment) => {
            if (filterData.min_area && filterData.max_area) {
                if (apartment.area < filterData.min_area || apartment.area > filterData.max_area) {
                    return false;
                }
            }

            if (filterData.min_price && filterData.max_price) {
                if (
                    apartment.price < filterData.min_price ||
                    apartment.price > filterData.max_price
                ) {
                    return false;
                }
            }

            if (filterData.rooms) {
                if (!filterData.rooms.includes(apartment.rooms)) {
                    return false;
                }
            }

            if (filterData.floors) {
                if (!filterData.floors.includes(String(apartment.floor))) {
                    return false;
                }
            }

            return true;
        });
    }

    function showMore() {
        visibleCount.value = Math.min(
            visibleCount.value + defaultVisibleCount.value,
            foundApartments.value.length
        );
    }
    function updateCatalogData(newFilters: Object) {
        const cleanFilterData = (params: Record<string, any>): Record<string, any> => {
            const result: Record<string, any> = {};

            for (const [key, value] of Object.entries(params)) {
                const rawVal = toRaw(value);
                if (rawVal === null || (Array.isArray(rawVal) && rawVal.length === 0)) {
                    continue;
                }

                result[key] = rawVal;
            }

            return result;
        };

        foundApartments.value = getFilteredApartments(cleanFilterData(newFilters));
        visibleCount.value = Math.min(defaultVisibleCount.value, foundApartments.value.length);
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
        allApartmentsAreDisplayed,
        foundApartments,
        visibleCount,
        activeFilters,
        isLoading,
        initFailed,
        defaultFilterData,
        showMore,
        initialize,
        resetFilter,
    };
});
