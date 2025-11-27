<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/', [\App\Http\Controllers\AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login'])->name('loginIn');
Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->name('logout');
//
//Route::middleware('can:user-management')->group(function () {
////    Route::resource('permissions', \App\Http\Controllers\PermissionController::class);
//});

Route::middleware(['auth'])->group(function () {

    Route::get('/import', [\App\Http\Controllers\ImportController::class, 'index'])->name('import.index');
    Route::post('/import', [\App\Http\Controllers\ImportController::class, 'store'])->name('import.store');

    Route::get('/imports/list', [\App\Http\Controllers\ImportController::class, 'importsList'])->name('import.list');
    Route::get('/imports/{import}/logs', [\App\Http\Controllers\ImportController::class, 'logs'])->name('import.logs');


    Route::get('/imported-data/{importType}/{fileKey}', [\App\Http\Controllers\ImportedDataController::class, 'index'])->name('imported-data.index');
    Route::delete('/imported-data/{importType}/{fileKey}/{id}', [\App\Http\Controllers\ImportedDataController::class, 'destroy'])->name('imported-data.destroy');
    Route::get('/imported-data/{importType}/{fileKey}/{id}/audits', [\App\Http\Controllers\ImportedDataController::class, 'showAudits'])->name('imported-data.audits');

    Route::get('/imported-data/orders', [\App\Http\Controllers\ImportedDataController::class, 'orders'])->name('imported-data.orders');
    Route::get('/imported-data/inventory', [\App\Http\Controllers\ImportedDataController::class, 'inventory'])->name('imported-data.inventory');
    Route::get('/imported-data/{type}/{file}', [\App\Http\Controllers\ImportedDataController::class, 'fileData'])->name('imported-data.file');

    Route::get('/imports-log', [\App\Http\Controllers\ImportsLogController::class, 'index'])->name('imports-log.index');
    Route::get('/imports-log/{import}/logs', [\App\Http\Controllers\ImportsLogController::class, 'showLogs'])->name('imports-log.logs');
    Route::get('/imports/{import}/download/{fileKey}', [\App\Http\Controllers\ImportController::class, 'download'])->name('import.download');
    Route::get('users/{user}/permissions', [\App\Http\Controllers\UserController::class, 'editPermissions'])->name('user-management.users.edit-permissions');
    Route::put('users/{user}/permissions', [\App\Http\Controllers\UserController::class, 'updatePermissions'])->name('user-management.users.update-permissions');
    Route::prefix('user-management')->group(function () {
        Route::resource('users', \App\Http\Controllers\UserManagementController::class)->names([
            'index' => 'user-management.users.index',
            'create' => 'user-management.users.create',
            'store' => 'user-management.users.store',
            'show' => 'user-management.users.show',
            'edit' => 'user-management.users.edit',
            'update' => 'user-management.users.update',
            'destroy' => 'user-management.users.destroy',
        ]);

        Route::resource('permissions', \App\Http\Controllers\PermissionController::class)->names([
            'index' => 'user-management.permissions.index',
            'create' => 'user-management.permissions.create',
            'store' => 'user-management.permissions.store',
            'show' => 'user-management.permissions.show',
            'edit' => 'user-management.permissions.edit',
            'update' => 'user-management.permissions.update',
            'destroy' => 'user-management.permissions.destroy',
        ]);
    });

});

