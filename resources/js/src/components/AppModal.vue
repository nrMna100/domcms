<!-- components/Modal.vue -->
<script setup lang="ts">

import AppInput from '@/components/AppInput.vue';
import MainButton from '@/components/MainButton.vue';
import Agreement from '@/components/Agreement.vue';
import AppForm from '@/components/AppForm.vue';
import { PropType, ref, watch } from 'vue';
import FooterData = App.Data.FooterData;

const props = defineProps({
    footerData: Object as PropType<FooterData>,
    menuIsOpened: Boolean,
});

const formIsSubmitted = ref(false);

watch(() => props.menuIsOpened, (newValue) => {
    if ( !newValue && formIsSubmitted.value ) {
        setTimeout(() => {
            formIsSubmitted.value = false;
        }, 300)
    }
});

</script>

<template>
    <div class="modal">
        <p class="modal__title">
            {{ formIsSubmitted ? 'Спасибо!' : 'Заголовок' }}
        </p>
        <p class="modal__subtitle">
            {{ formIsSubmitted ? 'Спасибо еще раз!' : 'Подзаголовок' }}
        </p>

        <AppForm v-if="!formIsSubmitted" @success="formIsSubmitted = true">
            <template v-slot="{
                validationState,
                isSubmitting,
                handleFieldValidation,
                handleAgreementChange,
                handleFieldUpdate
              }">
                <div class="modal__form form">
                    <div class="modal__inputs">
                        <AppInput
                            inputmode="text"
                            name="first_name"
                            type="text"
                            placeholder="Имя"
                            :maxlength="100"

                            @update:value="(value) => handleFieldUpdate('first_name', value)"
                            @validation="(isValid) => handleFieldValidation('first_name', isValid)"
                        />

                        <AppInput
                            inputmode="tel"
                            name="phone"
                            type="tel"
                            placeholder="Телефон"
                            :is-required="true"

                            @update:value="(value) => handleFieldUpdate('phone', value)"
                            @validation="(isValid) => handleFieldValidation('phone', isValid)"
                        />

                        <AppInput
                            name="ya_goal"
                            type="hidden"

                        />

                        <AppInput
                            name="email_title"
                            type="hidden"

                        />

                        <AppInput
                            name="flat"
                            type="hidden"

                        />
                    </div>

                    <Agreement
                        class="modal__agreement"
                        :agreementText="footerData?.agreement_text"
                        :agreementLinkText="footerData?.agreement_link_text"
                        @agreementChange="handleAgreementChange"
                    />

                    <MainButton
                        class="modal__submit-btn"
                        :button-data="{
                          type: 'submit',
                          disabled: !validationState.isValid || isSubmitting,
                          hasPreloader: true,
                          isLoading: isSubmitting
                        }"
                        label="Отправить"
                    />
                </div>
            </template>
        </AppForm>
    </div>
</template>
