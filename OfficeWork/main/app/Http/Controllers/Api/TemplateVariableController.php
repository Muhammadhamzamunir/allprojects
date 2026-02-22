<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Services\Api\TemplateService;
use App\Models\Admin\WorkOrder;
use Illuminate\Config\Repository;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TemplateVariableController extends Controller
{

    /**
     * @return Repository|Application|\Illuminate\Foundation\Application|mixed
     */
    public function get(): mixed
    {
        return TemplateService::getVariables();
    }


    /**
     * @param Request $request
     * @return JsonResponse|string
     */
    public function replaceTemplateVariables(Request $request): JsonResponse|string
    {
        $data = $request->validate([
            'entity' => 'required|string|in:workorder,sale,inventory',
            'entity_id' => 'required|string',
            'html' => 'required|string',
        ]);

        try{
            return TemplateService::replaceVariables($data);
        }catch (\Exception $e){
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
