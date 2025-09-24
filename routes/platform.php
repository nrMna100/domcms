<?php

declare(strict_types=1);

    use App\Orchid\Screens\Apartment\ApartmentEditScreen;
    use App\Orchid\Screens\Apartment\ApartmentListScreen;
    use App\Orchid\Screens\Building\BuildingListScreen;
    use App\Orchid\Screens\Label\LabelListScreen;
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
Route::screen('/pages/main', App\Orchid\Screens\Pages\MainScreen::class)
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->push('Главная', route('site.pages.main')))
        ->name('site.pages.main');

// Site -> Pages -> Main -> Main
Route::screen('/pages/main/main', App\Orchid\Screens\Pages\Main\MainScreen::class)
    ->name('site.pages.main.main')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->parent('site.pages.main')
        ->push('Главный экран', route('site.pages.main.main')));

// Site -> Pages -> Main -> About project
Route::screen('/pages/main/about_project', App\Orchid\Screens\Pages\Main\AboutProjectScreen::class)
    ->name('site.pages.main.about_project')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->parent('site.pages.main')
        ->push('О проекте', route('site.pages.main.about_project')));

// Site -> Pages -> Main -> Apartments
Route::screen('/pages/main/apartments', App\Orchid\Screens\Pages\Main\ApartmentsScreen::class)
    ->name('site.pages.main.apartments')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->parent('site.pages.main')
        ->push('Квартиры', route('site.pages.main.apartments')));

// Site -> Pages -> Main -> Gallery
Route::screen('/pages/main/gallery', App\Orchid\Screens\Pages\Main\GalleryScreen::class)
    ->name('site.pages.main.gallery')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->parent('site.pages.main')
        ->push('Галерея', route('site.pages.main.gallery')));

// Site -> Pages -> Main -> Infrastructure
Route::screen('/pages/main/infrastructure', App\Orchid\Screens\Pages\Main\InfrastructureScreen::class)
    ->name('site.pages.main.infrastructure')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->parent('site.pages.main')
        ->push('Инфраструктура', route('site.pages.main.infrastructure')));

// Site -> Pages -> Main -> Payment types
Route::screen('/pages/main/payment_types', App\Orchid\Screens\Pages\Main\PaymentTypesScreen::class)
    ->name('site.pages.main.payment_types')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->parent('site.pages.main')
        ->push('Способы покупки', route('site.pages.main.payment_types')));

// Site -> Pages -> Main -> Banks
Route::screen('/pages/main/banks', App\Orchid\Screens\Pages\Main\BanksScreen::class)
    ->name('site.pages.main.banks')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->parent('site.pages.main')
        ->push('Банки партнеры', route('site.pages.main.banks')));

// Site -> Pages -> Main -> Non residential
Route::screen('/pages/main/non_residential', App\Orchid\Screens\Pages\Main\NonResidentialScreen::class)
    ->name('site.pages.main.non_residential')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->parent('site.pages.main')
        ->push('Нежилые помещения', route('site.pages.main.non_residential')));

// Site -> Pages -> Main -> Building steps
Route::screen('/pages/main/building_steps', App\Orchid\Screens\Pages\Main\BuildingStepsScreen::class)
    ->name('site.pages.main.building_steps')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->parent('site.pages.main')
        ->push('Ход строительства', route('site.pages.main.building_steps')));

// Site -> Pages -> Main -> About developer
Route::screen('/pages/main/about_developer', App\Orchid\Screens\Pages\Main\AboutDeveloperScreen::class)
    ->name('site.pages.main.about_developer')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->parent('site.pages.main')
        ->push('О застройщике', route('site.pages.main.about_developer')));

// Site -> Pages -> Main -> Contacts
Route::screen('/pages/main/contacts', App\Orchid\Screens\Pages\Main\ContactsScreen::class)
    ->name('site.pages.main.contacts')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->parent('site.pages.main')
        ->push('Контакты', route('site.pages.main.contacts')));

// Site -> Pages -> Main -> Form
Route::screen('/pages/main/form', App\Orchid\Screens\Pages\Main\FormScreen::class)
    ->name('site.pages.main.form')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->parent('site.pages.main')
        ->push('Полноразмерная форма', route('site.pages.main.form')));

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
