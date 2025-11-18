<script setup lang="ts">
import MainButton from '@/components/MainButton.vue';
</script>

<template>
    <div class="flats section">
        <div class="container">
            <h2 class="section__title section__title--color--black">Выбрать квартиры</h2>

            <div class="section__content js-flats-content">
                <div class="desktop-flats-filter flats__desktop-flats-filter">
                    <div
                        class="js-block-to-insert-filter js-ajax-content-placeholder js-ajax-content-placeholder--background--dark"
                    >
                        <div class="desktop-flats-filter-placeholders-loading">
                            <div
                                v-for="i in 6"
                                class="desktop-flats-filter-placeholders-loading__el placeholder-loading"
                            >
                                <div class="placeholder-loading__el"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <MainButton />

                <div class="flats-catalog flats__catalog">
                    <div
                        class="js-ajax-content-placeholder js-ajax-content-placeholder--background--dark"
                    >
                        <div class="flats-catalog__list">
                            <div
                                v-for="i in 9"
                                class="flats-catalog__placeholder-loading-el placeholder-loading"
                            >
                                <div class="placeholder-loading__el"></div>
                            </div>
                        </div>

                        <MainButton class="flats-catalog__show-more-btn" :withBorder="true" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
