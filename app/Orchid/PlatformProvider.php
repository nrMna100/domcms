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
                        ->route('site.pages.main')
                ])
                ->permission(['platform.access.admin', 'site.view'])
                ->title('Сайт'),
            Menu::make('Настройки')
                ->icon('gear')
                ->route('site.pages.settings')
                ->permission(['platform.access.admin', 'site.settings'])
                ->divider(),

            Menu::make('Список ЖК')
                ->icon('buildings')
                ->route(config('platform.index'))
                ->title('Цифровой каталог'),
            Menu::make('Список лейблов')
                ->icon('bookmarks')
                ->route('catalog.label.list'),
            Menu::make('Список тегов')
                ->icon('tags')
                ->route('catalog.tag.list')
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
        $residential_complex_permission = ItemPermission::group('Доступ к ЖК');
        foreach (ResidentialComplex::all() as $complex) {
            $residential_complex_permission->addPermission('complex.'.$complex->id, $complex->name);
        }
        return [
            ItemPermission::group(__('Access control'))
                ->addPermission('platform.access.admin', __('Admin')),
            ItemPermission::group('Сайт')
                ->addPermission('site.settings', 'Настройки')
                ->addPermission('site.edit', 'Редактирование')
                ->addPermission('site.view', 'Просмотр'),
            ItemPermission::group('Цифровой каталог')
                ->addPermission('site.settings', 'Настройки')
                ->addPermission('site.edit', 'Редактирование')
                ->addPermission('site.view', 'Просмотр'),
            $residential_complex_permission,
            ItemPermission::group(__('System'))
                ->addPermission('platform.systems.roles', __('Roles'))
                ->addPermission('platform.systems.users', __('Users')),
        ];
    }
}
