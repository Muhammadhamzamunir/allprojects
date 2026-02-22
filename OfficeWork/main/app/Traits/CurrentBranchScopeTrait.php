<?php
namespace App\Traits;
use App\Models\Admin\BusinessBranch;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait CurrentBranchScopeTrait {

    /**
     * @param $query
     * @param $branchId
     * @return mixed
     */
    public function scopeCurrentBranch($query, $branchId = null): mixed
    {
        $requestBranches = request()->branches ? json_decode(request()->branches, true) : [];

        if (!empty($requestBranches)) {
            return $query->whereIn('business_branch_id', $requestBranches);
        }

        $branchId = $branchId ?? app('branch')->id ?? request()->branch;

        return $query->where('business_branch_id', $branchId);
    }

    /**
     * @return BelongsTo
     */
    public function business_branch(): BelongsTo
    {
        return $this->belongsTo(BusinessBranch::class, 'business_branch_id');
    }
}
