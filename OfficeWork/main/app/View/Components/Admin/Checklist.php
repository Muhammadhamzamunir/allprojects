<?php

namespace App\View\Components\Admin;

use Illuminate\View\Component;

class Checklist extends Component
{

    /**
     * @var
     */
    private $checklist, $type;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($checklist, $type)
    {
        $this->checklist = $checklist;
        $this->type = $type;
    }

    public function render()
    {
        return view('components.admin.checklists.checklist')->with([
            'checklist' => $this->checklist,
            'checklist_type' => $this->type,
        ]);
    }
}
