<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreditAccountHistory extends Model
{
    use HasFactory;

    protected $fillable = ['action', 'transaction_amount', 'credit_account_id','invoice_id'];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
