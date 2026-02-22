<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\PrintDocument\StoreTemplateRequest;
use App\Http\Requests\Api\PrintDocument\UpdateTemplateRequest;
use App\Http\Resources\Api\TemplateResource;
use App\Http\Services\Api\TemplateService;
use App\Models\Api\Template;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Arr;

class TemplateController extends Controller
{
    /**
     * @return AnonymousResourceCollection
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $data = $request->validate([
            'type' => 'nullable|string|in:print,notification',
            'metadata' => 'nullable|array',
        ]);
        $templates = TemplateService::query()->get($data);
        return TemplateResource::collection($templates);
    }

    /**
     * @param StoreTemplateRequest $request
     * @return TemplateResource
     */
    public function store(StoreTemplateRequest $request): TemplateResource
    {
        $template = TemplateService::query()->create($request->validated());
        return TemplateResource::make($template);
    }

    /**
     * @param Template $template
     * @return TemplateResource
     */
    public function show(Template $template): TemplateResource
    {
        return TemplateResource::make($template);
    }

    /**
     * @param UpdateTemplateRequest $request
     * @param Template $template
     * @return TemplateResource
     */
    public function update(UpdateTemplateRequest $request, Template $template): TemplateResource
    {
        $template = TemplateService::query()->update($request->validated(), $template);
        return TemplateResource::make($template);
    }

    /**
     * @param Template $template
     * @return JsonResource
     */
    public function destroy(Template $template): JsonResource
    {
        TemplateService::query()->delete($template);
        return JsonResource::make(['message' => 'Template Deleted']);
    }
}
