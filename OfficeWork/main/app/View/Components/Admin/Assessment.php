<?php

namespace App\View\Components\Admin;

use App\Models\Admin\WorkRequest;
use Illuminate\View\Component;

class Assessment extends Component
{
    /**
     * @var Assessment
     */
    protected $assessment;

    protected $model;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($assessment, $model)
    {
        $this->assessment = $assessment;
        $this->model = $model;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.admin.assessment')->with([
            'assessment' => $this->assessment,
            'model' => $this->model,
        ]);
    }
}
