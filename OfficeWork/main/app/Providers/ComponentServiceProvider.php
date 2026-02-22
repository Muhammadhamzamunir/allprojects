<?php

namespace App\Providers;

use App\View\Components\Admin\AddCategory;
use App\View\Components\Admin\AddNotes;
use App\View\Components\Admin\AddVendor;
use App\View\Components\Admin\Assessment;
use App\View\Components\Admin\BusinessLogo;
use App\View\Components\Admin\Checklist;
use App\View\Components\Admin\ChecklistImagesForm;
use App\View\Components\Admin\Checklists\EditChecklist;
use App\View\Components\Admin\Checklists\PostChecklist;
use App\View\Components\Admin\CheckoutComponent;
use App\View\Components\Admin\Customers\AddCustomer;
use App\View\Components\Admin\Customers\CustomerHistory;
use App\View\Components\Admin\Customers\EditCustomer;
use App\View\Components\Admin\Customers\SearchCustomer;
use App\View\Components\Admin\ExternalTimeline;
use App\View\Components\Admin\Inventory\AddItemToInventory;
use App\View\Components\Admin\Inventory\AddServiceToInventory;
use App\View\Components\Admin\Inventory\AdvanceSearch;
use App\View\Components\Admin\Inventory\Category;
use App\View\Components\Admin\Inventory\Inventory;
use App\View\Components\Admin\Inventory\InventoryImage;
use App\View\Components\Admin\Inventory\InventorySubCategoryForm;
use App\View\Components\Admin\Inventory\SearchInventory;
use App\View\Components\Admin\Inventory\SearchListInput;
use App\View\Components\Admin\Inventory\SearchService;
use App\View\Components\Admin\ItemDetails;
use App\View\Components\Admin\NotesAndAttachment;
use App\View\Components\Admin\PrintReceiptComponent;
use App\View\Components\Admin\ProcessTimeline;
use App\View\Components\Admin\ReceiptComponent;
use App\View\Components\Admin\Reports\PhaseStats;
use App\View\Components\Admin\Reports\TicketsChart;
use App\View\Components\Admin\Sale\SearchSale;
use App\View\Components\Admin\ScheduleOut;
use App\View\Components\Admin\StopWatch;
use App\View\Components\Admin\TicketCustomersInfoSection;
use App\View\Components\Admin\TicketInfoSection;
use App\View\Components\Admin\WorkRequest\AddWorkRequest;
use App\View\Components\AlertComponent;
use App\View\Components\BillingComponent;
use App\View\Components\EndUser;
use App\View\Components\InvoicePreviewComponent;
use App\View\Components\LoaderComponent;
use App\View\Components\LockScreen;
use App\View\Components\PrinterComponent;
use App\View\Components\RegisterBusiness;
use App\View\Components\SwitchUser;
use App\View\Components\TicketActions;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class ComponentServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        Blade::component('alert', AlertComponent::class);
        Blade::component('add-category', AddCategory::class);
        Blade::component('add-vendor', AddVendor::class);
        Blade::component('add-customer', AddCustomer::class);
        Blade::component('edit-customer', EditCustomer::class);
        Blade::component('end-user', EndUser::class);
        Blade::component('switch-user', SwitchUser::class);
        Blade::component('lock-screen', LockScreen::class);
        Blade::component('loader', LoaderComponent::class);
        Blade::component('search-customer', SearchCustomer::class);
        Blade::component('customer-history', CustomerHistory::class);
        Blade::component('add-work-request', AddWorkRequest::class);
        Blade::component('item-details', ItemDetails::class);
        Blade::component('checkout', CheckoutComponent::class);
        Blade::component('assessment', Assessment::class);
        Blade::component('notes-and-attachment', NotesAndAttachment::class);
        Blade::component('add-notes', AddNotes::class);
        Blade::component('inventory', Inventory::class);
        Blade::component('add-service-inventory', AddServiceToInventory::class);
        Blade::component('add-item-inventory', AddItemToInventory::class);
        Blade::component('search-inventory', SearchInventory::class);
        Blade::component('advance-search-inventory', AdvanceSearch::class);
        Blade::component('search-list-input', SearchListInput::class);
        Blade::component('inventory-image', InventoryImage::class);
        Blade::component('business-logo', BusinessLogo::class);
        Blade::component('inventory-category', Category::class);
        Blade::component('inventory-sub-category-form', InventorySubCategoryForm::class);
        Blade::component('search-service', SearchService::class);
        Blade::component('process-timeline', ProcessTimeline::class);
        Blade::component('ticket-info-section', TicketInfoSection::class);
        Blade::component('ticket-customer-info-section', TicketCustomersInfoSection::class);
        Blade::component('external-timeline', ExternalTimeline::class);
        Blade::component('stopwatch', StopWatch::class);
        Blade::component('checklist-images-form', ChecklistImagesForm::class);
        Blade::component('checklist', Checklist::class);
        Blade::component('edit-checklist', EditChecklist::class);
        Blade::component('post-checklist', PostChecklist::class);
        Blade::component('schedule-out', ScheduleOut::class);
        Blade::component('register-business', RegisterBusiness::class);
        Blade::component('ticket-actions', TicketActions::class);
        Blade::component('billing', BillingComponent::class);
        Blade::component('printer', PrinterComponent::class);
        Blade::component('search-sale', SearchSale::class);
        Blade::component('invoice-preview', InvoicePreviewComponent::class);
//        Report
        Blade::component('tickets-chart', TicketsChart::class);
        Blade::component('phase-stats', PhaseStats::class);
//        Blade::component('add-to-inventory', AddToInventory::class);
//        Blade::component('add-item-inventory', AddItemToInventory::class);
    }
}
