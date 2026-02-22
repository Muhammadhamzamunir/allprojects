<?php

namespace App\View\Components\Admin;

use App\Models\Admin\WorkRequest;
use Illuminate\View\Component;

class ItemDetails extends Component
{
    /**
     * @var WorkRequest
     */
    protected $faultItem;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($faultItem)
    {
        $this->faultItem = $faultItem;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.admin.item-details')->with(['fault_item' => $this->faultItem]);
    }
}
