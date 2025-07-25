<?php

declare(strict_types=1);

use App\Http\Middleware\ResidentialComplexOwner;
use App\Orchid\Screens\Apartment\ApartmentEditScreen;
use App\Orchid\Screens\Apartment\ApartmentListScreen;
use App\Orchid\Screens\Building\BuildingListScreen;
use App\Orchid\Screens\Label\LabelListScreen;
use App\Orchid\Screens\Pages\MainScreen;
    use App\Orchid\Screens\Pages\SettingsScreen;
    use App\Orchid\Screens\ResidentialComplex\ResidentialComplexConfigScreen;
use App\Orchid\Screens\ResidentialComplex\ResidentialComplexListScreen;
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

// Pages -> Main
Route::screen('/pages/main', MainScreen::class)
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->push('Главная', route('platform.pages.main')))
    ->name('platform.pages.main');

// Pages -> Settings
Route::screen('/pages/settings', SettingsScreen::class)
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->push('Настройки', route('platform.pages.settings')))
    ->name('platform.pages.settings');

// Apartment edit
Route::screen('/residential_complexes/{residential_complex}/buildings/{building}/apartments/{apartment}/edit', ApartmentEditScreen::class)
    ->name('platform.apartment.edit')
    ->breadcrumbs(fn (Trail $trail, $residential_complex, $building, $apartment) => $trail
        ->parent('platform.apartment.list', $residential_complex, $building)
        ->push($apartment->getName(), route('platform.apartment.edit', [$residential_complex, $building, $apartment])))
    ->middleware(ResidentialComplexOwner::class);

// Apartment list
Route::screen('/residential_complexes/{residential_complex}/buildings/{building}/apartments', ApartmentListScreen::class)
    ->name('platform.apartment.list')
    ->breadcrumbs(fn (Trail $trail, $residential_complex, $building) => $trail
        ->parent('platform.building.list', $residential_complex)
        ->push('Дом №'.$building->number, route('platform.apartment.list', [$residential_complex, $building])))
    ->middleware(ResidentialComplexOwner::class);

// Building list
Route::screen('/residential_complexes/{residential_complex}/buildings', BuildingListScreen::class)
    ->name('platform.building.list')
    ->breadcrumbs(fn (Trail $trail, $residential_complex) => $trail
        ->parent('platform.residential_complex.list')
        ->push($residential_complex->name, route('platform.building.list', $residential_complex)))
    ->middleware(ResidentialComplexOwner::class);

// Residential complex -> Config
Route::screen('/residential_complexes/{residential_complex}/config', ResidentialComplexConfigScreen::class)
    ->name('platform.residential_complex.config')
    ->breadcrumbs(fn (Trail $trail, $residential_complex) => $trail
        ->parent('platform.residential_complex.list')
        ->push('Настройки', route('platform.residential_complex.config', $residential_complex)));

// Residential complex list
Route::screen('/residential_complexes', ResidentialComplexListScreen::class)
    ->name('platform.residential_complex.list')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->push('Список ЖК', route('platform.residential_complex.list')));

// Label list
Route::screen('/labels', LabelListScreen::class)
    ->name('platform.label.list')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->push('Список лейблов', route('platform.label.list')));

// Label list
Route::screen('/tags', TagListScreen::class)
    ->name('platform.tag.list')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->push('Список тегов', route('platform.tag.list')));


// Platform > Profile
Route::screen('profile', UserProfileScreen::class)
    ->name('platform.profile')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->parent(config('platform.index'))
        ->push(__('Profile'), route('platform.profile')));

// Platform > System > Users > User
Route::screen('users/{user}/edit', UserEditScreen::class)
    ->name('platform.systems.users.edit')
    ->breadcrumbs(fn (Trail $trail, $user) => $trail
        ->parent('platform.systems.users')
        ->push($user->name, route('platform.systems.users.edit', $user)));

// Platform > System > Users > Create
Route::screen('users/create', UserEditScreen::class)
    ->name('platform.systems.users.create')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->parent('platform.systems.users')
        ->push(__('Create'), route('platform.systems.users.create')));

// Platform > System > Users
Route::screen('users', UserListScreen::class)
    ->name('platform.systems.users')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->parent(config('platform.index'))
        ->push(__('Users'), route('platform.systems.users')));

// Platform > System > Roles > Role
Route::screen('roles/{role}/edit', RoleEditScreen::class)
    ->name('platform.systems.roles.edit')
    ->breadcrumbs(fn (Trail $trail, $role) => $trail
        ->parent('platform.systems.roles')
        ->push($role->name, route('platform.systems.roles.edit', $role)));

// Platform > System > Roles > Create
Route::screen('roles/create', RoleEditScreen::class)
    ->name('platform.systems.roles.create')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->parent('platform.systems.roles')
        ->push(__('Create'), route('platform.systems.roles.create')));

// Platform > System > Roles
Route::screen('roles', RoleListScreen::class)
    ->name('platform.systems.roles')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->parent(config('platform.index'))
        ->push(__('Roles'), route('platform.systems.roles')));

