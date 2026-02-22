<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EntityEventMapping extends Model
{
    use HasFactory;

    protected $fillable = ['entity_type', 'event_name', 'inputs', 'actions'];

    protected $casts = [
        'inputs' => 'array',
        'actions' => 'array'
    ];
}
