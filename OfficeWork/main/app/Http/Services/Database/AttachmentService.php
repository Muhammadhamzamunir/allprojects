<?php

namespace App\Http\Services\Database;

use App\Models\Admin\Attachment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AttachmentService
{
    /**
     * @return Attachment
     */
    public static function query(): Attachment
    {
        return new Attachment();
    }

    /**
     * @return AttachmentService
     */
    public static function build(): AttachmentService
    {
        return new self();
    }


    /**
     * @param $file
     * @param $now
     * @param $type
     * @return mixed
     */
    public function createAttachment($file, $now, $type): mixed
    {
        $name=$file->getClientOriginalName();
        $file->move(public_path().'/files/', $name);
        $metadata = [
            "file_name" => $name,
            "mime_type" => $file->getClientMimeType()
        ];
        DB::transaction(function() use ($name, $type, $now, $metadata, &$attachment)  {
            $attachment = new Attachment();
            $attachment->type = $type;
            $attachment->metadata = json_encode($metadata);
            $attachment->created_by = Auth::user()->id;
            $attachment->business_branch_id = app('branch')->id;
            $attachment->created_at = $now;
            $attachment->save();
        });

        return $attachment->refresh();
    }

    /**
     * @param $attachment
     * @return void
     */
    public function removeAttachment($attachment): void
    {
        $attachment = AttachmentService::query()->find($attachment);
        if(is_null($attachment)){
           return;
        }
        $meta = (object)json_decode($attachment->metadata);

        $urlPath = parse_url($meta->files[0]?->content, PHP_URL_PATH);

        $relativePath = ltrim($urlPath, '/');

        // Delete the file from the S3 disk if it exists
        if (Storage::disk('s3')->exists($relativePath)) {
            Storage::disk('s3')->delete($relativePath);
        }

        $attachment->delete();
    }

}
