<?php

namespace App\Http\Controllers;

use App\Http\Services\Database\TicketService;
use App\Http\Services\Database\WebcamImageService;
use App\Models\Admin\WebcamImage;
use App\Rules\BinaryFile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class WebcamImageController extends Controller
{

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'image' => ['required', new BinaryFile()],
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => 'Not a binary Image']);
        }

       $webcam_image =  WebcamImageService::build()->store($request);
       $ticket = TicketService::query()->where('id', $request->ticket)->first();
       $ticket?->webcam_images()->attach($webcam_image->id);
       return response()->json(['data' => $webcam_image]);
    }


    /**
     * @param WebcamImage $webcamImage
     * @return RedirectResponse
     */
    public function destroy(WebcamImage $webcamImage)
    {
        $filename = $webcamImage->image;
        if (Storage::disk("public")->exists("/images/webcam/$filename")) {
            Storage::disk("public")->delete("/images/webcam/$filename");
        }
        $webcamImage->delete();
        return response()->json(['message' => 'Deleted Successfully']);
    }
}
