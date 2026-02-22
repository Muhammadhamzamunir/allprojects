<?php

use App\Http\Controllers\b2b\CustomerPortal;
use App\Http\Controllers\b2b\EndUserController;
use Illuminate\Support\Facades\Route;

/* B2B Customer Portal Routes */
Route::prefix('customers-portal')->middleware('auth:customer')->name('b2b.')->group(function (){
    Route::get('/tracker', [CustomerPortal::class, 'tracker'])->name('tracker');
    Route::post('/search/tickets', [CustomerPortal::class, 'searchTickets'])->name('tickets.search');
    Route::get('/invoices', [CustomerPortal::class, 'invoices'])->name('invoices');
    Route::get('/invoices/{invoice}', [CustomerPortal::class, 'previewPdf']);
    Route::get('/request', [CustomerPortal::class, 'workRequest'])->name('request.index');
    Route::post('/request', [CustomerPortal::class, 'store'])->name('request.store');
    Route::resource('user', EndUserController::class)->only('store');
});
