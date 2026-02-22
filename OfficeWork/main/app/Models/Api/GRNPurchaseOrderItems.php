<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GRNPurchaseOrderItems extends Model
{
    use HasFactory;

    protected $table = 'g_r_n_s_purchase_order_items';

    protected $fillable = [
        'purchase_order_item_id',
        'received_quantity'
    ];


    public function grn(){
        return $this->belongsTo(GRN::class, 'g_r_n_id');
    }
}
