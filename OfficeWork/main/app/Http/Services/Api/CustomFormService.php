<?php

namespace App\Http\Services\Api;

use App\Models\Api\CustomForm;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\HigherOrderWhenProxy;

class CustomFormService
{

    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return CustomForm::query();
    }

    /**
     * @return Collection|array
     */
    public static function get(): Collection|array
    {
        return self::build()->get();
    }

    /**
     * @param $request
     * @return Model|null
     */
    public static function first($request): Model|null
    {
        return self::build()
            ->when($request->input('custom_form_name'), function ($query) use ($request) {
                $query->where('custom_form_name', $request->input('custom_form_name'));
            })->when($request->input('order_type_id'), function ($query) use ($request) {
                $query->where('order_type_id', $request->input('order_type_id'));
            })->first();
    }

    /**
     * @param $request
     * @return mixed
     */
    public static function create($request): mixed
    {
        DB::transaction(function () use ($request, &$customForm) {
            $data = $request->validated();

            if (!empty($data['dynamic_attributes'])) {
                $data['dynamic_attributes'] = json_encode($data['dynamic_attributes']);
            }

            $customForm = self::build()->updateOrCreate([
              'custom_form_name' => $data['custom_form_name'],
              'order_type_id' => $data['order_type_id'],
            ], $data);
        });

        return $customForm->refresh();
    }

    /**
     * @param $request
     * @param $customForm
     * @return mixed
     */
    public static function update($request, $customForm): mixed
    {
        DB::transaction(function () use ($request, $customForm) {

            $data = $request->validated();

            if (!empty($data['dynamic_attributes'])) {
                $data['dynamic_attributes'] = json_encode($data['dynamic_attributes']);
            }

            $customForm->update($data);
        });
        return $customForm->refresh();
    }

}
