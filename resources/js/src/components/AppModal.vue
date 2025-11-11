<script lang="ts" setup>
import { PropType, ref, watch } from 'vue';
import AppForm from '@/components/AppForm.vue';
import AppInput from '@/components/AppInput.vue';
import MainButton from '@/components/MainButton.vue';
import Agreement from '@/components/Agreement.vue';
import FooterData = App.Data.FooterData;

const props = defineProps({
    footerData: Object as PropType<FooterData>,
    menuIsOpened: Boolean,
    modalData: Object,
});

const formIsSubmitted = ref(false);

watch(
    () => props.menuIsOpened,
    (newValue) => {
        if (!newValue && formIsSubmitted.value) {
            setTimeout(() => {
                formIsSubmitted.value = false;
            }, 300);
        }
    }
);

const handleFormSuccess = () => {
    formIsSubmitted.value = true;
};
</script>

<template>
    <div class="modal">
        <p class="modal__title">
            {{ formIsSubmitted ? 'Спасибо!' : modalData?.title }}
        </p>
        <p class="modal__subtitle">
            {{ formIsSubmitted ? 'Спасибо еще раз!' : modalData?.subtitle }}
        </p>

        <AppForm v-if="!formIsSubmitted" @success="handleFormSuccess">
            <template
                #default="{
                    handleFieldUpdate,
                    handleFieldValidation,
                    handleAgreementChange,
                    isSubmitting,
                    isFormValid,
                }"
            >
                <div class="modal__form form">
                    <div class="modal__inputs">
                        <AppInput
                            :maxlength="100"
                            inputmode="text"
                            name="first_name"
                            placeholder="Имя"
                            type="text"
                            @validation="(isValid) => handleFieldValidation('first_name', isValid)"
                            @update:value="(value) => handleFieldUpdate('first_name', value)"
                        />

                        <AppInput
                            inputmode="tel"
                            name="phone"
                            placeholder="Телефон"
                            required
                            type="tel"
                            @validation="(isValid) => handleFieldValidation('phone', isValid)"
                            @update:value="(value) => handleFieldUpdate('phone', value)"
                        />

                        <AppInput name="ya_goal" type="hidden" />
                        <AppInput name="email_title" type="hidden" />
                        <AppInput name="flat" type="hidden" />
                    </div>

                    <Agreement
                        :agreementLinkText="footerData?.agreement_link_text"
                        :agreementText="footerData?.agreement_text"
                        class="modal__agreement"
                        @agreementChange="handleAgreementChange"
                    />

                    <MainButton
                        :button-data="{
                            type: 'submit',
                            disabled: !isFormValid || isSubmitting,
                            hasPreloader: true,
                            isLoading: isSubmitting,
                        }"
                        class="modal__submit-btn"
                        label="Отправить"
                    />
                </div>
            </template>
        </AppForm>
    </div>
</template>
