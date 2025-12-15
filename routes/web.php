<?php

use App\Http\Controllers\SimpleImportController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VisitRecordController;

Route::get('/', function () {
    return redirect()->route('visit-records.index');
});

// Visit Records Routes
Route::prefix('visit-records')->name('visit-records.')->group(function () {
    Route::get('/', [VisitRecordController::class, 'index'])->name('index');
    
    // Routes dengan path spesifik harus lebih dulu
    Route::get('/create', [VisitRecordController::class, 'create'])->name('create');
    Route::get('/import', [VisitRecordController::class, 'importForm'])->name('import.form');
    Route::post('/import', [VisitRecordController::class, 'import'])->name('import');
    Route::get('/download-template', [VisitRecordController::class, 'downloadTemplate'])->name('template');
    Route::get('/export', [VisitRecordController::class, 'export'])->name('export');
    
    // Routes dengan parameter dinamis di paling akhir
    Route::post('/', [VisitRecordController::class, 'store'])->name('store');
    Route::get('/{id}', [VisitRecordController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [VisitRecordController::class, 'edit'])->name('edit');
    Route::put('/{id}', [VisitRecordController::class, 'update'])->name('update');
    Route::delete('/{id}', [VisitRecordController::class, 'destroy'])->name('destroy');
    
    Route::get('/simple-import', [SimpleImportController::class, 'importForm']);
    Route::post('/simple-import', [SimpleImportController::class, 'import']);
});

// Test route untuk debugging
Route::get('/test-route', function() {
    return 'Test route berhasil!';
});

Route::get('/test-import', function() {
    if (method_exists(App\Http\Controllers\VisitRecordController::class, 'importForm')) {
        return 'Method importForm() ada di controller';
    }
    return 'Method importForm() TIDAK ada di controller';
});
