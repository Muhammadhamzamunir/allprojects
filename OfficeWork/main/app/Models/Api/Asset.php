<?php

namespace App\Models\Api;

use App\Models\Admin\Customer;
use App\Models\Admin\FaultItem;
use App\Traits\CurrentBranchScopeTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Asset extends Model
{
    use HasFactory;
    use CurrentBranchScopeTrait;

    protected $fillable = [
        'registry_id', // @TODO remove this
        'directories', // @TODO remove this
        'client_id',
        'business_branch_id'
    ];

    /**
     * @return void
     */
    public static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            $model->business_branch_id = request()->branch;
        });
    }

    public function fault_items()
    {
        return $this->hasMany(FaultItem::class);
    }

    /**
     * @return BelongsTo
     */
    public function registry(): BelongsTo
    {
        return $this->belongsTo(Registry::class);
    }

    /**
     * @return BelongsTo
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
}
