<?php

namespace App\Models\Admin;

use App\Traits\CurrentBranchScopeTrait;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Billing extends Model
{
    use HasFactory, HasUuids, CurrentBranchScopeTrait;

    protected $fillable = [
        'total_discount',
        'global_discount',
        'global_discount_amount',
        'total_tax',
        'global_tax',
        'global_tax_amount',
        'subtotal',
        'total',
        'paid',
        'balance',
        'deposit',
        'ticket_id',
        'business_branch_id'
    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }
}
