<?php

namespace App\View\Components\Admin\Checklists;

use Illuminate\View\Component;

class PostChecklist extends Component
{
    private $checklist;

    private $services;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($checklist, $services)
    {
        $this->checklist = $checklist;
        $this->services = $services;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.admin.checklists.post-checklist')->with([
            'checklist' => $this->checklist,
            'services' => $this->services
        ]);
    }
}
