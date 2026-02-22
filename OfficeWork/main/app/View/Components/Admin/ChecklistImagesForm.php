<?php

namespace App\View\Components\Admin;

use Illuminate\View\Component;

class ChecklistImagesForm extends Component
{

    protected $images;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($images)
    {
        $this->images = $images;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.admin.checklist-images-form')->with([
            'images' => $this->images
        ]);
    }
}
