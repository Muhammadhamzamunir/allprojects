<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Services\Database\CreditAccountService;
use App\Http\Services\Database\CustomerService;
use App\Http\Services\Database\WorkRequestService;
use App\Models\Admin\CreditAccount;
use App\Models\Admin\Customer;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use RealRashid\SweetAlert\Facades\Alert;

class CustomerController extends Controller
{
    /**
     * @return View
     */
    public function index(): View
    {
        $customers = CustomerService::build()->getAllCustomers();
        return view('dashboard.pages.customers._all')->with([
            'customers' => $customers
        ]);
    }

    /**
     * @return View
     */
    public function create(): View
    {
        return view('dashboard.pages.customers.add');
    }

    /**
     * @param Request $request
     * @return array|RedirectResponse
     */
    public function store(Request $request): array|RedirectResponse
    {
        $request->validate([
            'email' => 'required|email:rfc,dns|indisposable|unique:customers,email',
            'phone' => 'required|unique:customers,phone',
            'secondary_phone' => 'unique_with_null:customers,secondary_phone',
            'business_name' => 'unique_with_null:customers,business_name',
        ]);

        DB::transaction(function () use (&$customer, $request){
            $customer = CustomerService::build()->createCustomer($request);
            CreditAccountService::build()->updateOrCreate($customer->id);
        });

        if ($request->ajax()) {
            return ['data' => $customer];
        }
        return redirect()->route('customers.index');
    }


    /**
     * @param Customer $customer
     * @return Application|Factory|View
     */
    public function edit(Customer $customer): View|Factory|Application
    {
        return view('dashboard.pages.customers.add')->with(['customer' => $customer]);
    }

    /**
     * @param Request $request
     * @param Customer $customer
     * @return RedirectResponse
     */
    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email:rfc,dns|indisposable|unique:customers,email,'.$customer->id,
            'phone' => 'required|unique:customers,phone,'.$customer->id,
            'secondary_phone' => 'unique_with_null:customers,secondary_phone,'.$customer->id,
            'business_name' => 'unique_with_null:customers,business_name,'.$customer->id,
        ]);

        CustomerService::build()->updateCustomer($request, $customer);
        return redirect()->route('customers.index');
    }


    /**
     * @param Customer $customer
     * @return RedirectResponse
     */
    public function destroy(Customer $customer): RedirectResponse
    {
        $customer->delete();
        Alert::warning('Delete Alert', 'Deleted Successfully');
        return redirect()->route('customers.index');
    }

    /**
     * @param Customer $customer
     * @return Application|Factory|View
     */
    public function profile(Customer $customer)
    {
        return view('dashboard.pages.customers.profile')->with([
            'customer' => $customer,
        ]);
    }
}
