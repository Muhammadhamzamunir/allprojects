<?php
namespace App\Traits;
use App\Models\Admin\Quote;
use Illuminate\Database\Eloquent\Relations\MorphOne;

trait  QuotableTrait {

    /**
     * @return MorphOne
     */
    public function quote(): MorphOne
    {
        return $this->morphOne(Quote::class, 'quotable');
    }
}
