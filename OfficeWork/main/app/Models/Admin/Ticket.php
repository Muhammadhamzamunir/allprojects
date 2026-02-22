<?php

namespace App\Models\Admin;

use App\Facades\Helper;
use App\Models\EndUser;
use App\Traits\CurrentBranchScopeTrait;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class Ticket extends Model
{
    use HasFactory, HasUuids, SoftDeletes, CurrentBranchScopeTrait;


    /**
     * @var string[]
     */
    protected $fillable = ['status', 'sub_status', 'order_type', 'priority', 'due_date', 'location_type', 'location_number', 'checklist_type', 'pre_approval', 'pre_checklist',  'post_checklist', 'require_quote', 'business_branch_id'];

    /**
     * @return BelongsTo
     */
    public function business_branch(): BelongsTo
    {
        return $this->belongsTo(BusinessBranch::class, 'business_branch_id');
    }

    /**
     * @return MorphToMany
     */
    public function fault_item(): MorphToMany
    {
        return $this->morphedByMany(FaultItem::class,'ticketable', 'ticketable');
    }

    /**
     * @return MorphToMany
     */
    public function diagnostics(): MorphToMany
    {
        return $this->morphedByMany(Diagnostic::class,'ticketable', 'ticketable');
    }

    /**
     * @return MorphToMany
     */
    public function customer(): MorphToMany
    {
        return $this->morphedByMany(Customer::class,'ticketable', 'ticketable');
    }

    /**
     * @return MorphToMany
     */
    public function end_user(): MorphToMany
    {
        return $this->morphedByMany(EndUser::class,'ticketable', 'ticketable');
    }

    /**WOrk
     * @return MorphToMany
     */
    public function checkin(): MorphToMany
    {
        return $this->morphedByMany(Checkin::class,'ticketable', 'ticketable');
    }

    /**
     * @return MorphToMany
     */
    public function work_order(): MorphToMany
    {
        return $this->morphedByMany(WorkOrder::class,'ticketable', 'ticketable');
    }

    /**
     * @return MorphToMany
     */
    public function invoice(): MorphToMany
    {
        return $this->morphedByMany(Invoice::class,'ticketable', 'ticketable');
    }

    /**
     * @return MorphToMany
     */
    public function checkout(): MorphToMany
    {
        return $this->morphedByMany(CheckOut::class,'ticketable', 'ticketable');
    }

    /**
     * @return MorphToMany
     */
    public function quote(): MorphToMany
    {
        return $this->morphedByMany(Quote::class,'ticketable', 'ticketable');
    }

    /**
     * @return MorphToMany
     */
    public function customer_quote(): MorphToMany
    {
        return $this->morphedByMany(CustomerQuote::class,'ticketable', 'ticketable');
    }

    /**
     * @return MorphToMany
     */
    public function work_request(): MorphToMany
    {
        return $this->morphedByMany(WorkRequest::class,'ticketable', 'ticketable');
    }

    /**
     * @return MorphToMany
     */
    public function payment(): MorphToMany
    {
        return $this->morphedByMany(Payment::class,'ticketable', 'ticketable');
    }

    /**
     * @return MorphToMany
     */
    public function notes(): MorphToMany
    {
        return $this->morphToMany(Note::class, 'notable', 'notable');
    }

    /**
     * @return MorphToMany
     */
    public function attachments(): MorphToMany
    {
        return $this->morphToMany(Attachment::class, 'attachmentables', 'attachmentables');
    }

    /**
     * @return MorphToMany
     */
    public function webcam_images(): MorphToMany
    {
        return $this->morphedByMany(WebcamImage::class,'ticketable', 'ticketable');
    }

    /**
     * @return MorphMany
     */
    public function logs(): \Illuminate\Database\Eloquent\Relations\MorphMany
    {
        return $this->morphMany(Log::class, 'loggable');
    }

    /**
     * @return BelongsToMany
     */
    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'ticket_team');
    }

}


