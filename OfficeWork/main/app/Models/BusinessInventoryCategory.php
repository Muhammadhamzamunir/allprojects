<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessInventoryCategory extends Model
{
    use HasFactory;

    protected $fillable = [ 'inventory_category_id',  ];
}
