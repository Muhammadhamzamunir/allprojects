<?php

namespace App\Http\Services\Vendor;

use Illuminate\Support\Facades\Storage;

class S3Service
{

    /**
     * @param $file
     * @param $path
     * @return string
     */
    public static function uploadFile($file, $path): string
    {
        Storage::disk('s3')->put($path, $file);
        return Storage::disk('s3')->url($path);
    }

    /**
     * @param $imageData
     * @return void
     */
    public static function removeFile($imageData): void
    {
        if (!empty($imageData->content)) {
            // Get the relative file path from the URL
            $urlPath = parse_url($imageData->content, PHP_URL_PATH);

            $relativePath = ltrim($urlPath, '/');

            // Delete the file from the S3 disk if it exists
            if (Storage::disk('s3')->exists($relativePath)) {
                Storage::disk('s3')->delete($relativePath);
            }
        }
    }

}
