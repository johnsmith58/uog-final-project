<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\BuildingController;
use App\Http\Controllers\Admin\ChargeTypeController;
use App\Http\Controllers\Admin\CommonController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FinancialReportController;
use App\Http\Controllers\Admin\GeneratedChargeController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\LeaseController;
use App\Http\Controllers\Admin\LeaseReportController;
use App\Http\Controllers\Admin\MaintenanceReportController;
use App\Http\Controllers\Admin\MaintenanceRequestController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\OccupancyReportController;
use App\Http\Controllers\Admin\OwnerPortfolioReportController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\PaymentReviewController;
use App\Http\Controllers\Admin\PropertyController;
use App\Http\Controllers\Admin\PropertyOwnerController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\TenantController;
use App\Http\Controllers\Admin\TenantReportController;
use App\Http\Controllers\Admin\UnitController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\UserProfileController;
use App\Http\Controllers\OwnerDashboardController;
use App\Http\Controllers\TenantDashboardController;
use Illuminate\Support\Facades\Route;
use UniSharp\LaravelFilemanager\Lfm;

require __DIR__.'/auth.php';

Route::get('common/locale', [CommonController::class, 'updateLocale'])->name('common.update-locale');
Route::get('owner/dashboard', [OwnerDashboardController::class, 'index'])->middleware(['auth', 'locale', 'portal.role:property_owner'])->name('owner.dashboard');
Route::get('owner/units', [OwnerDashboardController::class, 'units'])->middleware(['auth', 'locale', 'portal.role:property_owner'])->name('owner.units');
Route::get('owner/tenants', [OwnerDashboardController::class, 'tenants'])->middleware(['auth', 'locale', 'portal.role:property_owner'])->name('owner.tenants');
Route::get('owner/leases', [OwnerDashboardController::class, 'leases'])->middleware(['auth', 'locale', 'portal.role:property_owner'])->name('owner.leases');
Route::get('owner/charges', [OwnerDashboardController::class, 'charges'])->middleware(['auth', 'locale', 'portal.role:property_owner'])->name('owner.charges');
Route::get('owner/maintenance', [OwnerDashboardController::class, 'maintenance'])->middleware(['auth', 'locale', 'portal.role:property_owner'])->name('owner.maintenance');
Route::post('owner/maintenance', [OwnerDashboardController::class, 'storeMaintenance'])->middleware(['auth', 'locale', 'portal.role:property_owner'])->name('owner.maintenance.store');
Route::get('owner/payment-history', [OwnerDashboardController::class, 'paymentHistory'])->middleware(['auth', 'locale', 'portal.role:property_owner'])->name('owner.payment-history');
Route::get('owner/notifications', [OwnerDashboardController::class, 'notifications'])->middleware(['auth', 'locale', 'portal.role:property_owner'])->name('owner.notifications');
Route::post('owner/notifications/read', [OwnerDashboardController::class, 'markNotificationsRead'])->middleware(['auth', 'locale', 'portal.role:property_owner'])->name('owner.notifications.read');
Route::get('tenant/dashboard', [TenantDashboardController::class, 'index'])->middleware(['auth', 'locale', 'portal.role:tenant'])->name('tenant.dashboard');
Route::get('tenant/lease', [TenantDashboardController::class, 'lease'])->middleware(['auth', 'locale', 'portal.role:tenant'])->name('tenant.lease');
Route::get('tenant/invoices', [TenantDashboardController::class, 'invoices'])->middleware(['auth', 'locale', 'portal.role:tenant'])->name('tenant.invoices');
Route::get('tenant/maintenance', [TenantDashboardController::class, 'maintenance'])->middleware(['auth', 'locale', 'portal.role:tenant'])->name('tenant.maintenance');
Route::post('tenant/maintenance', [TenantDashboardController::class, 'storeMaintenance'])->middleware(['auth', 'locale', 'portal.role:tenant'])->name('tenant.maintenance.store');
Route::get('tenant/payment-history', [TenantDashboardController::class, 'paymentHistory'])->middleware(['auth', 'locale', 'portal.role:tenant'])->name('tenant.payment-history');
Route::get('tenant/contact-support', [TenantDashboardController::class, 'contactSupport'])->middleware(['auth', 'locale', 'portal.role:tenant'])->name('tenant.contact-support');
Route::get('tenant/notifications', [TenantDashboardController::class, 'notifications'])->middleware(['auth', 'locale', 'portal.role:tenant'])->name('tenant.notifications');
Route::post('tenant/notifications/read', [TenantDashboardController::class, 'markNotificationsRead'])->middleware(['auth', 'locale', 'portal.role:tenant'])->name('tenant.notifications.read');

Route::group([
    'middleware' => ['auth', 'locale', 'portal.role:system_admin'],
    'as' => 'admin.',
], function () {

    // dashboard
    Route::get('/', [DashboardController::class, 'dashboardView']);
    Route::get('admin', [DashboardController::class, 'dashboardView'])->name('dashboard');

    Route::get('/barchar-data-by-filter/{filter}/{type}', [DashboardController::class, 'getBarChartDataByFilter'])->name('barchar-data-by-filter');

    // users
    // Route::resource('users', UserController::class);

    // common
    Route::post('common/switch/{modelName}/{modelId}/{colName}', [CommonController::class, 'switchActive'])->name('common.switch-active');
    Route::get('common/get-ids/{modelName}', [CommonController::class, 'getIds'])->name('common.get-ids');
    Route::post('common/bulk-actions', [CommonController::class, 'bulkActions'])->name('common.bulk-actions');
    Route::post('common/import-excel/{modelName}', [CommonController::class, 'importExcel'])->name('common.import-excel');
    Route::get('common/export-excel/{modelName}', [CommonController::class, 'exportExcel'])->name('common.export-excel');
    Route::get('common/download-import-sample-excel/{modelName}', [CommonController::class, 'downloadImportSampleExcel'])->name('common.download-import-sample-excel');

    Route::resource('admins', AdminController::class);
    Route::resource('roles', RoleController::class);
    Route::patch('roles/{role}/permissions/{permission}', [RoleController::class, 'togglePermission'])->middleware('can:update_role')->name('roles.permissions.toggle');

    Route::resource('properties', PropertyController::class);
    Route::resource('buildings', BuildingController::class);
    Route::resource('units', UnitController::class);
    Route::get('room-owners', [UnitController::class, 'roomOwners'])->name('room-owners.index');
    Route::post('units/owners', [UnitController::class, 'storeOwner'])->name('units.owners.store');
    Route::resource('leases', LeaseController::class);
    Route::get('maintenance-requests', [MaintenanceRequestController::class, 'index'])->name('maintenance-requests.index');
    Route::patch('maintenance-requests/{maintenanceRequest}', [MaintenanceRequestController::class, 'update'])->name('maintenance-requests.update');
    Route::get('invoices', [InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::patch('payments', [PaymentController::class, 'update'])->name('payments.update');
    Route::get('charge-types', [ChargeTypeController::class, 'index'])->name('charge-types.index');
    Route::post('charge-types', [ChargeTypeController::class, 'store'])->name('charge-types.store');
    Route::get('generated-charges', [GeneratedChargeController::class, 'index'])->name('generated-charges.index');
    Route::post('generated-charges', [GeneratedChargeController::class, 'store'])->name('generated-charges.store');
    Route::get('payment-review', [PaymentReviewController::class, 'index'])->name('payment-review.index');
    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('notifications/create', [NotificationController::class, 'create'])->name('notifications.create');
    Route::post('notifications', [NotificationController::class, 'store'])->name('notifications.store');
    Route::get('reports/financial', [FinancialReportController::class, 'index'])->name('reports.financial.index');
    Route::get('reports/occupancy', [OccupancyReportController::class, 'index'])->name('reports.occupancy.index');
    Route::get('reports/lease', [LeaseReportController::class, 'index'])->name('reports.lease.index');
    Route::get('reports/maintenance', [MaintenanceReportController::class, 'index'])->name('reports.maintenance.index');
    Route::get('reports/tenants', [TenantReportController::class, 'index'])->name('reports.tenants.index');
    Route::get('reports/owner-portfolio', [OwnerPortfolioReportController::class, 'index'])->name('reports.owner-portfolio.index');

    Route::resource('property-owners', PropertyOwnerController::class);
    Route::post('property-owners/{propertyOwner}/maintenance-requests', [PropertyOwnerController::class, 'storeMaintenanceRequest'])->name('property-owners.maintenance-requests.store');
    Route::post('property-owners/{propertyOwner}/payments-update', [PropertyOwnerController::class, 'updatePayment'])->name('property-owners.payments-update');
    Route::post('property-owners/{propertyOwner}/submit-payment', [PropertyOwnerController::class, 'submitPayment'])->name('property-owners.submit-payment');

    Route::resource('tenants', TenantController::class);

    // setting
    Route::group(['as' => 'settings.', 'prefix' => 'settings'], function () {
        Route::get('audit-log', [AuditLogController::class, 'logIndex'])->name('audit-logs.index');
    });

    Route::get('auth/user/{authId}', [UserProfileController::class, 'loginUser'])->name('auth.user');
    Route::get('auth/user/edit/{authId}', [UserProfileController::class, 'editLoginUser'])->name('auth.user.edit');
    Route::patch('auth/user/update/{authId}', [UserProfileController::class, 'updateLoginUser'])->name('auth.user.update');

    // Route::post('get-user-attachment-datas', [UserController::class, 'getUserAttachmentData'])->name('get-user-attachment-data');

    // Route::post('get-user-invoice-datas', [UserController::class, 'getUserInvoiceData'])->name('get-user-invoice-data');

    Route::group(['prefix' => 'laravel-filemanager'], function () {
        Lfm::routes();
    });
});

Route::view('/{any}', 'errors.404')->where('any', '.*');
