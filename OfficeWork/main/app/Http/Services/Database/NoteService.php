<?php

namespace App\Http\Services\Database;

use App\Models\Admin\Business;
use App\Models\Admin\Note;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NoteService
{

    /**
     * @return Note
     */
    public static function query(): Note
    {
        return new Note();
    }

    /**
     * @return NoteService
     */
    public static function build(): NoteService
    {
        return new self();
    }


    /**
     * @param $data
     * @return mixed
     */
    public function createNote($data): mixed
    {
        DB::transaction(function() use ($data, &$note)  {
            $note = Note::updateOrCreate($data,
                $data +
                ['business_branch_id' => app('branch')->id]+
                ['created_by' => Auth::user()->id]
            );
        });
        return $note->refresh();
    }

    /**
     * @param $request
     * @param $model
     * @return void
     */
    public function syncNotesAttachments($request, $model): void
    {
        if (isset($request->notes)){
            foreach (json_decode($request->notes) as $note){
                $previousNote = $model->notes->filter(function ($note){
                    return $note->type == 'Appointment Note';
                });
                if ($previousNote){
                    $model->notes()->detach($previousNote);
                    $previousNote->each(function ($note){
                        $note->delete();
                    });
                }

                $note_data = explode("|", $note);
                $data = ["type" => $note_data[0], "metadata" => $note_data[3], "receipt_note" => $note_data[4] == "true"];
                if($note_data[3] == ""){
                    return;
                }
                $note = $this->createNote($data);
                $model->notes()->attach($note->id);
            }
        }

        if($request->hasfile('c-attachments'))
        {
            foreach($request->file('c-attachments') as $file)
            {
                $now = Carbon::now();
                $attachment = AttachmentService::build()->createAttachment($file, $now, 'attachments');
                $model->attachments()->attach($attachment->id);
            }

        }

        $pre_Attachments = $request->prev_checklist_files ?? [];

        $attachments = $model?->attachments->where('type', $request->attachment_type)->pluck('id')->toArray();
        $removed_attachments = array_diff($attachments, $pre_Attachments);
        foreach ($removed_attachments as $attachment){
            AttachmentService::build()->removeAttachment($attachment);
        }


        if($request->hasfile('checklist_files'))
        {
            $now = Carbon::now();
            foreach($request->file('checklist_files') as $file)
            {
                $attachment = AttachmentService::build()->createAttachment($file, $now, $request->attachment_type);
                $model->attachments()->attach($attachment->id);
            }

        }
    }
}
