<?php

namespace App\Models\Admin;

use App\Facades\Helper;

use App\Models\Api\InventoryUnit;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Inventory extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'name',
        'serialized',
        'warranty',
        'taxable',
        'tax_class_id',
        'discount_id',
        'type',
        'inventory_unit_id',
        'inventory_category_id',
        'brand_id',
        'vendor_id',
        'image',
        'condition',
        'inventory_type',
        'matrix_attributes',
        'duration',

    ];

    protected $appends = [
        'category_text',
        'is_warranty_enabled'
    ];

    protected $cast =[
        'duration' => 'array',
    ];

    /**
     * @return void
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            $latest_model = $model->get()->last();
            $id = isset($latest_model) ? Helper::getUniqueId($latest_model) : '01';
            $model->uid = "INV".$id;
            $model->update();
        });
    }

    /**
     * @return bool
     */
    public function getIsWarrantyEnabledAttribute(): bool
    {
        $warranty = json_decode($this->warranty, true);
        if (is_array($warranty) && isset($warranty['value']) && $warranty['value'] > 0) {
            return true;
        }

        return false;
    }

    /**
     * @return BelongsTo
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(InventoryCategory::class, 'inventory_category_id');
    }

    /**
     * @return BelongsTo
     */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }

    /**
     * @return BelongsTo
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    /**
     * @return BelongsTo
     */
    public function inventory_unit(): BelongsTo
    {
        return $this->belongsTo(InventoryUnit::class);
    }

    /**
     * @return HasMany
     */
    public function inventory_item(): HasMany
    {
        return $this->hasMany(InventoryItem::class);
    }


    /**
     * @return BelongsTo
     */
    public function tax_class(): BelongsTo
    {
        return $this->belongsTo(TaxClass::class, 'tax_class_id');
    }

    /**
     * @return BelongsTo
     */
    public function discount(): BelongsTo
    {
        return $this->belongsTo(Discount::class, 'discount_id');

    }

    /**
     * @return mixed|string
     */
    public function getCategoryTextAttribute(): mixed
    {
        $category = $this->category;
        $inventoryText = '';
        $processedCategories = [];
        while ($category) {
            if (!in_array($category->id, $processedCategories)) {
                $processedCategories[] = $category->id;
                $inventoryText = $inventoryText === '' ? $category->name : $category->name . ' > ' . $inventoryText;
                $category = $category->parent;
            }
        }

        return $inventoryText;
    }
}
