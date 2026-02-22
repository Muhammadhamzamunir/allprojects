<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserTransactionRegister extends Model
{
    use HasFactory;

    protected $table = 'user_transaction_registers';

    protected $fillable = ['user_id', 'transaction_register_id'];
}
