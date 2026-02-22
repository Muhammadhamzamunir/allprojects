<?php
use App\Http\Controllers\BusinessPortal\AdminController;
use App\Http\Controllers\BusinessPortal\StatisticsController as BusinessPortalStatisticsController;
use Illuminate\Support\Facades\Route;

/* Admin Portal Routes */
Route::prefix('business-portal')->middleware('auth:admin')->name('business-portal.')->group(function (){
    Route::resource('statistics', BusinessPortalStatisticsController::class);
    Route::resource('admins', AdminController::class);
});
