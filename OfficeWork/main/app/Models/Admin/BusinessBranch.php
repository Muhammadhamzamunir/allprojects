<?php

namespace App\Models\Admin;

use App\Facades\Helper;
use App\Http\Services\Api\AssetLocationService;
use App\Http\Services\Api\TransactionRegisterService;
use App\Http\Services\Database\BusinessBranchService;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property $branch_name
 * @property $branch_email
 * @property $branch_phone
 * @property $address
 * @property $country
 * @property $state
 * @property $city
 * @property $postcode
 */
class BusinessBranch extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'business_branches';

    /**
     * @var string[]
     */
    protected $fillable = [
        'branch_name',
        'main',
        'branch_email',
        'branch_phone',
        'address',
        'country',
        'state',
        'city',
        'postcode',
    ];

    /**
     * @var bool
     */
    public $timestamps = true;

    /**
     * @var string[]
     */
    protected $dates = [
        'created_at',
        'updated_at',
    ];

    /**
     * @return void
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            $latest_model = BusinessBranchService::build()->getCurrentBusinessBranches()?->last();
            $id = isset($latest_model) ? Helper::getUniqueId($latest_model) : '01';
            $model->uid = "BRAN".$id;
            $model->update();

        });

        static::created(function ($model) {
            TransactionRegisterService::build()->create([
                'name' => 'Terminal 1',
                'business_branch_id' => $model->id,
            ]);
        });
    }


    /**
     * @return BelongsToMany
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'business_branch_users');
    }


    /**
     * @return HasMany
     */
    public function transactionRegisters(): HasMany
    {
        return $this->hasMany(TransactionRegister::class);
    }
}
