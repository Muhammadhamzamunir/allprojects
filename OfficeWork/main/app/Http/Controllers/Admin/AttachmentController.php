<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Services\Database\DiagnosticService;
use App\Models\Admin\Diagnostic;
use App\Models\Admin\Attachment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AttachmentController extends Controller
{
    /**
     * @param Request $request
     * @return JsonResponse
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function storeAttachment(Request $request): JsonResponse
    {
        $request->validate([
           'work_request_id' =>  'required',
           'type' =>  'required'
        ]);

        switch ($request->type){
            case 'assessment':
                $assesment = DiagnosticService::query()->where('work_request_id', '=', $request->work_request_id)->firstOrFail();
                foreach($request->file('file') as $file)
                {
                    $name = $file->getClientOriginalName();
                    $file->move(public_path().'/files/', $name);
                    $attachment = new Attachment();
                    $attachment->filename = $name;
                    $attachment->type = $request->type;
                    $attachment->created_by = Auth::user()->id;
                    $attachment->business_branch_id = session()->get('business_branch')->id;
                    $attachment->save();

                    $assesment->attachments()->attach($attachment->id);
                }
                break;
        }

        return response()->json(['data' => 'success']);
    }

    /**
     * @param Attachment $attachment
     * @return JsonResponse|BinaryFileResponse
     */
    public function downloadAttachment(Attachment $attachment)
    {
        $metadata = json_decode($attachment->metadata);
        $path = public_path('files/'.$metadata->file_name);
        if (file_exists($path)) {
            return response()->download($path);
        } else {
            // Handle the case where the file does not exist
            return response()->json(['error' => 'File not found'], 404);
        }
    }

    public function deleteAttachment(Attachment $attachment)
    {
        $metadata = json_decode($attachment->metadata);
        $path = public_path('files/' . $metadata->file_name);

        if (file_exists($path)) {
            // Attempt to delete the file
            if (unlink($path)) {
                // File deleted successfully
                $ticket = $attachment->tickets->first();
                $ticket->attachments()->detach($attachment->id);
                // Now you can proceed to delete the database record or perform other actions
                 $attachment->delete();
                // Add your additional logic here

                return redirect()->back();
            } else {
                // Unable to delete the file
                return response()->json(['message' => 'Failed to delete the file'], 500);
            }
        } else {
            // File does not exist
            return response()->json(['message' => 'File not found'], 404);
        }

    }
}
