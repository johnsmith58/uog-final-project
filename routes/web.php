<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\PropertyController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\CommonController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\BuildingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PropertyOwnerController;
use App\Http\Controllers\Admin\TenantController;
use App\Http\Controllers\Admin\UnitController;
use App\Http\Controllers\Admin\UserProfileController;

require __DIR__ . '/auth.php';

Route::get('common/locale', [CommonController::class, 'updateLocale'])->name('common.update-locale');

Route::group([
    'middleware' => ['auth', 'locale'],
    'as' => 'admin.'
], function () {

    //dashboard
    Route::get('/', [DashboardController::class, 'dashboardView'])->name('dashboard');
    Route::get('admin', [DashboardController::class, 'dashboardView'])->name('dashboard');

    Route::get('/barchar-data-by-filter/{filter}/{type}', [DashboardController::class, 'getBarChartDataByFilter'])->name('barchar-data-by-filter');

    //users
    // Route::resource('users', UserController::class);

    //common
    Route::post('common/switch/{modelName}/{modelId}/{colName}', [CommonController::class, 'switchActive'])->name('common.switch-active');
    Route::get('common/get-ids/{modelName}', [CommonController::class, 'getIds'])->name('common.get-ids');
    Route::post('common/bulk-actions', [CommonController::class, 'bulkActions'])->name('common.bulk-actions');
    Route::post('common/import-excel/{modelName}', [CommonController::class, 'importExcel'])->name('common.import-excel');
    Route::get('common/export-excel/{modelName}', [CommonController::class, 'exportExcel'])->name('common.export-excel');
    Route::get('common/download-import-sample-excel/{modelName}', [CommonController::class, 'downloadImportSampleExcel'])->name('common.download-import-sample-excel');

    Route::resource('admins', AdminController::class);
    Route::resource('roles', RoleController::class);

    Route::resource('properties', PropertyController::class);
    Route::resource('buildings', BuildingController::class);
    Route::resource('units', UnitController::class);
    
    Route::resource('property-owners', PropertyOwnerController::class);
    Route::post('property-owners/{propertyOwner}/maintenance-requests', [PropertyOwnerController::class, 'storeMaintenanceRequest'])->name('property-owners.maintenance-requests.store');
    Route::post('property-owners/{propertyOwner}/payments-update', [PropertyOwnerController::class, 'updatePayment'])->name('property-owners.payments-update');

    Route::resource('tenants', TenantController::class);

    //setting
    Route::group(['as' => 'settings.', 'prefix' => 'settings'], function () {
        Route::get('audit-log', [AuditLogController::class, 'logIndex'])->name('audit-logs.index');
    });

    Route::get('auth/user/{authId}', [UserProfileController::class, 'loginUser'])->name('auth.user');
    Route::get('auth/user/edit/{authId}', [UserProfileController::class, 'editLoginUser'])->name('auth.user.edit');
    Route::patch('auth/user/update/{authId}', [UserProfileController::class, 'updateLoginUser'])->name('auth.user.update');

    // Route::post('get-user-attachment-datas', [UserController::class, 'getUserAttachmentData'])->name('get-user-attachment-data');

    // Route::post('get-user-invoice-datas', [UserController::class, 'getUserInvoiceData'])->name('get-user-invoice-data');

    Route::group(['prefix' => 'laravel-filemanager'], function () {
        \UniSharp\LaravelFilemanager\Lfm::routes();
    });
});


Route::view('/{any}', 'errors.404')->where('any', '.*');
