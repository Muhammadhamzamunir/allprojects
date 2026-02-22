<?php

namespace App\Models\Admin;

use App\Http\Resources\Api\RegistryResource;
use App\Models\Api\Asset;
use App\Models\Api\Client;
use App\Models\Api\Registry;
use App\Models\Api\FaultItemTimer;
use App\Models\Api\Status;
use App\Traits\AttachmentableTrait;
use App\Traits\CommissionableTrait;
use App\Traits\LoggableTrait;
use App\Traits\NoteableTrait;
use App\Traits\QuotableTrait;
use App\Traits\TaskableTrait;
use App\Traits\TicketableTrait;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Collection;

class FaultItem extends Model
{
    use HasFactory, HasUuids, LoggableTrait, AttachmentableTrait, NoteableTrait, QuotableTrait, CommissionableTrait;

    use LoggableTrait, TaskableTrait;

    protected $fillable = [
        'asset_id',
        'client_id',
        'registry_id',
        'service_id',
        'status_id',
        'work_order_id',
        'serial_number',
        'dynamic_attributes',
        'catalog_id',
        'business_branch_id',
        'schedule_date',
        'duration',
        'employee_id',
        'checklist',
        'tasks',
        'timer',
        'timer_status',
        'leave_time',
        'note',
    ];

    protected $casts = [
        'dynamic_attributes' => 'array',
        'checklist' => 'array',
        'tasks' => 'array',
        'schedule_date' => 'datetime',
        'duration' => 'array'
    ];

    protected $appends = ['registry_breadcrumbs'];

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

    /**
     * @return BelongsTo
     */
    public function registry(): BelongsTo
    {
        return $this->belongsTo(Registry::class);
    }

    /**
     * @return HasMany
     */
    public function faultItemTimers(): HasMany
    {
        return $this->hasMany(FaultItemTimer::class);
    }

    /**
     * @return HasMany
     */
    public function sameSerialFaultItems(): HasMany
    {
        return $this->hasMany(self::class, 'serial_number', 'serial_number')
            ->whereNotNull('serial_number');
    }

    /**
     * @return AnonymousResourceCollection|Collection
     */
    public function getRegistryBreadcrumbsAttribute(): AnonymousResourceCollection|Collection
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
    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class);
    }

    /**
     * @return BelongsTo
     */
    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    /**
     * @return BelongsTo
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

   /**
     * @return BelongsTo
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Registry::class, 'service_id');
    }

    /**
     * @return BelongsTo
     */
    public function location_catalog(): BelongsTo
    {
        return $this->belongsTo(Registry::class, 'catalog_id');
    }

    /**
     * @return BelongsTo
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(Status::class);
    }
}
