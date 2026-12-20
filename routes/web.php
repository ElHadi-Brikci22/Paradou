<?php
/**
 * ============================================================================
 * PARADOU POS - Système de Caisse & Gestion Pressing
 * ----------------------------------------------------------------------------
 * Conçu, développé et maintenu par : Hadi Brikci
 * Copyright (c) 2026 Hadi Brikci. Tous droits réservés.
 * ============================================================================
 */

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ClientApiController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderManagementController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\LicenseController;
use App\Http\Controllers\TicketPrintController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\CatalogController;
use App\Http\Controllers\Admin\RubricsController;
use App\Http\Controllers\Admin\PriceController;
use App\Http\Controllers\Admin\ExpenseController;
use App\Http\Controllers\Admin\StaffLeaveController;
use App\Http\Controllers\Admin\BackupController;

// Offline License Activation Routes (exempt from CheckLicense middleware)
Route::get('/license/activate', [LicenseController::class, 'showActivation'])->name('license.activate');
Route::post('/license/activate', [LicenseController::class, 'activate'])->name('license.store');

// Public Auth Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Public Digital Receipt (Scanned via QR Code on client ticket)
Route::get('/r/{identifier}', [TicketPrintController::class, 'publicReceipt'])->name('orders.public-receipt');
Route::get('/r/{identifier}/pdf', [TicketPrintController::class, 'downloadPublicPdf'])->name('orders.public-receipt-pdf');

// Standalone Tag Printer Interface (Direct Print Tool without login/db dependencies)
Route::view('/tag-printer', 'print.standalone_tag_printer')->name('print.standalone-tag-printer');
Route::view('/cintre', 'print.standalone_tag_printer')->name('print.cintre');

// Protected Workspace Routes
Route::middleware('auth')->group(function () {
    Route::get('/', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::get('/orders', [OrderManagementController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}/print-ticket', [TicketPrintController::class, 'printTicket'])->name('orders.print-ticket');
    Route::get('/orders/{id}/print-tags', [TicketPrintController::class, 'printTags'])->name('orders.print-tags');
    Route::get('/orders/{id}/print-all', [TicketPrintController::class, 'printAll'])->name('orders.print-all');

    // Admin Only Routes
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
        Route::post('/orders/{id}/update', [OrderController::class, 'update'])->name('orders.update');
        Route::delete('/admin/orders/bulk-destroy', [OrderController::class, 'bulkDestroy'])->name('admin.orders.bulk-destroy');
        Route::delete('/admin/orders/{id}', [OrderController::class, 'destroy'])->name('admin.orders.destroy');
        Route::resource('/admin/users', UserController::class)->names('admin.users')->except(['create', 'show', 'edit']);
        Route::resource('/admin/clients', ClientController::class)->names('admin.clients')->except(['create', 'show', 'edit']);
        
        // Expenses (Charges de la journée)
        Route::post('/admin/expenses', [ExpenseController::class, 'store'])->name('admin.expenses.store');
        Route::delete('/admin/expenses/{id}', [ExpenseController::class, 'destroy'])->name('admin.expenses.destroy');

        // Staff Leaves & Absences (Congés & Absences)
        Route::post('/admin/leaves', [StaffLeaveController::class, 'store'])->name('admin.leaves.store');
        Route::delete('/admin/leaves/{id}', [StaffLeaveController::class, 'destroy'])->name('admin.leaves.destroy');
        
        // Price Management (wholesale & retail)
        Route::get('/admin/prices', [PriceController::class, 'index'])->name('admin.prices.index');
        Route::post('/admin/prices/update', [PriceController::class, 'update'])->name('admin.prices.update');
        Route::post('/admin/prices/bulk-update', [PriceController::class, 'bulkUpdate'])->name('admin.prices.bulk-update');
        Route::post('/admin/prices/service-price', [PriceController::class, 'updateServicePrice'])->name('admin.prices.service-price');

        // Catalog & pricing management
        Route::get('/admin/catalog', [CatalogController::class, 'index'])->name('admin.catalog.index');
        Route::post('/admin/catalog/item', [CatalogController::class, 'storeGarmentItem'])->name('admin.catalog.item.store');
        Route::put('/admin/catalog/item/{id}', [CatalogController::class, 'updateGarmentItem'])->name('admin.catalog.item.update');
        Route::delete('/admin/catalog/item/{id}', [CatalogController::class, 'destroyGarmentItem'])->name('admin.catalog.item.destroy');

        // Targets CRUD
        Route::post('/admin/catalog/target', [CatalogController::class, 'storeGarmentTarget'])->name('admin.catalog.target.store');
        Route::put('/admin/catalog/target/{id}', [CatalogController::class, 'updateGarmentTarget'])->name('admin.catalog.target.update');
        Route::delete('/admin/catalog/target/{id}', [CatalogController::class, 'destroyGarmentTarget'])->name('admin.catalog.target.destroy');

        // Subcategories CRUD
        Route::post('/admin/catalog/subcategory', [CatalogController::class, 'storeGarmentSubcategory'])->name('admin.catalog.subcategory.store');
        Route::put('/admin/catalog/subcategory/{id}', [CatalogController::class, 'updateGarmentSubcategory'])->name('admin.catalog.subcategory.update');
        Route::delete('/admin/catalog/subcategory/{id}', [CatalogController::class, 'destroyGarmentSubcategory'])->name('admin.catalog.subcategory.destroy');

        // Services CRUD
        Route::post('/admin/catalog/service', [CatalogController::class, 'storeService'])->name('admin.catalog.service.store');
        Route::put('/admin/catalog/service/{id}', [CatalogController::class, 'updateService'])->name('admin.catalog.service.update');
        Route::delete('/admin/catalog/service/{id}', [CatalogController::class, 'destroyService'])->name('admin.catalog.service.destroy');

        // Quick Reorder (swap orders)
        Route::post('/admin/catalog/reorder', [CatalogController::class, 'reorder'])->name('admin.catalog.reorder');

        // Flat file dictionaries & patterns management
        Route::get('/admin/rubrics', [RubricsController::class, 'index'])->name('admin.rubrics.index');
        Route::post('/admin/rubrics/save', [RubricsController::class, 'saveRubric'])->name('admin.rubrics.save');

        // Database Backups & Settings
        Route::get('/admin/backups', [BackupController::class, 'index'])->name('admin.backups.index');
        Route::post('/admin/backups/directory', [BackupController::class, 'updateDirectory'])->name('admin.backups.directory');
        Route::post('/admin/backups/run', [BackupController::class, 'runBackup'])->name('admin.backups.run');
        Route::get('/admin/backups/download/{filename}', [BackupController::class, 'download'])->name('admin.backups.download');

        // Ticket Print Settings & Conditions
        Route::get('/admin/ticket-settings', [\App\Http\Controllers\Admin\TicketSettingsController::class, 'getSettings'])->name('admin.ticket-settings.get');
        Route::post('/admin/ticket-settings', [\App\Http\Controllers\Admin\TicketSettingsController::class, 'updateSettings'])->name('admin.ticket-settings.update');

        // Audit Report PDF Stream / Download
        Route::get('/admin/audit-report-pdf', function () {
            $pdfPath = public_path('Rapport_Audit_Caisse_Paradou_POS.pdf');
            if (!file_exists($pdfPath)) {
                require_once base_path('scripts/generate_audit_pdf.php');
            }
            return response()->file($pdfPath, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="Rapport_Audit_Caisse_Paradou_POS.pdf"'
            ]);
        })->name('admin.audit-report.pdf');
    });

    Route::prefix('api')->group(function () {
        Route::get('/clients/search', [ClientApiController::class, 'search'])->name('api.clients.search');
        Route::post('/clients', [ClientApiController::class, 'store'])->name('api.clients.store');
        Route::post('/order-items/{id}/ready', [OrderManagementController::class, 'toggleItemReady'])->name('api.order-items.ready');
        Route::post('/order-items/{id}/dimensions', [OrderManagementController::class, 'updateCarpetDimensions'])->name('api.order-items.dimensions');
        Route::post('/orders/{id}/update-items', [OrderManagementController::class, 'updateItemsReady'])->name('api.orders.update-items');
        Route::post('/orders/{id}/deliver', [OrderManagementController::class, 'deliver'])->name('api.orders.deliver');
        Route::post('/orders/{id}/settle-credit', [OrderManagementController::class, 'settleCredit'])->name('api.orders.settle-credit');
    });

    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
});

Route::get('/option-image/{type}/{name}', [CheckoutController::class, 'getOptionImage'])->name('option.image');

