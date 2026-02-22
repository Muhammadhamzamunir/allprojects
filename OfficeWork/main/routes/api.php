<?php

use App\Http\Controllers\Api\AccessoryController;
use App\Http\Controllers\Api\ActionController;
use App\Http\Controllers\Api\AppController;
use App\Http\Controllers\Api\AssetController;
use App\Http\Controllers\Api\AssetLocationController;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Auth\LockScreenController;
use App\Http\Controllers\Api\BalanceController;
use App\Http\Controllers\Api\BaseSalaryController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\BusinessBranchController;
use App\Http\Controllers\Api\BusinessController;
use App\Http\Controllers\Api\BusinessSettingsController;
use App\Http\Controllers\Api\ChecklistController;
use App\Http\Controllers\Api\CheckoutController;
use App\Http\Controllers\Api\CommissionRuleController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\FaultItemController;
use App\Http\Controllers\Api\CustomFormController;
use App\Http\Controllers\Api\CustomerBusinessController;
use App\Http\Controllers\Api\DiscountController;
use App\Http\Controllers\Api\EmailSettingController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\EmployeeScheduleController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\ExpenseController;
use App\Http\Controllers\Api\FeedbackController;
use App\Http\Controllers\Api\GRNController;
use App\Http\Controllers\Api\InventoryCategoryController;
use App\Http\Controllers\Api\InventoryController;
use App\Http\Controllers\Api\InventoryUnitController;
use App\Http\Controllers\Api\InvoiceController;
use App\Http\Controllers\Api\IssueController;
use App\Http\Controllers\Api\LeadController;
use App\Http\Controllers\Api\MessageNotificationController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\OrderTypeController;
use App\Http\Controllers\Api\PackagesController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\PaymentMethodController;
use App\Http\Controllers\Api\PayrollController;
use App\Http\Controllers\Api\PostingController;
use App\Http\Controllers\Api\PricingGroupController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\PurchaseOrderController;
use App\Http\Controllers\Api\QuoteController;
use App\Http\Controllers\Api\QuoteItemController;
use App\Http\Controllers\Api\CustomerQuoteController;
use App\Http\Controllers\Api\RefundController;
use App\Http\Controllers\Api\RefurbishController;
use App\Http\Controllers\Api\RegistryController;
use App\Http\Controllers\Api\RMAController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\SaleController;
use App\Http\Controllers\Api\SMSController;
use App\Http\Controllers\Api\StatisticsController;
use App\Http\Controllers\Api\StatusController;
use App\Http\Controllers\Api\StatusGroupController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\TaxController;
use App\Http\Controllers\Api\TemplateController;
use App\Http\Controllers\Api\TemplateVariableController;
use App\Http\Controllers\Api\TimelineController;
use App\Http\Controllers\Api\TimesheetController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\TransactionRegisterController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\UserTablePreferenceController;
use App\Http\Controllers\Api\VendorController;
use App\Http\Controllers\Api\WorkOrderController;
use App\Http\Controllers\Api\WorkorderTimerController;
use App\Http\Controllers\Api\ReportControllerController;
use App\Models\Admin\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
Route::namespace('App\Http\Controllers\Api')->group(function () {
    Route::middleware([
        InitializeTenancyByDomain::class,
        PreventAccessFromCentralDomains::class,
    ])->group(function () {

        Route::get('/tenant', function () {
            return response()->json(tenant()->only(['business_name']));
        });

        Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
        Route::post('/refresh-token', [AuthController::class, 'refreshToken'])->middleware('throttle:6,1');
        Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->middleware('throttle:6,1');
        Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:6,1');
        Route::post('/reset-password/validate-token', [AuthController::class, 'validateToken'])->middleware('throttle:6,1');
        Route::post('/verify-recaptcha-v2', [AuthController::class, 'verifyRecaptchaV2']);
        Route::middleware(['auth:sanctum', 'throttle:auth-500-per-min'])->group(function () {

            Broadcast::routes();
            Route::post('/logout', [AuthController::class, 'logout']);
            Route::post('/change-pin', [UserController::class, 'changePin']);
            Route::post('lock-screen/{user}', [LockScreenController::class, 'lockScreen']);
            Route::post('unlock-screen/{user}', [LockScreenController::class, 'unlockScreen']);
            Route::post('timesheet/{user}', [TimesheetController::class, 'timesheet']);
            Route::post('clock-entries', [TimesheetController::class, 'createClockEntry']);
            Route::put('clock-entries/{id}', [TimesheetController::class, 'updateClockEntry']);
            Route::delete('clock-entries/{id}', [TimesheetController::class, 'deleteClockEntry']);
            Route::post('switch-user/{user}', [AuthController::class, 'switchUser']);
            Route::get('/user', function (Request $request) {
                return $request->user();
            });

            Route::get('app', [AppController::class, 'app']);
            Route::get('app-post-flight', [AppController::class, 'postApp']);
            Route::get('statistics', StatisticsController::class);
            Route::apiResource('business', BusinessController::class);
            Route::apiResource('business-settings', BusinessSettingsController::class)->only(['update']);
            Route::apiResource('business-branches', BusinessBranchController::class);
            Route::apiResource('users', UserController::class);
            Route::apiResource('clients', ClientController::class);
            Route::get('client-businesses', [ClientController::class, 'getBusinesses']);
            Route::apiResource('bookings', BookingController::class);
            Route::get('/leads/stats', [LeadController::class, 'getStats']);
            Route::apiResource('leads', LeadController::class);
            Route::apiResource('sale', SaleController::class);
            Route::apiResource('discounts', DiscountController::class);
            Route::apiResource('taxes', TaxController::class);
            Route::apiResource('events', EventController::class);
            Route::apiResource('employees', EmployeeController::class);
            Route::apiResource('checklists', ChecklistController::class);
            Route::apiResource('tasks', TaskController::class);
            Route::post('/tasks/mark-as-complete', [TaskController::class, 'markAsComplete']);;
            Route::apiResource('payment', PaymentController::class);
            Route::apiResource('invoices', InvoiceController::class);
            Route::apiResource('customer-quotes', CustomerQuoteController::class);
            Route::put('convert-customer-quote/{customer_quote}', [CustomerQuoteController::class, 'convert']);
            Route::apiResource('brands', BrandController::class);
            Route::apiResource('vendors', VendorController::class);
            Route::apiResource('roles', RoleController::class);
            Route::apiResource('profile', ProfileController::class);
            Route::apiResource('registories', RegistryController::class);
            Route::apiResource('accessories', AccessoryController::class);
            Route::apiResource('issues', IssueController::class);
            Route::apiResource('feedbacks', FeedbackController::class);
            Route::post('feedbacks/{feedback}/vote', [FeedbackController::class, 'vote']);
            Route::apiResource('employee-schedule', EmployeeScheduleController::class);
            Route::post('copy-schedules', [EmployeeScheduleController::class, 'copySchedules']);

            Route::apiResource('actions', ActionController::class);
            Route::apiResource('table-preferences', UserTablePreferenceController::class);
            Route::post('table-preferences-metadata', [UserTablePreferenceController::class, 'storeMetadata']);
            Route::apiResource('payment-methods', PaymentMethodController::class);

            /**
             * Work Order
             */
            Route::apiResource('workorders', WorkOrderController::class);
            Route::post('timer/workorders/{workorder}',  [WorkOrderController::class, 'timer']);
            Route::get('pdf/workorders/{workorder}', [WorkOrderController::class, 'generatePDF']);
            Route::apiResource('timeline', TimelineController::class);
            Route::get('workorder-schedule', [WorkOrderController::class, 'workorderSchedule']);
            Route::get('workorder-summary/{workorder}', [WorkOrderController::class, 'orderSummary']);
            Route::get('workorder-invoices', [InvoiceController::class, 'orderInvoices']);
            Route::get('workorder-payments', [PaymentController::class, 'orderPayments']);

            /**
             * FaultItems
             */
            Route::apiResource('fault-items', FaultItemController::class);
            Route::post('timers/fault-item/{fault_item}',  [FaultItemController::class, 'manuallyTimerStore'])->name('timers.create.fault-items');
            Route::put('timers/{timer}',  [FaultItemController::class, 'manuallyTimerUpdate'])->name('timers.update');
            Route::put('timers/fault-item/{fault_item}',  [FaultItemController::class, 'timerUpdate'])->name('timers.update.fault-items');
            Route::put('extras/fault-items/{fault_item}', [FaultItemController::class, 'extrasUpdate'])->name('extras.update.fault-items');

            /**
             * QuoteItems
             */
            Route::apiResource('quotes', QuoteController::class);
            Route::apiResource('quote-items', QuoteItemController::class);
            Route::post('sub-items', [QuoteItemController::class, 'storeSubItems']);
            Route::post('miscellaneous-items', [QuoteItemController::class, 'storeMiscellaneousItem']);

            /**
             * Status
             */
            Route::apiResource('status-groups', StatusGroupController::class);
            Route::get('next/status-workorders', [StatusGroupController::class, 'nextStatusWorkorders']);
            Route::apiResource('statuses', StatusController::class);

            /**
             * Inventory & Purchase Order
             */
            Route::apiResource('inventory', InventoryController::class);
            Route::get('filters/inventory', [InventoryController::class, 'inventoryFilters'])->name('inventory.filters');
            Route::get('need-to-orders/inventory', [InventoryController::class, 'needToOrders'])->name('inventory.needToOrders');
            Route::get('special-orders/inventory', [InventoryController::class, 'specialOrders'])->name('inventory.specialOrders');
            Route::post('search/inventory', [InventoryController::class, 'search'])->name('inventory.search');
            Route::post('import/inventory', [InventoryController::class, 'import'])->name('inventory.import');
            Route::get('download-sample/inventory', [InventoryController::class, 'downloadSampleSheet'])->name('inventory.download-sample');
            Route::apiResource('inventory-categories', InventoryCategoryController::class);
            Route::apiResource('inventory-units', InventoryUnitController::class);
            Route::get('serial-numbers', [InventoryController::class, 'getSerialNumber'])->name('inventory.get-serial-number');

            Route::apiResource('purchase-orders', PurchaseOrderController::class);
            Route::post('group-order/purchase-orders', [PurchaseOrderController::class, 'groupOrder'])->name('inventory.groupOrder');
            Route::apiResource('grns', GRNController::class);
            Route::apiResource('postings', PostingController::class);
            Route::apiResource('assets', AssetController::class);
            Route::apiResource('refurbishes', RefurbishController::class);
            /**
             * Print Documents
             */
            Route::apiResource('templates', TemplateController::class);
            Route::get('template-variables', [TemplateVariableController::class, 'get']);
            Route::post('replace-template-variables', [TemplateVariableController::class, 'replaceTemplateVariables']);;
            Route::get('named-events', function (\Illuminate\Http\Request $request){
                $events = config('named_events');
                
                // Filter by available_for parameter if provided
                if ($request->has('available_for')) {
                    $availableFor = $request->get('available_for');
                    $events = array_filter($events, function($event) use ($availableFor) {
                        return isset($event['available_for']) && in_array($availableFor, $event['available_for']);
                    });
                }
                
                return $events;
            });
            /**
             * Payroll & Commissions
             */
            Route::apiResource('payrolls', PayrollController::class);
            Route::get('payroll/user/{user}', [UserController::class, 'userPayroll']);
            Route::apiResource('base-salaries', BaseSalaryController::class);
            Route::apiResource('commission-rules', CommissionRuleController::class);
            Route::post('employee-commission-rules/{employee}', [CommissionRuleController::class, 'applyEmployeeCommissionRules']);
            Route::post('accrues', [PayrollController::class, 'accrue']);
            Route::post('pay-accrues', [PayrollController::class, 'payAccrues']);
            /**
             * Finance
             */
            Route::apiResource('transactions', TransactionController::class);
            Route::apiResource('balances', BalanceController::class);
            Route::post('incomes', [PaymentController::class, 'income']);
            Route::apiResource('expenses', ExpenseController::class);
            Route::get('all/payrolls', [UserController::class, 'payrolls']);
            Route::apiResource('refunds', RefundController::class);
            Route::apiResource('rmas', RMAController::class);

            /**
             * Registers
             */
            Route::apiResource('registers', TransactionRegisterController::class);
            Route::post('switch/registers/{register}', [TransactionRegisterController::class, 'switch']);
            Route::post('actions/registers/{register}', [TransactionRegisterController::class, 'action']);
            Route::get('history/registers/{register}', [TransactionRegisterController::class, 'history']);

            /**
             * Custom Forms
             */
            Route::apiResource('customer-forms', CustomFormController::class);
            Route::apiResource('order-types', OrderTypeController::class);

            /**
             * Notifications
             */
            Route::get('notifications', [NotificationController::class, 'index']);
            Route::post('notifications/mark-as-read', [NotificationController::class, 'markAsRead']);
            Route::apiResource('email-settings', EmailSettingController::class);
            Route::apiResource('message-notifications', MessageNotificationController::class);
            Route::post('message-notifications/send', [MessageNotificationController::class, 'send']);

            /**
             * SMS Messages
             */
            Route::apiResource('sms', SMSController::class);

            /**
             * Reports
             */
            Route::group(['prefix' => 'reports'], function () {
                // Sales
                Route::get('totals', [ReportControllerController::class, 'totals']);
                Route::get('profit', [ReportControllerController::class, 'profit']);
                Route::get('line-items', [ReportControllerController::class, 'lineItems']);
                Route::get('discounts', [ReportControllerController::class, 'discounts']);
                Route::get('taxes', [ReportControllerController::class, 'taxes']);
                //Inventory
                Route::get('low-stock', [InventoryController::class, 'lowStockReport']);
                //Employees
                Route::get('timesheet/entries', [TimesheetController::class, 'clockEntries']);
                Route::get('timesheet', [TimesheetController::class, 'timesheetReport']);
            });

            /**
             * Subscriptions
             */
            Route::post('/subscription-checkout', CheckoutController::class);
            Route::apiResource('subscription-packages', PackagesController::class);

            /**
             * Pricing Groups
             */
            Route::apiResource('pricing-groups', PricingGroupController::class);

        });
    });

});
