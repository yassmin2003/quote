<?php

use App\Http\Controllers\QuoteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Dashboard route (placeholder)
Route::get('/dashboard', function () {
    return redirect()->route('quotes.index');
})->name('dashboard');

// Quote Routes
Route::middleware(['auth'])->group(function () {
    Route::resource('quotes', QuoteController::class);
    
    // Additional quote routes
    Route::post('quotes/{quote}/duplicate', [QuoteController::class, 'duplicate'])->name('quotes.duplicate');
    Route::post('quotes/{quote}/update-status', [QuoteController::class, 'updateStatus'])->name('quotes.update-status');
    Route::get('quotes/{quote}/export-pdf', [QuoteController::class, 'exportPdf'])->name('quotes.export-pdf');
    
    // Import functionality (placeholder)
    Route::post('quotes/import', function () {
        return redirect()->route('quotes.index')->with('info', 'Import functionality will be implemented soon.');
    })->name('quotes.import');
});

// Authentication routes (if using Laravel Breeze/Jetstream)
require __DIR__.'/auth.php';