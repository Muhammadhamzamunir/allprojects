<?php

namespace App\View\Components\Admin;

use Illuminate\View\Component;

class NotesAndAttachment extends Component
{
    protected $notes;
    protected $attachments;
    protected $logs;
    protected $ticket;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($logs, $notes, $attachments, $ticket)
    {
        $this->logs = $logs;
        $this->notes = $notes;
        $this->attachments = $attachments;
        $this->ticket = $ticket;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.admin.notes-and-attachment')->with([
            'notes' => $this->notes,
            'attachments' => $this->attachments,
            'logs' => $this->logs,
            'ticket' => $this->ticket,
        ]);
    }
}
