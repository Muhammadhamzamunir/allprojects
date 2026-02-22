<?php

namespace App\Models\Api;

use App\Models\Api\ClientBusiness;
use App\Models\Api\Lead;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Client extends Model
{
    use HasFactory, HasUuids;

    /**
     * @var string[]
     */
    protected $fillable = [
        'id',
        'type',
        'clientable_type',
        'clientable_id',
        'client_business_id'
    ];

    /**
     * @return BelongsTo
     */
    public function business(): BelongsTo
    {
        return $this->belongsTo(ClientBusiness::class, 'client_business_id');
    }

    public function clientable()
    {
        return $this->morphTo();
    }

    public function leads()
    {
        return $this->hasMany(Lead::class);
    }

    public function assets()
    {
        return $this->hasMany(Asset::class);
    }
}
