<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceQuoteItems extends Model
{
    use HasFactory;

    /**
     * @var string[]
     */
    protected $fillable = [
        'invoice_id',
        'fault_item_id',
        'quote_data'
    ];

    protected $casts = [
        'quote_data' => 'array',
    ];
}
