<?php

declare(strict_types=1);

    use App\Orchid\Screens\Apartment\ApartmentEditScreen;
    use App\Orchid\Screens\Apartment\ApartmentListScreen;
    use App\Orchid\Screens\Building\BuildingListScreen;
    use App\Orchid\Screens\Label\LabelListScreen;
    use App\Orchid\Screens\Pages\MainScreen;
    use App\Orchid\Screens\Pages\SiteSettingsScreen;
    use App\Orchid\Screens\ResidentialComplex\ResidentialComplexConfigScreen;
    use App\Orchid\Screens\ResidentialComplex\ResidentialComplexListScreen;
    use App\Orchid\Screens\ResidentialComplex\ResidentialComplexSettingsScreen;
    use App\Orchid\Screens\Role\RoleEditScreen;
    use App\Orchid\Screens\Role\RoleListScreen;
    use App\Orchid\Screens\Tag\TagListScreen;
    use App\Orchid\Screens\User\UserEditScreen;
    use App\Orchid\Screens\User\UserListScreen;
    use App\Orchid\Screens\User\UserProfileScreen;
    use Illuminate\Support\Facades\Route;
    use Tabuna\Breadcrumbs\Trail;

    /*
    |--------------------------------------------------------------------------
    | Dashboard Routes
    |--------------------------------------------------------------------------
    |
    | Here is where you can register web routes for your application. These
    | routes are loaded by the RouteServiceProvider within a group which
    | contains the need "dashboard" middleware group. Now create something great!
    |
    */

// Site -> Pages -> Main
Route::screen('/pages/main', MainScreen::class)
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->push('Главная', route('site.pages.main')))
    ->name('site.pages.main');

// Site -> Pages -> Settings
Route::screen('/pages/settings', SiteSettingsScreen::class)
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->push('Настройки', route('site.pages.settings')))
    ->name('site.pages.settings');


// Catalog -> Residential complex -> Building -> Apartment -> edit
Route::screen('/residential_complexes/{residential_complex}/buildings/{building}/apartments/{apartment}/edit', ApartmentEditScreen::class)
    ->name('catalog.apartment.edit')
    ->breadcrumbs(fn (Trail $trail, $residential_complex, $building, $apartment) => $trail
        ->parent('catalog.apartment.list', $residential_complex, $building)
        ->push($apartment->getName(), route('catalog.apartment.edit', [$residential_complex, $building, $apartment])));

// Catalog -> Residential complex -> Building -> Apartment -> list
Route::screen('/residential_complexes/{residential_complex}/buildings/{building}/apartments', ApartmentListScreen::class)
    ->name('catalog.apartment.list')
    ->breadcrumbs(fn (Trail $trail, $residential_complex, $building) => $trail
        ->parent('catalog.building.list', $residential_complex)
        ->push('Дом №'.$building->number, route('catalog.apartment.list', [$residential_complex, $building])));

// Catalog -> Residential complex -> Building -> list
Route::screen('/residential_complexes/{residential_complex}/buildings', BuildingListScreen::class)
    ->name('catalog.building.list')
    ->breadcrumbs(fn (Trail $trail, $residential_complex) => $trail
        ->parent('catalog.residential_complex.list')
        ->push($residential_complex->name, route('catalog.building.list', $residential_complex)));

// Catalog -> Residential complex -> Settings
Route::screen('/residential_complexes/{residential_complex}/settings', ResidentialComplexSettingsScreen::class)
    ->name('catalog.residential_complex.settings')
    ->breadcrumbs(fn (Trail $trail, $residential_complex) => $trail
        ->parent('catalog.building.list', $residential_complex)
        ->push('Настройки', route('catalog.residential_complex.settings', $residential_complex)));

// Catalog -> Residential complex -> Config
/*Route::screen('/residential_complexes/{residential_complex}/config', ResidentialComplexConfigScreen::class)
    ->name('catalog.residential_complex.config')
    ->breadcrumbs(fn (Trail $trail, $residential_complex) => $trail
        ->parent('catalog.residential_complex.list')
        ->push('Настройки', route('catalog.residential_complex.config', $residential_complex)));*/

// Catalog -> Residential complex -> List
Route::screen('/residential_complexes', ResidentialComplexListScreen::class)
    ->name('catalog.residential_complex.list')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->push('Список ЖК', route('catalog.residential_complex.list')));

// Catalog -> Label -> List
Route::screen('/labels', LabelListScreen::class)
    ->name('catalog.label.list')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->push('Список лейблов', route('catalog.label.list')));

// Catalog -> Label -> List
Route::screen('/tags', TagListScreen::class)
    ->name('catalog.tag.list')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->push('Список тегов', route('catalog.tag.list')));

// Platform -> Profile
Route::screen('profile', UserProfileScreen::class)
    ->name('platform.profile')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->parent(config('platform.index'))
        ->push(__('Profile'), route('platform.profile')));

// Platform -> System -> Users -> User
Route::screen('users/{user}/edit', UserEditScreen::class)
    ->name('platform.systems.users.edit')
    ->breadcrumbs(fn (Trail $trail, $user) => $trail
        ->parent('platform.systems.users')
        ->push($user->name, route('platform.systems.users.edit', $user)));

// Platform -> System -> Users -> Create
Route::screen('users/create', UserEditScreen::class)
    ->name('platform.systems.users.create')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->parent('platform.systems.users')
        ->push(__('Create'), route('platform.systems.users.create')));

// Platform -> System -> Users
Route::screen('users', UserListScreen::class)
    ->name('platform.systems.users')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->parent(config('platform.index'))
        ->push(__('Users'), route('platform.systems.users')));

// Platform -> System -> Roles -> Role
Route::screen('roles/{role}/edit', RoleEditScreen::class)
    ->name('platform.systems.roles.edit')
    ->breadcrumbs(fn (Trail $trail, $role) => $trail
        ->parent('platform.systems.roles')
        ->push($role->name, route('platform.systems.roles.edit', $role)));

// Platform -> System -> Roles -> Create
Route::screen('roles/create', RoleEditScreen::class)
    ->name('platform.systems.roles.create')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->parent('platform.systems.roles')
        ->push(__('Create'), route('platform.systems.roles.create')));

// Platform -> System -> Roles
Route::screen('roles', RoleListScreen::class)
    ->name('platform.systems.roles')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->parent(config('platform.index'))
        ->push(__('Roles'), route('platform.systems.roles')));
