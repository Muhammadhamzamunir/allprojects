<?php

namespace App\Models\Admin;


use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Discount extends Model
{
    use HasFactory, HasUuids;

    /**
     * @var string[]
     */
    protected $fillable = [
        'name',
        'active',
        'default',
        'type',
        'amount',
        'discount_type',
        'start_date',
        'end_date',

    ];

    /**
     * @var string[]
     */
    protected array $cast = [
        'active' => 'boolean',
    ];
}
