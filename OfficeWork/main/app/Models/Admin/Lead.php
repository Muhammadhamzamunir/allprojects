<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasUuids, HasFactory;
    protected $fillable = [
        'full_name',
        'email',
        'business_name',
        'business_website',
        'items',
        'previous_system',
        'additional',
        'no_of_employees',
        'phone_number', 
    ];

}
