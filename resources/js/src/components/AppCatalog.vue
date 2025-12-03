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
const { width } = useWindowSize();
interface Props {
    limit?: number;
    type?: string;
    sort?: string;
    residentialComplexId?: string;
    filterMenu?: Menu;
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

const getFlatsCardToDisplay = () => {
    if (width.value > 1376) return 9;
    if (width.value > 768) return 6;
    return 3;
};

const flatsCardToDisplay = getFlatsCardToDisplay();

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
        id: props.residentialComplexId,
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
            id: props.residentialComplexId,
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
    <div class="flats section">
        <div class="container">
            <h2 class="section__title section__title--color--black">Выбрать квартиры</h2>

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

                            <AppDesktopFlatsFilterData
                                v-else
                                v-model="filterDataForUpdate"
                                :defaultFilter="defaultFilter"
                                :pagination="pagination"
                            />
                        </div>
                    </div>

                    <AppButton
                        class="flats__open-filter-menu-btn"
                        label="Фильтр"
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
                                    v-for="i in flatsCardToDisplay"
                                    class="flats-catalog__placeholder-loading-el placeholder-loading"
                                >
                                    <div class="placeholder-loading__el"></div>
                                </div>

                                <p v-else-if="flats.length === 0" class="flats-catalog-error-text">
                                    По вашему запросу найдено 0 планировок. Измените настройки
                                    фильтра или сбросьте его.
                                </p>

                                <template v-else v-for="flat in flats" :key="flat.id">
                                    <AppFlatCard
                                        :flat="flat"
                                        :config="
                                            allFlatsInResidentialComplexResponse?.apartments?.config
                                        "
                                        :buildings="
                                            allFlatsInResidentialComplexResponse?.apartments
                                                ?.filters?.buildings
                                        "
                                    />
                                </template>
                            </div>

                            <AppButton
                                v-if="!allFlatsAreLoaded"
                                :disabled="showLoader"
                                class="flats-catalog__show-more-btn"
                                @click="showMore"
                                :button-data="{
                                    type: 'submit',
                                    hasPreloader: true,
                                }"
                                label="Показать еще"
                            />
                        </div>
                    </div>
                </template>

                <p v-else class="flats-catalog-error-text">Что-то пошло не так</p>
            </div>
        </div>
    </div>
</template>
