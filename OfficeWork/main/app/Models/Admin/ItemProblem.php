<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemProblem extends Model
{
    use HasFactory;

    protected $fillable = ['title'];
}
