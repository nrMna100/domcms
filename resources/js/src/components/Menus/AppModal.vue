<script lang="ts" setup>
import { PropType, ref, watch } from 'vue';
import AppForm from '@/components/AppForm.vue';
import AppInput from '@/components/AppInput.vue';
import AppButton from '@/components/AppButton.vue';
import AppAgreement from '@/components/AppAgreement.vue';
import ColorsData = App.Data.ColorsData;
import { setButtonColors } from '@/utils/helpers';

const props = defineProps({
    settingsData: Object,
    thanksModalMenu: Object,
    menu: Object,
    colorsData: Object as PropType<ColorsData>,
});

const formIsSubmitted = ref(false);
const firstName = ref('');
const phoneNumber = ref('');
const isAgreed = ref(false);

watch(formIsSubmitted, (newValue) => {
    if (newValue) {
        props?.thanksModalMenu?.open();
        props?.menu?.close();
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
    <div class="modal">
        <p class="title-h2">
            {{ menu?.params?.value?.title }}
        </p>
        <p class="modal__subtitle text">
            {{ menu?.params?.value?.subtitle }}
        </p>

        <AppForm
            class="modal__form form"
            @success="handleFormSuccess"
            :ya-goal="menu?.params?.value?.submit_yandex_goal"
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
                <div class="modal__inputs">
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
                        @validation="updateFieldValidation"
                    />

                    <AppInput
                        name="email_title"
                        type="hidden"
                        :value="menu?.params?.value?.title"
                    />
                    <AppInput name="flat" type="hidden" :value="menu?.params?.value?.flat" />
                </div>

                <AppAgreement
                    v-model="isAgreed"
                    :agreementText="settingsData?.form_agreement_text"
                    class="modal__agreement"
                    @agreementChange="updateAgreementValidation"
                    @registerValidator="registerValidator"
                />

                <AppButton
                    :button-data="{
                        type: 'submit',
                        disabled: !isFormValid || isSubmitting,
                        hasPreloader: true,
                        isLoading: isSubmitting,
                    }"
                    :colors="setButtonColors('modal_submit', colorsData)"
                    :label="menu?.params?.value?.submit_label"
                    class="modal__submit-btn"
                />
            </template>
        </AppForm>
    </div>
</template>
