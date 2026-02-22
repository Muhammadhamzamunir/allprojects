<?php

namespace App\Http\Services\Database;

use App\Models\Admin\Attachment;
use App\Models\Admin\InventoryCategory;
use Dflydev\DotAccessData\Data;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InventoryCategoryService
{


    /**
     * @return InventoryCategory
     */
    public static function query(): InventoryCategory
    {
        return new InventoryCategory();
    }

    /**
     * @return InventoryCategoryService
     */
    public static function build(): InventoryCategoryService
    {
        return new self();
    }

    /**
     * @return mixed
     */
    public function get(): mixed
    {
        return $this->query()->whereNull('parent_id')->latest()->get();
    }

    /**
     * @param $category_text
     * @return array
     */
    public function find($category_text): array
    {
        $categories_array = explode(' / ', $category_text);
        $parentCategoryId = null;
        $categories = [];

        foreach ($categories_array as $categoryName) {
            $category = $this->query()->where('name', $categoryName)
                ->when($parentCategoryId, function ($query) use ($parentCategoryId) {
                    $query->where('parent_id', $parentCategoryId);
                })
                ->first();

            if (!$category) {
                // Category not found or hierarchy is broken
                break;
            }
            $categories[] = $category;
            $parentCategoryId = $category->id;
        }
        return $categories;
    }


    /**
     * @param $request
     * @return mixed
     */
    public function create($request): mixed
    {
        DB::transaction(function() use ($request, &$category) {
            $category = InventoryCategory::create([
                'name' => $request->name,
                'parent_id' => $request->parent,
                'type' => $request->type,
            ]);
//            $this->attachIfExistsInBusinessOrWasRecentlyCreated($category);
            $children = is_array($request->children) ? $request->children : json_decode($request->children);
            foreach ($children as $child){
                $childCategory = InventoryCategory::updateOrCreate([
                    'name' => $child->name,
                    'parent_id' => $category->id,
                    'type'=> $request->type,
                ]);
//                $this->attachIfExistsInBusinessOrWasRecentlyCreated($childCategory);
            }
        });
        return $category->refresh();
    }

    /**
     * @param $request
     * @param $inventoryCategory
     * @return mixed
     */
    public function update($request, $inventoryCategory): mixed
    {
        return DB::transaction(function() use ($request, $inventoryCategory) {
            $inventoryCategory->update([
                'name' => $request->name,
                'parent_id' => $request->parent,
                'type' => $request->type,
            ]);


            $children = is_array($request->children) ? $request->children : json_decode($request->children);
            $childrenCollection = collect($children);
            $childrenNames = $childrenCollection->pluck('name')->toArray();
            $prev_children = $this->query()->where('parent_id', $inventoryCategory->id)->get();
            $prev_childrenNames = $prev_children->pluck('name')->toArray();
            $removed_children = array_diff($prev_childrenNames, $childrenNames);
            if (!empty($removed_children)) {
                $this->query()->where('parent_id', $inventoryCategory->id)
                    ->whereIn('name', $removed_children)
                    ->delete();
            }

            foreach ($children as $child) {
                $childCategory = InventoryCategory::updateOrCreate([
                    'name' => $child->name,
                    'parent_id' => $inventoryCategory->id
                ]);
//                $this->attachIfExistsInBusinessOrWasRecentlyCreated($childCategory);
            }

            return $inventoryCategory->refresh();
        });
    }

    /**
     * @param $items
     * @param $parent_id
     * @return void
     */
    private function createCategoryModels($items, $parent_id = null): void
    {
        if (is_string($items)) {
            $this->query()->create([
                'name' => $items,
                'parent_id' => null,
            ]);
            return;
        }
        foreach ($items as $key => $value) {
            $category = $this->query()->create([
                'name' => $key,
                'parent_id' => $parent_id,
            ]);
            if (is_array($value)) {
                foreach ($value as $item) {
                    if(is_object($item)){
                        $this->createCategoryModels(get_object_vars($item), $category->id);
                    }else{
                        $this->query()->create([
                            'name' => $item,
                            'parent_id' => $category->id,
                        ]);
                    }
                }
            }
        }
    }

    public function updateOrCreate($category, $category_name, $inventoryCategory)
    {
        $parent = InventoryCategory::updateOrCreate(['id' => $inventoryCategory?->id],
            [
                'name' => $category_name,
                'parent_id' => $inventoryCategory?->parent?->id
            ]
        );

        foreach ($category as $sub_category){
            if(is_object($sub_category)){
                foreach ($sub_category as $key => $value){
                    $this->firstOrCreate($key, $parent);
                }
                continue;
            }
            $this->firstOrCreate($sub_category, $parent);
        }


    }

    /**
     * @param $category_name
     * @return mixed
     */
    public function firstOrCreate($category_name, $type, $parent = null): mixed
    {
        $category = InventoryCategory::updateOrCreate(['name' => $category_name],
            [
                'name' => $category_name,
                'type' => $type,
                'parent_id' => $parent?->id
            ]
        );

        return $category->refresh();
    }

    /**
     * @param InventoryCategory $inventory_category
     * @return bool
     */
    public static function destroy(InventoryCategory $inventory_category): bool
    {

        foreach ($inventory_category->children as $child) {
            self::destroy($child);
        }
        $inventory_category->delete();
        return true;
    }
}
