<?php

namespace App\Models\Api;

use App\Facades\Helper;
use App\Http\Resources\Api\RegistryResource;
use App\Models\Admin\FaultItem;
use App\Models\Admin\User;
use App\Traits\CurrentBranchScopeTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use HasFactory;
    use CurrentBranchScopeTrait;

    protected $fillable = [
      'schedule_date',
      'booking_type',
      'duration',
      'note',
      'quote',
      'lead_id',
      'employee_id',
      'business_branch_id',
      'registry_id',
      'other_breadcrumbs',
    ];

    protected $casts = [
        'due_date' => 'datetime',
        'schedule_date' => 'datetime',
        'quote' => 'array',
        'duration' => 'array',
        'other_breadcrumbs' => 'array',
    ];

    protected $appends = ['registry_breadcrumbs'];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            $latest_model = $model->currentBranch()->latest()->first();
            $id = isset($latest_model) ? Helper::getUniqueId($latest_model) : '01';
            $model->uid = "B" . $id;
        });
    }

     
    public function getRegistryBreadcrumbsAttribute()
    {
        $ancestors = collect();
        $visited = [];

        $node = $this->registry;
        if (!$node) {
            return $ancestors;
        }

        while ($node && $node->parent_id) {
            if (in_array($node->parent_id, $visited, true)) {
                break; // avoid cycles
            }
            $visited[] = $node->parent_id;

            $node = $node->parent()->first();
            if ($node) {
                $ancestors->push($node);
            }
        }

        $ancestors = $ancestors->reverse()->values();

        $ancestors->push($this->registry);

       return RegistryResource::collection($ancestors);

    }
    
    /**
     * @return BelongsTo
     */
    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    /**
     * @return BelongsTo
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function registry(): BelongsTo
    {
        return $this->belongsTo(Registry::class);
    }


}
