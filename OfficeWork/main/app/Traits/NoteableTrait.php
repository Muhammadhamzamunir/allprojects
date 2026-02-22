<?php
namespace App\Traits;
use App\Models\Admin\Note;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

trait  NoteableTrait
{

    /**
     * @return MorphToMany
     */
    public function notes(): MorphToMany
    {
        return $this->morphToMany(Note::class, 'notable', 'notable');
    }
}
