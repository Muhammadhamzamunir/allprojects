<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransactionRegisterHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'action',
        'denominations',
        'extra_amount',
        'total_amount',
        'note',
        'current_user',
        'payment_id',
        'transaction_register_id'
    ];


    /**
     * @return BelongsTo
     */
    public function transaction_register(): BelongsTo
    {
        return $this->belongsTo(TransactionRegister::class, 'transaction_register_id');
    }

    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'current_user');
    }

    /**
     * @return BelongsTo
     */
    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }
}
