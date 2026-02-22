<?php

namespace App\Models\Admin;

use App\Traits\CurrentBranchScopeTrait;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{
    use HasFactory, HasUuids, CurrentBranchScopeTrait;

    protected $fillable = [
        'name',
        'category',
        'quantity',
        'needed_quantity',
        'reserved_quantity',
        'price',
        'discount_name',
        'discount',
        'discount_amount',
        'tax_class',
        'tax',
        'tax_amount',
        'subtotal',
        'paid',
        'note',
        'sale_id',
        'inventory_item_id',
        'business_branch_id'
    ];
}
