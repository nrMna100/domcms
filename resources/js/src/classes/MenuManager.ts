import type Menu from './Menu'

class MenuManager {
    private static instance: MenuManager
    private menus: Map<string, Menu> = new Map()

    public static getInstance(): MenuManager {
        if (!MenuManager.instance) {
            MenuManager.instance = new MenuManager()
        }
        return MenuManager.instance
    }

    registerMenu(menu: Menu) {
        this.menus.set(menu.menuName, menu)
    }

    get isAnyMenuOpen(): boolean {
        return Array.from(this.menus.values()).some(menu => menu.isOpenValue)
    }
}

export const menuManager = MenuManager.getInstance()
