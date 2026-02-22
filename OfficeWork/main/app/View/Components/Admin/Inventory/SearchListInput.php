<?php

namespace App\View\Components\Admin\Inventory;

use Illuminate\View\Component;

class SearchListInput extends Component
{
    public $placeholder;
    public $modal;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($placeholder, $modal)
    {
        $this->placeholder = $placeholder;
        $this->modal = $modal;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.admin.inventory.search-list-inventory')->with([
            'placeholder' => $this->placeholder,
            'modal' => $this->modal,
        ]);
    }
}
