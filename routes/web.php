<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', fn () => view('welcome'))->name('home');

// Dashboard protegido
Route::get('/dashboard', fn () => view('dashboard'))
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Todo lo de admins bajo auth
Route::middleware(['auth'])->group(function () {

    // Solo súper admin
    Route::middleware('role:super-admin')->group(function () {
        Route::get('/admin/roles', \App\Livewire\Admin\RolesIndex::class)->name('roles.index');
        Route::get('/admin/permissions', \App\Livewire\Admin\PermissionsIndex::class)->name('permissions.index');
    });
    Route::get('/admin/users', \App\Livewire\Admin\Users\Index::class)
    ->middleware('permission:users.view')
    ->name('users.index');
    // Permisos finos
    Route::middleware(['auth'])->group(function () {
    Route::get('/catalogos', \App\Livewire\Catalogs\Index::class)
        ->middleware('permission:catalogs.view')
        ->name('catalogs.index');

    Route::get('/catalogos/{catalog:slug}', \App\Livewire\Catalogs\Items::class)
        ->middleware('permission:catalogs.view')
        ->name('catalogs.items');
});

    // Settings con Volt
    Route::redirect('settings', 'settings/profile');
    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__.'/auth.php';