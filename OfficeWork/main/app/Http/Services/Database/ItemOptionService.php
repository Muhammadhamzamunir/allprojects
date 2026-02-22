<?php

namespace App\Http\Services\Database;

use App\Models\Admin\ItemOption;
use Illuminate\Support\Facades\DB;

class ItemOptionService
{
    /**
     * @return ItemOption
     */
    public static function query(): ItemOption
    {
        return new ItemOption();
    }

    /**
     * @return ItemOptionService
     */
    public static function build(): ItemOptionService
    {
        return new self();
    }

    public function getBrand($keyword){
       return  $this->query()->where('item_category',$keyword)->get(['manufacturer'])->unique('manufacturer');
    }
    public function getModel($keyword){
        $model = explode('|', $keyword);
       return  $this->query()->where('item_category',$model[1])->where('manufacturer', $model[0])->get(['item_model'])->unique('item_model');
    }

    public function getItemTypes(){
        return $this->query()->get(['id', 'item_category'])->unique('item_category');
    }
    public function getItemBrands(){
        return $this->query()->get(['manufacturer'])->unique('manufacturer');
    }

    /**
     * @param $keyword
     * @return mixed
     */
    public function find($request): mixed
    {
        if (isset($request)){
            return  $this->query()->where([
                ['item_category', '=', $request->item_type],
                ['manufacturer', '=', $request->item_brand],
                ['item_model', '=', $request->item_model == 'null' ? null : $request->item_model],
            ])->first();
        }
        return null;
    }

    /**
     * @param $data
     * @return mixed
     */
    public function store($data)
    {
        DB::transaction(function () use($data, &$item){
            $item = new ItemOption();
            $item->item_category = $data['item_category'];
            $item->manufacturer = $data['manufacturer'] ?? null;
            $item->item_model = $data['item_model'] ?? null;
            $item->save();
        });
        return $item;
    }

    public function new($request)
    {
        DB::transaction(function () use($request, &$item){
            $item = new ItemOption();
            $item->item_category = $request->item_type;
            $item->manufacturer = $request->item_brand;
            $item->item_model = $request->item_model;
            $item->status = 'new';
            $item->save();
        });
        return $item;
    }
}
