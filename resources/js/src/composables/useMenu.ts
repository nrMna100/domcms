import { ref, watch, computed } from 'vue';

type MenuParams = Record<string, any>;

const openMenuCount = ref(0);

export const isAnyMenuOpen = computed(() => openMenuCount.value > 0);

export function useMenu() {
    const isOpen = ref(false);
    const params = ref<MenuParams>({});

    const updateCounter = (open: boolean) => {
        if (open) {
            openMenuCount.value++;
        } else {
            openMenuCount.value = Math.max(0, openMenuCount.value - 1);
        }
    };

    const open = (openOptions: MenuParams = {}) => {
        document.querySelector('body').style.overflow = 'hidden';
        params.value = { ...openOptions };
        isOpen.value = true;

        updateCounter(true);
    };

    const close = () => {
        document.querySelector('body').style.overflow = 'auto';
        setTimeout(() => {
            params.value = {};
        }, 150);
        isOpen.value = false;

        updateCounter(false);
    };

    watch(isOpen, (newValue) => {
        updateCounter(newValue);
    });

    return {
        isOpen,
        params,
        open,
        close,
    };
}
