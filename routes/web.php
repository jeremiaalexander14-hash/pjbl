
<?php

use App\Http\Controllers\StockAnalysisController;
use Illuminate\Support\Facades\Route;

// Halaman utama dan hasil analisis
Route::get('/', [StockAnalysisController::class, 'index'])
    ->name('stok.index');

// Proses upload dan analisis 4 file Excel
Route::post('/proses', [StockAnalysisController::class, 'analyze'])
    ->name('analisis');

// Preview file Excel sebelum diproses
Route::post('/preview', [StockAnalysisController::class, 'preview'])
    ->name('preview');

// Export hasil analisis ke CSV
Route::get('/export-csv', [StockAnalysisController::class, 'export'])
    ->name('stok.export');
