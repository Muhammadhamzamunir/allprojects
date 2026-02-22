<?php
namespace App\Traits;
use App\Models\Admin\Ticket;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

trait  HasLabelTrait {

    /**
     * @return MorphToMany
     */
    public function label(): MorphToMany
    {
        return str($this->name)
            ->title()->headline();
    }
}
