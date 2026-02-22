<?php

namespace App\Http\Services\Database;

use App\Models\Admin\WebcamImage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class WebcamImageService
{
    /**
     * @return WebcamImage
     */
    public static function query(): WebcamImage
    {
        return new WebcamImage();
    }

    /**
     * @return WebcamImageService
     */
    public static function build(): WebcamImageService
    {
        return new self();
    }

    /**
     * @param $request
     * @return mixed
     */
    public function store($request): mixed
    {
        $filename = now()->timestamp.".jpg";
        Storage::disk("public")->put("/images/webcam/$filename",$request->image);
        DB::transaction(function() use ($filename, &$image)  {
            $image = new WebcamImage();
            $image->image = $filename;
            $image->save();
        });
        return $image->refresh();
    }

}
