<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerQuoteItems extends Model
{
    use HasFactory;

    /**
     * @var string[]
     */
    protected $fillable = [
        'customer_quote_id',
        'fault_item_id',
        'quote_data'
    ];

    protected $casts = [
        'quote_data' => 'array',
    ];
}
