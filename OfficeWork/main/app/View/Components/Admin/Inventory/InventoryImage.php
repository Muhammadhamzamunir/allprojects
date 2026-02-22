<?php

namespace App\View\Components\Admin\Inventory;

use Illuminate\View\Component;

class InventoryImage extends Component
{
    public $image;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($image)
    {
        $this->image = $image;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.admin.inventory.inventory-image')->with(['image' =>  $this->image]);
    }
}
