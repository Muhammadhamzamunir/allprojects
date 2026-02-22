<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * @property $first_name
 * @property $last_name
 * @property $email
 * @property $items
 * @property $additional
 */
class DemoUser extends Model
{
    use HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'items',
        'additional',
    ];

    protected $casts = [
        'items' => 'array',
    ];
}
