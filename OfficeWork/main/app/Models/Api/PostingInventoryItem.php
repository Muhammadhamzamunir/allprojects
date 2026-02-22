<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PostingInventoryItem extends Model
{
    use HasFactory;

    protected $table = 'postings_inventory_items';

    /**
     * @var string[]
     */
    protected $fillable = [
        'unit_cost',
        'received_quantity',
        'posting_id',
        'inventory_item_id',
    ];
}
