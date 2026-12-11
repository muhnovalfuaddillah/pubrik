<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductionAreaController;
use App\Http\Controllers\MachineController;
use App\Http\Controllers\ChecklistController;
use App\Http\Controllers\PreventiveController;
use App\Http\Controllers\CorrectiveController;
use App\Http\Controllers\WorkOrderController;
use App\Http\Controllers\MachineHistoryController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\SparePartController;
use App\Http\Controllers\EngineeringStaffController;
use App\Http\Controllers\ReliabilityController;
use App\Http\Controllers\EngineerKpiController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\PurchaseRequisitionController;

// Switch Bahasa (EN / ID)
Route::get('/lang/{locale}', [LanguageController::class, 'switch'])->name('lang.switch');

// Media / Foto Bukti Route (Aman di Windows XAMPP & php artisan serve tanpa bergantung symlink)
Route::get('/media/{path}', function ($path) {
    $safePath = str_replace(['..', '\\'], ['', '/'], ltrim($path, '/'));
    $fullPath = storage_path('app/public/' . $safePath);
    if (!file_exists($fullPath) || !is_file($fullPath)) {
        abort(404);
    }
    return response()->file($fullPath);
})->where('path', '.*')->name('media.show');

// Autentikasi Pengguna (Login & Logout)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rute Terproteksi Autentikasi Sistem CMMS
Route::middleware('auth')->group(function () {
    // 1. Dashboard Engineering
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // 2. Area Produksi & Divisi Kerja (Saponification, Packing Line, Kalibrasi, Tim Project)
    Route::get('/production-areas', [ProductionAreaController::class, 'index'])->name('areas.index');
    Route::get('/areas', [ProductionAreaController::class, 'index']);
    Route::get('/production-areas/{area}', [ProductionAreaController::class, 'show'])->name('areas.show');

    // 3. Data Mesin / Master Data Mesin & Aset
    Route::get('/machines/qr-print', [MachineController::class, 'qrPrint'])->name('machines.qr-print');
    Route::resource('machines', MachineController::class);

    // 4. Checklist Maintenance (Harian, Bulanan, Tahunan)
    Route::resource('checklists', ChecklistController::class)->except(['edit', 'update']);

    // 5. Preventive Maintenance
    Route::get('/preventive', [PreventiveController::class, 'index'])->name('preventive.index');
    Route::get('/preventive/create', [PreventiveController::class, 'create'])->name('preventive.create');
    Route::post('/preventive', [PreventiveController::class, 'store'])->name('preventive.store');
    Route::post('/preventive/{id}/complete', [PreventiveController::class, 'complete'])->name('preventive.complete');

    // 6. Corrective Maintenance (Kerusakan Mesin & Perbaikan)
    Route::get('/corrective', [CorrectiveController::class, 'index'])->name('corrective.index');
    Route::get('/corrective/create', [CorrectiveController::class, 'create'])->name('corrective.create');
    Route::post('/corrective', [CorrectiveController::class, 'store'])->name('corrective.store');
    Route::get('/corrective/{id}', [CorrectiveController::class, 'show'])->name('corrective.show');
    Route::put('/corrective/{id}/progress', [CorrectiveController::class, 'updateProgress'])->name('corrective.progress');
    Route::delete('/corrective/{id}', [CorrectiveController::class, 'destroy'])->name('corrective.destroy');
    // Legacy repairs aliases
    Route::get('/repairs', fn() => redirect()->route('corrective.index'))->name('repairs.index');
    Route::get('/repairs/create', [CorrectiveController::class, 'create'])->name('repairs.create');
    Route::post('/repairs', [CorrectiveController::class, 'store'])->name('repairs.store');
    Route::get('/repairs/{id}', fn($id) => redirect()->route('corrective.show', $id))->name('repairs.show');
    Route::put('/repairs/{id}/progress', [CorrectiveController::class, 'updateProgress'])->name('repairs.progress');
    Route::delete('/repairs/{id}', [CorrectiveController::class, 'destroy'])->name('repairs.destroy');

    // 7. Work Order PM & Project
    Route::get('/work-orders', [WorkOrderController::class, 'index'])->name('work-orders.index');
    Route::get('/work-orders/create', [WorkOrderController::class, 'create'])->name('work-orders.create');
    Route::post('/work-orders', [WorkOrderController::class, 'store'])->name('work-orders.store');
    Route::get('/work-orders/{id}', [WorkOrderController::class, 'show'])->name('work-orders.show');
    Route::put('/work-orders/{id}/progress', [WorkOrderController::class, 'updateProgress'])->name('work-orders.progress');

    // 7.5 Purchase Requisition (PR) - Alur Foto 5 Tahap (PR -> Diajukan -> Hold -> PO -> Close Order / Barang Datang)
    Route::get('/pr', [PurchaseRequisitionController::class, 'index'])->name('pr.index');
    Route::get('/pr/create', [PurchaseRequisitionController::class, 'create'])->name('pr.create');
    Route::post('/pr', [PurchaseRequisitionController::class, 'store'])->name('pr.store');
    Route::get('/pr/{id}', [PurchaseRequisitionController::class, 'show'])->name('pr.show');
    Route::get('/pr/{id}/edit', [PurchaseRequisitionController::class, 'edit'])->name('pr.edit');
    Route::put('/pr/{id}', [PurchaseRequisitionController::class, 'update'])->name('pr.update');
    Route::post('/pr/{id}/submit', [PurchaseRequisitionController::class, 'updateToSubmitted'])->name('pr.update-submitted');
    Route::post('/pr/{id}/hold', [PurchaseRequisitionController::class, 'updateToHold'])->name('pr.update-hold');
    Route::post('/pr/{id}/po', [PurchaseRequisitionController::class, 'updateToPo'])->name('pr.update-po');
    Route::post('/pr/{id}/close', [PurchaseRequisitionController::class, 'updateToClosed'])->name('pr.update-close');
    Route::delete('/pr/{id}', [PurchaseRequisitionController::class, 'destroy'])->name('pr.destroy');

    // 8. History Per Mesin
    Route::get('/machine-history', [MachineHistoryController::class, 'index'])->name('history.index');
    Route::get('/history', [MachineHistoryController::class, 'index']);
    Route::get('/machine-history/{id}', [MachineHistoryController::class, 'show'])->name('history.show');

    // 9. QR Code Scanner
    Route::get('/scan', [ScanController::class, 'index'])->name('scan.index');
    Route::match(['get', 'post'], '/scan/resolve', [ScanController::class, 'resolveManual'])->name('scan.resolve-manual');
    Route::get('/scan/{token}', [ScanController::class, 'resolve'])->name('scan.resolve');

    // 10. Spare Part & Komponen
    Route::get('/spare-parts', [SparePartController::class, 'index'])->name('spare-parts.index');
    Route::get('/spare-parts/create', [SparePartController::class, 'create'])->name('spare-parts.create');
    Route::post('/spare-parts', [SparePartController::class, 'store'])->name('spare-parts.store');
    Route::get('/spare-parts/create-catalog', [SparePartController::class, 'createCatalog'])->name('spare-parts.create-catalog');
    Route::post('/spare-parts/catalog', [SparePartController::class, 'storeCatalog'])->name('spare-parts.store-catalog');
    Route::get('/spare-parts/catalog/{id}/edit', [SparePartController::class, 'editCatalog'])->name('spare-parts.edit-catalog');
    Route::put('/spare-parts/catalog/{id}', [SparePartController::class, 'updateCatalog'])->name('spare-parts.update-catalog');
    Route::delete('/spare-parts/catalog/{id}', [SparePartController::class, 'destroyCatalog'])->name('spare-parts.destroy-catalog');
    Route::post('/spare-parts/catalog/{id}/stock', [SparePartController::class, 'updateStock'])->name('spare-parts.update-stock');
    Route::get('/spare-parts/{id}/edit', [SparePartController::class, 'edit'])->name('spare-parts.edit');
    Route::put('/spare-parts/{id}', [SparePartController::class, 'update'])->name('spare-parts.update');
    Route::delete('/spare-parts/{id}', [SparePartController::class, 'destroy'])->name('spare-parts.destroy');

    // 11. Data Engineering (Manajemen Akun Teknisi)
    Route::get('/engineers', [EngineeringStaffController::class, 'index'])->name('engineers.index');
    Route::get('/engineers/create', [EngineeringStaffController::class, 'create'])->name('engineers.create');
    Route::post('/engineers', [EngineeringStaffController::class, 'store'])->name('engineers.store');
    Route::get('/engineers/{id}/edit', [EngineeringStaffController::class, 'edit'])->name('engineers.edit');
    Route::put('/engineers/{id}', [EngineeringStaffController::class, 'update'])->name('engineers.update');
    Route::delete('/engineers/{id}', [EngineeringStaffController::class, 'destroy'])->name('engineers.destroy');

    // 12. MTBF, MTTR & Downtime
    Route::get('/reliability', [ReliabilityController::class, 'index'])->name('reliability.index');

    // 13. Kinerja Engineering (KPI)
    Route::get('/kpi', [EngineerKpiController::class, 'index'])->name('engineers.kpi');

    // 14. Laporan (Export Excel & PDF)
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');

    // 15. Pengaturan
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
});
