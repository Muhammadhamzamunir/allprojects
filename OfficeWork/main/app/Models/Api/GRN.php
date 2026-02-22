<?php

namespace App\Models\Api;

use App\Facades\Helper;
use App\Models\Admin\PurchaseOrderItem;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GRN extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'g_r_n_s';

    protected $fillable = [
        'status',
        'received_qty',
        'received_by',
        'received_date',
        'note',
        'subtotal',
        'shipping',
        'other',
        'total',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            $latest_model = $model->latest()->first();
            $id = isset($latest_model) ? Helper::getUniqueId($latest_model) : '01';
            $model->uid = "GRN".$id;
            $model->update();
        });
    }


    /**
     * @return HasMany
     */
    public function purchaseOrderItems(): HasMany
    {
        return $this->hasMany(GRNPurchaseOrderItems::class, 'g_r_n_id', 'id');
    }
}
