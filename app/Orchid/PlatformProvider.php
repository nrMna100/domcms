<?php

declare(strict_types=1);

namespace App\Orchid;

use App\Models\ResidentialComplex;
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
                        ->permission(['platform.access.admin', 'site.view'])
                        ->route('site.pages.main'),
                     Menu::make('Политика конфиденциальности')
                         ->permission(['platform.access.admin', 'site.view'])
                         ->route('site.pages.policy')
                ])
                ->permission(['platform.access.admin', 'site.view'])
                ->title('Сайт'),
            Menu::make('Настройки')
                ->icon('gear')
                ->route('site.pages.settings')
                ->permission(['platform.access.admin', 'site.settings'])
                ->divider(),

            Menu::make('Список домов')
                ->icon('buildings')
                ->route(config('platform.index'))
                ->title('Цифровой каталог'),
            Menu::make('Список лейблов')
                ->icon('bookmarks')
                ->route('catalog.label.list'),
            Menu::make('Список тегов')
                ->icon('tags')
                ->route('catalog.tag.list'),
            Menu::make('Список фидов')
                ->icon('filetype-xml')
                ->route('catalog.feeds.list'),
            Menu::make('Настройки')
                ->icon('gear')
                ->route('catalog.settings')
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
            ItemPermission::group('Сайт')
                ->addPermission('site.settings', 'Настройки')
                ->addPermission('site.edit', 'Редактирование')
                ->addPermission('site.view', 'Просмотр'),
            ItemPermission::group('Цифровой каталог')
                ->addPermission('catalog.settings', 'Настройки')
                ->addPermission('catalog.edit', 'Редактирование')
                ->addPermission('catalog.view', 'Просмотр'),
            ItemPermission::group(__('System'))
                ->addPermission('platform.systems.roles', __('Roles'))
                ->addPermission('platform.systems.users', __('Users')),
        ];
    }
}
