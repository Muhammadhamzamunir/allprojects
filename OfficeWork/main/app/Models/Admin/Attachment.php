<?php

namespace App\Models\Admin;

use App\Traits\CurrentBranchScopeTrait;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Attachment extends Model
{
    use HasFactory, CurrentBranchScopeTrait;

    /**
     * @var string[]
     */
    protected $fillable = [
        'type',
        'metadata',
        'created_by',
        'business_branch_id',
        'created_at'
    ];


    public function created_by()
    {
       return $this->belongsTo(User::class, 'created_by');
    }


    public function loggable(): \Illuminate\Database\Eloquent\Relations\MorphTo
    {
        return $this->morphTo();
    }
}
