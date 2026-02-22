<?php

namespace App\Models\Admin;

use App\Facades\Helper;
use App\Traits\CurrentBranchScopeTrait;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TransactionRegister extends Model
{
    use HasFactory, HasUuids;
    use CurrentBranchScopeTrait;
    /**
     * @var string[]
     */
    protected $fillable = ['name', 'status', 'business_branch_id'];
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            $latest_model = $model->currentBranch()->latest()->first();
            $id = isset($latest_model) ? Helper::getUniqueId($latest_model) : '01';
            $model->uid = "Register" . $id;
            $model->update();
        });
    }

    public function businessBranch(): BelongsTo
    {
        return $this->belongsTo(BusinessBranch::class);
    }

    /**
     * @return HasMany
     */
    public function transaction_register_histories(): HasMany
    {
        return $this->hasMany(TransactionRegisterHistory::class, 'transaction_register_id');
    }

    /**
     * @return BelongsToMany
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_transaction_registers');
    }
}
