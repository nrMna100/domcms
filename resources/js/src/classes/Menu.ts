import { ref, type Ref } from 'vue'
import { menuManager } from '@/classes/MenuManager';

export default class Menu {
    public isOpen: Ref<boolean>
    public menuName: string

    constructor(menuName: string) {
        this.menuName = menuName;
        this.isOpen = ref(false)
        menuManager.registerMenu(this)
    }

    get isOpenValue(): boolean {
        return this.isOpen.value
    }

    open() {
        this.isOpen.value = true
        document.body.style.overflow = 'hidden'
    }

    close() {
        this.isOpen.value = false
        document.body.style.overflow = ''
    }
}

