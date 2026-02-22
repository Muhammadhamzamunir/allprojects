<?php

namespace App\View\Components\Admin\WorkRequest;

use App\Models\Admin\Customer;
use Illuminate\View\Component;

class AddWorkRequest extends Component
{

    protected $customers;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct(Customer $customers)
    {
        $this->customers = $customers;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.admin.work-request.add-work-request');
    }
}
