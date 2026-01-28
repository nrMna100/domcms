<script lang="ts" setup>
import { computed } from 'vue';
import { calculateDiscountedPrice, formatPrice } from '@/utils/helpers';

const props = defineProps<{
    apartment?: Object;
    settingsData?: Object;
}>();

const newPrice = computed(() => {
    if (!props?.apartment?.price) return null;

    return [
        props?.settingsData?.price_prefix,
        formatPrice(calculateDiscountedPrice(props.apartment.price, props?.apartment?.discount ?? 0)),
        props?.settingsData?.price_postfix,
    ].join(' ');
});

const oldPrice = computed(() => {
    if (!props?.apartment?.price) return null;

    return [formatPrice(props.apartment.price), props?.settingsData?.price_postfix].join(' ');
});
</script>

<template>
    <div class="apartment-price">
        <div v-if="apartment?.discount" class="apartment-price__discount-wrapper">
            <span v-if="newPrice" class="apartment-price__value title-h4">
                {{ newPrice }}
            </span>

            <del v-if="oldPrice" class="text apartment-price__old-price">
                {{ oldPrice }}
            </del>

            <span v-if="apartment?.discount" class="apartment-price__discount">
                {{ `${apartment.discount}%` }}
            </span>
        </div>

        <span v-else v-if="newPrice" class="apartment-price__value title-h4">
            {{ newPrice }}
        </span>
    </div>
</template>
