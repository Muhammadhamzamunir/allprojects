<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property $country
 * @property $year
 * @property $data
 * */
class PublicHolidays extends Model
{
    use HasFactory;

    protected $fillable = ['country', 'year', 'data'];

    protected $casts = ['data' => 'json'];
}
