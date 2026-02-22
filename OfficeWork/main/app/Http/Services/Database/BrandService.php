<?php

namespace App\Http\Services\Database;

use App\Models\Admin\Brand;

class BrandService
{
    public static int $COUNT = 10;
    /**
     * @return Brand
     */
    public static function build(): Brand
    {
        return new Brand();
    }

    /**
     * @return BrandService
     */
    public static function query(): BrandService
    {
        return new self();
    }


    public function get($request)
    {
      $query = $this->build();
      $query = $query->when($request->filled('query'), fn($query) =>
            $query->where('name', 'like', '%'.$request->input('query').'%')
        )->when($request->filled('filters'), function($query) use ($request) {
            $filters = json_decode($request->get('filters'));
            foreach ($filters as $filter){
                if(!empty($filter->selected)){
                    $query->whereIn($filter->id, $filter->selected);
                }
            }
        });

        if($request->has('count')){
            return $query->latest()->paginate((int)$request->input('count') ?? self::$COUNT);
        }
        return $query->latest()->get();
    }

    /**
     * @param $request
     * @return mixed
     */
     public  function store($request): mixed
    {
        $brand = $this->build()->create($request->all());

        return $brand->refresh();
    }

    public function firstOrCreate($name)
    {
        if(is_null($name)) return null;
        $brand = $this->build()->firstOrCreate(['name' => $name]);
        return $brand->refresh();
    }

    /**
     * @param $request
     * @param $brand
     * @return mixed
     */
    public function update($request, $brand): mixed
    {
        $brand->update($request->all());
        return $brand->refresh();
    }

    /**
     * @param Brand $brand
     * @return bool
     */
    public static function destroy(Brand $brand): bool
    {
        $brand->delete();
        return true;
    }
}
