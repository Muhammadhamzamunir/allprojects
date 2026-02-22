<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserTablePreference extends Model
{
    use HasFactory;

    protected $fillable = [
      'table_name',
      'user_id',
      'columns',
      'favourite_filters',
      'metadata'
    ];
}
