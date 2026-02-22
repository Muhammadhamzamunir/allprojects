<?php

use App\Http\Controllers\Api\BusinessBranchController;
use App\Http\Controllers\Api\OrderTypeController;
use App\Http\Controllers\InvoicePreviewController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\WebhookController;
use App\Http\Controllers\DemoController;
use App\Http\Controllers\Api\RegistryController;
use App\Http\Controllers\Api\IssueController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Admin\WorkOrderController;
use App\Http\Controllers\QuotePreviewController;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\BusinessSettingsController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::view('pdf/workorder', 'pdf.invoice');
Route::middleware(['tenant', 'throttle:20,1'])->group(function () {
    Route::get('/directories', [RegistryController::class, 'get']);
    Route::get('/issues', [IssueController::class, 'get']);
    Route::get('/services', [ServiceController::class, 'get']);
    Route::get('/business-settings', [BusinessSettingsController::class, 'get']);
    Route::post('/bookings', BookingController::class);
    Route::get('/{key}/widget-tracker/{barcode}', [WorkOrderController::class, 'widgetTracker']);
    Route::get('/branches', [BusinessBranchController::class, 'only']);
    Route::get('/order-types', [OrderTypeController::class, 'only']);
    Route::get('/{key}/tracker/{id}', [WorkOrderController::class, 'tracker']);
    Route::get('/{key}/quote/{quote}', [QuotePreviewController::class, 'preview'])->name('quote.preview');
    Route::get('/{key}/invoice/{invoice}', [InvoicePreviewController::class, 'preview'])->name('invoice.preview');
    Route::post('/{key}/approve-or-reject/quote/{quote}', [QuotePreviewController::class, 'approveOrRejectQuotes'])->name('quotes.approve-or-reject');
});


if (in_array(request()->getHost(), config('tenancy.central_domains'))) {

    Route::view('/{login?}', 'app.login')->name('login')->where('login', 'login');
    Route::get('/register/{token}', function ($token) {
        $invitation = \App\Models\Admin\Lead::where('invitation_token', $token)->first();
        if (!$invitation) {
            return view('app.token_expire');
        }
        return view('app.register', compact('invitation'));
    })->name('register');
    Route::post('/check-domain', [AuthController::class, 'checkDomain'])->name('check-domain');
    Route::post('/store-register', [RegisterController::class, 'register'])->name('register.store')->middleware('throttle:6,1');
    Route::view('/request-demo', 'app.demo')->name('request-demo');
    Route::post('/store-request-demo', DemoController::class)->name('demo.store')->middleware('throttle:6,1');

    Route::post('/stripe/webhook', [WebhookController::class, 'handleWebhook']);
//    Route::get('/preview-invitation', function () {
//        return new \App\Mail\SendRegistrationInvite( \App\Models\Admin\Lead::first());
//    });
}else {

    Route::get('/{any}', function () {
        return view('layouts.frontend');
    })->where('any', '.*')->name('app');
}


/* Not Found 404 */
Route::view('not-found', 'app.404')->name('not-found');
//Route::fallback(function () {
//    return 'This is a fallback route. The requested page was not found.';
//});

