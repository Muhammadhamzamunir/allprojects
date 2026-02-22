<?php
namespace App\Traits;
use App\Models\Admin\Attachment;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

trait  AttachmentableTrait {

    /**
     * @return MorphToMany
     */
    public function attachments(): MorphToMany
    {
        return $this->morphToMany(Attachment::class, 'attachmentables', 'attachmentables');
    }
}
