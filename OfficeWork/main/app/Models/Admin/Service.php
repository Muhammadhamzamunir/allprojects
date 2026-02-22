<?php

namespace App\Models\Admin;


use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    /**
     * @var string[]
     */
    protected $fillable = [
        'name',
        'charges',
        'taxable',
        'tax_class_id',
        'discounts_allowed'
    ];

    protected $appends = ['item_type'];

    public function getItemTypeAttribute(): string
    {
        return 'Inventory Services';
    }

    /**
     * @return BelongsTo
     */
    public function tax_class(): BelongsTo
    {
        return $this->belongsTo(TaxClass::class, 'tax_class_id');
    }
}
