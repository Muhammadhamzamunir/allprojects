<?php

namespace App\Models\Admin;

use App\Traits\BusinessBranchTrait;
use App\Traits\CurrentBranchScopeTrait;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tax extends Model
{
    use HasFactory, HasUuids, CurrentBranchScopeTrait;
    /**
     * @var string[]
     */
    protected $fillable = [
        'name',
        'active',
        'default',
        'type',
        'amount',
        'business_branch_id',
        'short_name',
         'code'
    ];

    public function tax_class()
    {
        return $this->belongsToMany(TaxClass::class, 'tax_tax_classes', 'tax_id','tax_class_id')->withPivot('rate');;
    }
}
