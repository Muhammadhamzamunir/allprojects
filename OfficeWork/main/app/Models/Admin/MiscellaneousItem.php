<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MiscellaneousItem extends Model
{
    use HasFactory;

    /**
     * @var string[]
     */
    protected $fillable = [
        'name',
        'qty',
        'cost',
        'price',
        'quote_item_id',
        'inventory_item_id',
        'business_branch_id'
    ];

    public function quote_item()
    {
        return $this->hasOne(QuoteItem::class);
    }
}
