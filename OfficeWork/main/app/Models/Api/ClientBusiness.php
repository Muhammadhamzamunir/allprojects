<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientBusiness extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'balance'];

    public function clients()
    {
        return $this->hasMany(Client::class);
    }
}
