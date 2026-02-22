<?php

namespace App\View\Components\Admin;

use Illuminate\View\Component;

class AddNotes extends Component
{
    protected $type;
    protected $note;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($type, $note)
    {
        $this->type = $type;
        $this->note = $note;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.admin.add-notes')->with([
            'type' => $this->type,
            'note' => $this->note
        ]);
    }
}
