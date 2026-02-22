<?php

namespace App\View\Components\Admin;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AddCategory extends Component
{
    public $inventory;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($inventory)
    {
        $this->inventory = $inventory;
    }

    /**
     * @return View
     */
    public function render(): View
    {
        return view('components.admin.inventory.add-category')->with(['inventory' => $this->inventory]);
    }
}
