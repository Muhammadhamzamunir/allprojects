<?php

namespace App\Models\Admin;

use App\Http\Services\Database\TaxService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaxClass extends Model
{
    use HasFactory;

    protected $fillable = [
        'name'
    ];

    public function tax()
    {
        return $this->belongsToMany(Tax::class, 'tax_tax_classes', 'tax_class_id', 'tax_id')->withPivot('rate');
    }

    public function inventory()
    {
        return $this->hasMany(Inventory::class,);
    }
}
