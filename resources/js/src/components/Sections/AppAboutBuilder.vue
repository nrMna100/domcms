<script setup lang="ts">
const props = defineProps<{
    data: Object;
    hasBottomOffset?: boolean;
    order?: number;
}>();
</script>

<template>
    <section
        class="about-builder section"
        :class="{ 'main-content__has-bottom-offset': hasBottomOffset }"
        :style="{
            order: order,
            '--accent-color': data?.fields?.accent_color,
        }"
        id="about_developer"
    >
        <div class="container">
            <div
                v-if="data?.fields?.title || data?.fields?.description"
                class="about-builder__row-wrapper"
            >
                <h2
                    v-if="data.fields.block_title"
                    class="section__title section__title--color--black about-builder__title"
                >
                    {{ data.fields.block_title }}
                </h2>

                <div class="about-builder-info about-builder__info">
                    <p
                        v-if="data.fields.title"
                        class="about-builder-info__title title-h1"
                        v-html="data.fields.title"
                    ></p>

                    <div
                        v-if="data.fields.description"
                        class="about-builder-info__descr"
                        v-html="data.fields.description"
                    ></div>
                </div>
            </div>

            <h2
                v-else
                v-if="data?.fields?.block_title"
                class="section__title section__title--color--black"
            >
                {{ data.fields.block_title }}
            </h2>

            <ul v-if="data?.cards?.length > 0" class="about-builder__card-list">
                <li v-for="(card, index) in data?.cards" :key="index" class="about-builder-card">
                    <p v-if="card.title" class="about-builder-card__title title-h1">
                        {{ card.title }}
                    </p>

                    <p v-if="card.subtitle" class="about-builder-card__subtitle text">
                        {{ card.subtitle }}
                    </p>

                    <div
                        v-if="card.description"
                        class="about-builder-card__descr"
                        v-html="card.description"
                    ></div>
                </li>
            </ul>
        </div>
    </section>
</template>
