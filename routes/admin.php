<?php

use App\Http\Controllers\AdditionalServicesController;
use App\Http\Controllers\CoworkingController;
use App\Http\Controllers\CoworkingPropertyController;
use App\Http\Controllers\CoworkingPropertyValueController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\RoleUserController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\StoriesController;
use App\Http\Controllers\TariffController;
use App\Http\Controllers\WorkspaceController;
use App\Http\Controllers\WorkspacePropertyController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'show'])->name('dashboard');
Route::resource('partners', PartnerController::class);
Route::prefix('/partners/{partner}')->group(function () {
    Route::resource('coworkings', CoworkingController::class);
    Route::resource('tariffs', TariffController::class);
    Route::resource('services', AdditionalServicesController::class);
    Route::post('coworkings/{coworking}/addFile', [CoworkingController::class, 'addFile'])->name('coworkings.addFile');
    Route::prefix('coworkings/{coworking}')->group(function () {
        Route::resource('workspaces', WorkspaceController::class);
        Route::get('workspaces/{workspace}/getProperties', [WorkspaceController::class, 'getProperties'])->name('getProperties');
        Route::post('workspaces/{workspace}/addFile', [WorkspaceController::class, 'addFile'])->name('addFile');
        Route::post('workspaces/{workspace}/deleteFile/{file}', [WorkspaceController::class, 'deleteFile'])->name('workspaces.deleteFile');
        Route::post('workspaces/{workspace}/toggleFileType/{file}', [WorkspaceController::class, 'toggleFileType'])->name('workspaces.toggleFileType');
        Route::post('workspaces/{workspace}/destroy', [WorkspaceController::class, 'destroyWorkspace'])->name('workspaces.destroy');
        Route::get('workspaces/{workspace}/getFiles', [WorkspaceController::class, 'getFiles'])->name('workspaces.getFiles');
    });
}); 
Route::get('is_admin', [PartnerController::class, 'is_admin'])->name('is_admin');
Route::get('settings', [SettingsController::class, 'show'])->name('settings');
Route::resource('coworkingProperties', CoworkingPropertyController::class);
Route::resource('workspaceProperties', WorkspacePropertyController::class);
Route::resource('resource', ResourceController::class);
Route::post('resource/addFile', [ResourceController::class, 'addFile'])->name('resource.addFile');
Route::get('filter/{category}', [ResourceController::class, 'filter'])->name('resource.filter');
Route::resource('story', StoriesController::class);
Route::post('story/{story}/addFile', [StoriesController::class, 'addFile'])->name('story.addFile');

/** Методы управления ролями пользователя */
Route::controller(RoleUserController::class)->group(function () {
    Route::get('getUsersWithRoles', 'getUsersWithRoles')->name('getUsersWithRoles');
    Route::get('getUserByEmail', 'getUserByEmail')->name('getUserByEmail');
    Route::post('addRoleToUser', 'addRoleToUser')->name('addRoleToUser');
    Route::post('detachRoleForUser', 'detachRoleForUser')->name('detachRoleForUser');
});


// Основные CRUD роуты
Route::get('/coworking-property-values', [CoworkingPropertyValueController::class, 'index'])
    ->name('coworking-property-values.index');

Route::get('/coworking-property-values/{id}', [CoworkingPropertyValueController::class, 'show'])
    ->name('coworking-property-values.show')
    ->where('id', '[0-9]+');

Route::post('/coworking-property-values', [CoworkingPropertyValueController::class, 'store'])
    ->name('coworking-property-values.store');

Route::put('/coworking-property-values/{id}', [CoworkingPropertyValueController::class, 'update'])
    ->name('coworking-property-values.update');
    // ->where('id', '[0-9]+');

Route::patch('/coworking-property-values/{id}', [CoworkingPropertyValueController::class, 'update'])
    ->name('coworking-property-values.update-patch');
    // ->where('id', '[0-9]+');

Route::delete('/coworking-property-values/{id}', [CoworkingPropertyValueController::class, 'destroy'])
    ->name('coworking-property-values.destroy')
    ->where('id', '[0-9]+');

// Специальные роуты
Route::get('/coworkings/{coworkingId}/property-values', [CoworkingPropertyValueController::class, 'getByCoworking'])
    ->name('coworking-property-values.by-coworking')
    ->where('coworkingId', '[0-9]+');

Route::post('/coworking-property-values/bulk-update', [CoworkingPropertyValueController::class, 'bulkUpdate'])
    ->name('coworking-property-values.bulk-update');

// Альтернативно, можно использовать resource роут с дополнительными
// Route::apiResource('coworking-property-values', CoworkingPropertyValueController::class)
//     ->except(['index', 'show', 'store', 'update', 'destroy']); // Исключаем если уже определили выше