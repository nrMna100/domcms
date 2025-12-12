import { defineStore } from 'pinia';
import { onMounted, ref, toRaw, watch } from 'vue';
import axios from 'axios';

export const useDomoplanerFilterStore = (domoplaner_feed_id: string) =>
    defineStore('domoplanerFilter', () => {
        let catalogApiResponse = ref<object | null>(null);

        let amountOfVisibleFlats = ref(0);
        let defaultAmountOfFlats = ref(9);

        let filterDataForUpdate = ref({});
        let apartments = ref([]);
        let defaultFilter = ref({});
        let foundApartments = ref({});
        let maxVisibleCard = ref(defaultAmountOfFlats.value);

        let isLoading = ref<boolean>(true);
        let initFailed = ref<boolean | null>(null);

        let isInitialized = ref<boolean | null>(null);
        async function useDomoplanerFetchCatalogData(domoplaner_feed_id: string) {
            try {
                const response = await axios.get('/api/domoplaner.feed.get', {
                    params: {
                        feed_id: domoplaner_feed_id,
                    },
                });

                const data = response.data;

                if (data.success) {
                    return response.data;
                } else {
                    console.error('Error fetching catalog data:', data.error_message);
                    return null;
                }
            } catch (error) {
                console.error('Error fetching catalog data:', error);
                return null;
            }
        }

        async function init(domoplaner_feed_id: string) {
            catalogApiResponse.value = await useDomoplanerFetchCatalogData(domoplaner_feed_id);
            isInitialized.value = true;
            isLoading.value = false;

            if (!catalogApiResponse?.value || !catalogApiResponse.value.success) {
                initFailed.value = true;
                return;
            }

            if (catalogApiResponse?.value?.data?.data) {
                apartments.value = [...catalogApiResponse.value.data.data];
                foundApartments.value = apartments.value;
                amountOfVisibleFlats.value = apartments.value.length;
            }

            defaultFilter.value = getFilterData(apartments);

            if (apartments.value?.length === 0) {
                initFailed.value = true;
                return;
            }
        }

        onMounted(() => {
            if (!isInitialized.value) init(domoplaner_feed_id);
        });

        function getFilterData(apartments: Array<any>) {
            if (apartments.length === 0) return {};

            return {
                min_price: getPrice('min', apartments),
                max_price: getPrice('max', apartments),
                min_area: getArea('min', apartments),
                max_area: getArea('max', apartments),
                rooms: getRooms(apartments),
                floors: getFloors(apartments),
            };
        }

        function getPrice(type: 'min' | 'max', apartments: Array<any>): number {
            if (apartments.value.length === 0) return 0;

            return type === 'max'
                ? apartments.value.reduce((max, flat) => Math.max(max, flat.price), 0)
                : apartments.value.reduce((min, flat) => Math.min(min, flat.price), Infinity);
        }

        function getArea(type: 'min' | 'max', apartments: Array<any>): number {
            if (apartments.value.length === 0) return 0;

            return type === 'max'
                ? apartments.value.reduce((max, flat) => Math.max(max, flat.area), 0)
                : apartments.value.reduce((min, flat) => Math.min(min, flat.area), Infinity);
        }

        function getRooms(apartments: Array<any>): number[] {
            return [...new Set(apartments.value.map((flat) => flat.rooms))].sort((a, b) => a - b);
        }

        function getFloors(apartments: Array<any>): number[] {
            return [...new Set(apartments.value.map((flat) => flat.floor))].sort((a, b) => a - b);
        }

        const fetchCatalogData = async (newFilters: Object) => {
            const cleanFilters = (params: Record<string, any>): Record<string, any> => {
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

                    result[key] = rawVal;
                }

                return result;
            };

            const cleanedFilters = newFilters ? cleanFilters(newFilters) : {};

            foundApartments.value = getFilteredApartments(cleanedFilters);
            amountOfVisibleFlats.value = foundApartments.value.length;
            maxVisibleCard.value = defaultAmountOfFlats.value;
        };

        function getFilteredApartments(newFilters: Object) {
            return apartments.value.filter((flat) => {
                if (newFilters.min_area && newFilters.max_area) {
                    if (flat.area < newFilters.min_area || flat.area > newFilters.max_area) {
                        return false;
                    }
                }

                if (newFilters.min_price && newFilters.max_price) {
                    if (flat.price < newFilters.min_price || flat.price > newFilters.max_price) {
                        return false;
                    }
                }

                if (newFilters.rooms) {
                    if (!newFilters.rooms.includes(flat.rooms)) {
                        return false;
                    }
                }

                if (newFilters.floors) {
                    if (!newFilters.floors.includes(flat.floor)) {
                        return false;
                    }
                }

                return true;
            });
        }

        function showMore() {
            maxVisibleCard.value = Math.min(
                maxVisibleCard.value + defaultAmountOfFlats.value,
                foundApartments.value.length
            );
        }

        watch(
            filterDataForUpdate,
            (newFilters) => {
                fetchCatalogData(newFilters);
            },
            { deep: true }
        );

        return {
            amountOfVisibleFlats,
            foundApartments,
            maxVisibleCard,
            filterDataForUpdate,
            isLoading,
            initFailed,
            defaultFilter,
            showMore,
        };
    })();
