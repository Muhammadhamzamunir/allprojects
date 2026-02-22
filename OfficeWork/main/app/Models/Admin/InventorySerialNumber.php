<?php

namespace App\Models\Admin;

use App\Facades\Helper;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

class InventorySerialNumber extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'serial_number',
        'inventory_item_id',
        'quote_item_id',
        'purchase_order_item_id',
        'sale_id',
        'ticket_id',
        'sell_at',
        'warranty',
        'refund_at',
        'cost',
        'business_branch_id'
    ];

    protected $casts = [
        'sell_at' => 'datetime',
        'refund_at' => 'datetime',
    ];

    public function getWarrantyDateAttribute(): ?string
    {
        if ($this->warranty){
            $warranty = json_decode($this->warranty);
            if(isset($warranty->type) && $warranty->type){
                $date = Carbon::now();
                switch ($warranty->type) {
                    case 'years':
                        $date->addYears($warranty->value);
                        break;
                    case 'months':
                        $date->addMonths($warranty->value);
                        break;
                    case 'days':
                        $date->addDays($warranty->value);
                        break;
                    default:
                        return null;
                }
                return $date->format('M, d, Y');
            }
        }
        return null;
    }
}
