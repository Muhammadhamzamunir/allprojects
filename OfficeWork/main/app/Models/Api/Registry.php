<?php

namespace App\Models\Api;


use App\Models\Admin\FaultItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Registry extends Model
{
    use HasFactory;

    protected $fillable = [
        'registry_type',
        'name',
        'image',
        'type',
        'parent_id',

    ];

    public function scopeWhereNameLikeWithParents($query, $value, $depth = 4)
    {
        $query->where('name', 'like', "%{$value}%");

        if ($depth > 0) {
            $query->orWhereHas('parent', function ($q) use ($value, $depth) {
                $q->whereNameLikeWithParents($value, $depth - 1);
            });
        }
    }

    public function parent(): HasOne
    {
        return $this->hasOne(Registry::class, 'id', 'parent_id');
    }

    /**
     * @return HasMany
     */
    public function children(): HasMany
    {
        return $this->hasMany(Registry::class, 'parent_id', 'id');
    }

    /**
     * @return Registry|Builder|HasOne
     */
    public function catalog_item(): HasOne|Builder|Registry
    {
        return $this->hasOne(FaultItem::class,'catalog_id');
    }
}
