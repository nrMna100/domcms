<script setup lang="ts">
import AppForm from '@/components/AppForm.vue';
import { ref, watch } from 'vue';
import AppAgreement from '@/components/AppAgreement.vue';
import AppInput from '@/components/AppInput.vue';
import AppButton from '@/components/AppButton.vue';
import { setButtonColors } from '@/utils/helpers';

const props = defineProps<{
    settingsData: Object;
    data: Object;
    thanksModalMenu: Object;
    hasBottomOffset?: boolean;
    order?: number;
}>();

const formIsSubmitted = ref(false);
const firstName = ref('');
const phoneNumber = ref('');
const isAgreed = ref(false);

watch(formIsSubmitted, (newValue) => {
    if (newValue) {
        props?.thanksModalMenu?.open();
        formIsSubmitted.value = false;
    }
});
const handleFormSuccess = () => {
    formIsSubmitted.value = true;
    isAgreed.value = false;
    firstName.value = '';
    phoneNumber.value = '';
};
</script>

<template>
    <div
        class="full-size-form section"
        :class="{ 'main-content__has-bottom-offset': hasBottomOffset }"
        :style="{
            '--background-color': data?.fields?.background_color,
            order: order,
        }"
        id="form"
    >
        <div class="container">
            <h2
                v-if="data?.fields?.block_title"
                class="section__title section__title--color--white full-size-form__title"
            >
                {{ data.fields.block_title }}
            </h2>

            <p v-if="data?.fields?.subtitle" class="full-size-form__subtitle text">
                {{ data.fields.subtitle }}
            </p>

            <AppForm
                class="full-size-form__form"
                @success="handleFormSuccess"
                :ya-goal="data?.fields?.form_yandex_metrika_goal"
            >
                <template
                    #default="{
                        updateAgreementValidation,
                        updateFieldValidation,
                        isFormValid,
                        isSubmitting,
                        registerValidator,
                    }"
                >
                    <AppInput
                        v-model="firstName"
                        :maxlength="100"
                        inputmode="text"
                        name="first_name"
                        :placeholder="settingsData?.form_name_placeholder"
                        type="text"
                    />

                    <AppInput
                        v-model="phoneNumber"
                        inputmode="tel"
                        isRequired
                        name="phone"
                        :placeholder="settingsData?.form_phone_placeholder"
                        type="tel"
                        @registerValidator="registerValidator"
                        :customErrorColor="data?.fields?.form_input_error_color"
                        @validation="updateFieldValidation"
                    />

                    <AppInput name="email_title" type="hidden" :value="data?.fields?.block_title" />

                    <AppButton
                        :button-data="{
                            type: 'submit',
                            disabled: !isFormValid || isSubmitting,
                            hasPreloader: true,
                            isLoading: isSubmitting,
                        }"
                        :colors="setButtonColors('form_submit', data?.fields)"
                        :label="data?.fields?.form_submit_label"
                    />

                    <AppAgreement
                        v-model="isAgreed"
                        :agreementText="settingsData?.form_agreement_text"
                        :customErrorColor="data?.fields?.form_input_error_color"
                        class="full-size-form__agreement"
                        theme="white"
                        @agreementChange="updateAgreementValidation"
                        @registerValidator="registerValidator"
                    />
                </template>
            </AppForm>
        </div>
    </div>
</template>
