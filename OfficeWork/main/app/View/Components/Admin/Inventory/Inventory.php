<?php

namespace App\View\Components\Admin\Inventory;

use App\Models\Admin\Quote;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Inventory extends Component
{
    /**
     * @var bool
     */
    protected bool $showQuote;

    /**
     * @var bool
     */
    protected bool $styling;


    protected $payment;

    /**
     * @var Quote
     */
    protected $quote;

    /**
     * @var boolean
     */
    protected bool $showService;

    /**
     * @param bool $showQuote
     * @param Quote|null $quote
     */
    public function __construct(bool $showQuote, $quote = null, $payment = null, bool $styling = true, bool $showService = true )
    {
        $this->showQuote = $showQuote;
        $this->styling = $styling;
        $this->payment = $payment;
        $this->quote = $quote;
        $this->showService = $showService;
    }

    /**
     * @return View
     */
    public function render(): \Illuminate\Contracts\View\View
    {
        return view('components.admin.inventory.inventory')->with([
            'showQuote' => $this->showQuote,
            'quote' => $this->quote,
            'payment' => $this->payment,
            'styling' => $this->styling,
            'showService' => $this->showService,
        ]);
    }
}
