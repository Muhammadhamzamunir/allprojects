<?php

namespace App\View\Components\Admin;

use Illuminate\View\Component;

class StopWatch extends Component
{

    protected $model;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($model = null)
    {
        $this->model = $model;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.admin.stop-watch')->with([
            'model' => $this->model,
            'url' => match (class_basename($this->model)){
                'Diagnostic' => route('diagnostics.update', $this->model->id),
                'WorkOrder' => route('work-order.update', $this->model->id),
                default => '',
            }
        ]);
    }
}
