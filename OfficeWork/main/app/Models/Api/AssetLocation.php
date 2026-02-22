<?php

namespace App\Models\Api;

use App\Traits\CurrentBranchScopeTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetLocation extends Model
{
    use HasFactory;
    use CurrentBranchScopeTrait;

    protected $fillable = [ 'name', 'asset_id', 'business_branch_id' ];

    /**
     * @return BelongsTo
     */
    public function asset(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }
}
