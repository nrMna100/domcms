<script setup lang="ts">
import Menu from '@/classes/Menu';

const {
    closeButtonSize = 'default',
    closeButtonTheme = 'light',
    isFullSize = false,
    hasCloseButton = true,
} = defineProps<{
    closeButtonSize?: 'default' | 'small';
    closeButtonTheme?: 'light' | 'dark';
    menu: Menu;
    contentClass?: string;
    isFullSize?: boolean;
    hasCloseButton?: boolean;
}>();
</script>

<template>
    <div
        class="sidebar"
        :class="{ 'sidebar--open': menu.isOpenValue, 'sidebar--full-size': isFullSize }"
        :inert="!menu.isOpenValue"
    >
        <div class="sidebar__background" @click="menu.close()"></div>
        <div class="sidebar__content">
            <button
                v-if="hasCloseButton"
                class="close-sidebar-btn sidebar__close-btn"
                :class="[
                    `close-sidebar-btn--size--${closeButtonSize}`,
                    `close-sidebar-btn--theme--${closeButtonTheme}`,
                ]"
                type="button"
                aria-label="Закрыть меню"
                @click="menu.close()"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="10"
                    height="10"
                    viewBox="0 0 10 10"
                    fill="none"
                >
                    <path
                        fill-rule="evenodd"
                        clip-rule="evenodd"
                        d="M9.28039 1.78033C9.57328 1.48744 9.57328 1.01256 9.28039 0.71967C8.9875 0.426777 8.51262 0.426777 8.21973 0.71967L5.00006 3.93934L1.85577 0.795048C1.56288 0.502155 1.088 0.502154 0.795111 0.795048C0.502217 1.08794 0.502218 1.56281 0.79511 1.85571L3.9394 5L0.795109 8.14429C0.502216 8.43718 0.502216 8.91206 0.795109 9.20495C1.088 9.49784 1.56288 9.49784 1.85577 9.20495L5.00006 6.06066L8.21973 9.28033C8.51262 9.57322 8.9875 9.57322 9.28039 9.28033C9.57328 8.98744 9.57328 8.51256 9.28039 8.21967L6.06072 5L9.28039 1.78033Z"
                        fill="#1C1C1C"
                    />
                </svg>
            </button>

            <template v-if="contentClass">
                <div :class="contentClass">
                    <slot />
                </div>
            </template>

            <template v-else>
                <slot />
            </template>
        </div>
    </div>
</template>
