<?php

namespace App\Models\Admin;


use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BusinessSettings extends Model
{
    use HasFactory, HasUuids;

    /**
     * @var string[]
     */
    protected $fillable = [
          "time_format",
          "time_zone",
          "date_format",
          "language",
          "currency",
          "price_format",
          "price_rounding",
          "tax_in_price",
          "costing_method",
          "receipt_note",
          "repair_only_mode",
          "allowed_employees",
          "deposit_type",
          "deposit_amount",
          "product_serial_number_template",
          "asset_serial_number_template",
          "hours_of_operation",
          "work_order_completion_status_id",
          "work_order_completion_actions",
    ];
    public $casts = [
        'repair_only_mode' => 'boolean',
        'hours_of_operation' => 'array',
        'work_order_completion_actions' => 'array',
    ];

    /**
     * Get the unified completion status for work orders.
     */
    public function workOrderCompletionStatus(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Api\Status::class, 'work_order_completion_status_id');
    }
}
