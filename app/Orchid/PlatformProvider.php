<?php

declare(strict_types=1);

namespace App\Orchid;

use Orchid\Platform\Dashboard;
use Orchid\Platform\ItemPermission;
use Orchid\Platform\OrchidServiceProvider;
use Orchid\Screen\Actions\Menu;
use Orchid\Support\Color;

class PlatformProvider extends OrchidServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @param Dashboard $dashboard
     *
     * @return void
     */
    public function boot(Dashboard $dashboard): void
    {
        parent::boot($dashboard);

        // ...
    }

    /**
     * Register the application menu.
     *
     * @return Menu[]
     */
    public function menu(): array
    {
        return [
            Menu::make('Список страниц')
                ->icon('files-alt')
                ->list([
                    Menu::make('Главная')
                        ->route('platform.pages.main')
                ])
                ->title('Navigation'),
            Menu::make('Список ЖК')
                ->icon('buildings')
                ->route(config('platform.index')),
            Menu::make('Список лейблов')
                ->icon('bookmarks')
                ->route('platform.label.list'),
            Menu::make('Список тегов')
                ->icon('tags')
                ->route('platform.tag.list'),
            Menu::make('Настройки')
                ->icon('gear')
                ->route('platform.pages.settings')
                ->divider(),

            Menu::make(__('Users'))
                ->icon('bs.people')
                ->route('platform.systems.users')
                ->permission('platform.systems.users')
                ->title(__('Access Controls')),
            Menu::make(__('Roles'))
                ->icon('bs.shield')
                ->route('platform.systems.roles')
                ->permission('platform.systems.roles')
                ->divider(),
        ];
    }

    /**
     * Register permissions for the application.
     *
     * @return ItemPermission[]
     */
    public function permissions(): array
    {
        return [
            ItemPermission::group(__('Access control'))
                ->addPermission('platform.access.admin', __('Admin')),
            ItemPermission::group(__('System'))
                ->addPermission('platform.systems.roles', __('Roles'))
                ->addPermission('platform.systems.users', __('Users')),
        ];
    }
}
