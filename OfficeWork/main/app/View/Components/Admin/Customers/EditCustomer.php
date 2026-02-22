<?php

namespace App\View\Components\Admin\Customers;

use App\Models\Admin\Customer;
use Illuminate\View\Component;

class EditCustomer extends Component
{

    protected $customer;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct(Customer $customer)
    {
        $this->customer = $customer;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.admin.customers.edit-customer');
    }
}
