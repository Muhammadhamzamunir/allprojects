<?php

namespace App\View\Components\Admin\Inventory;

use App\Models\Admin\InventoryCategory;
use Illuminate\View\Component;

class InventorySubCategoryForm extends Component
{
    public string $category;
    public InventoryCategory $subcategory;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($category, $subcategory)
    {
        $this->category = $category;
        $this->subcategory = $subcategory;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.admin.inventory.inventory-sub-category-form')->with([
            'category' => $this->category,
            'subcategory' => $this->subcategory,
        ]);
    }
}
