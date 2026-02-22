<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\CustomForm\StoreCustomFormRequest;
use App\Http\Requests\Api\CustomForm\UpdateCustomFormRequest;
use App\Http\Resources\Api\CustomFormResource;
use App\Http\Services\Api\CustomFormService;
use App\Models\Api\CustomForm;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CustomFormController extends Controller
{

    /**
     * @param Request $request
     * @return CustomFormResource|JsonResponse
     */
    public function index(Request $request): CustomFormResource|JsonResponse
    {
        $request->validate([
            'custom_form_name'   => 'required|string|max:255',
            'order_type_id'   => 'nullable',
        ]);

        $customForm = CustomFormService::first($request);
        if(is_null($customForm)) {
            return response()->json(["data" => []]);
        }
        return CustomFormResource::make($customForm);
    }

    /**
     * @param StoreCustomFormRequest $request
     * @return CustomFormResource
     */
    public function store(StoreCustomFormRequest $request): CustomFormResource
    {
        $customForm = CustomFormService::create($request);
        return CustomFormResource::make($customForm);
    }

    /**
     * @param CustomForm $customForm
     * @return CustomFormResource
     */
    public function show(CustomForm $customForm): CustomFormResource
    {
        return CustomFormResource::make($customForm);
    }


    /**
     * @param UpdateCustomFormRequest $request
     * @param CustomForm $customForm
     * @return CustomFormResource
     */
    public function update(UpdateCustomFormRequest $request, CustomForm $customForm): CustomFormResource
    {
        $customForm = CustomFormService::update($request, $customForm);
        return CustomFormResource::make($customForm);
    }


    /**
     * @param CustomForm $customForm
     * @return JsonResponse
     */
    public function destroy(CustomForm $customForm): JsonResponse
    {
        $customForm->delete();
        return response()->json(['message' => 'Deleted Successfully']);
    }
}
