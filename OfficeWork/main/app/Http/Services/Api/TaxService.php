<?php

namespace App\Http\Services\Api;

use App\Models\Admin\Discount;
use App\Models\Admin\Tax;
use App\Models\Admin\TaxClass;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class TaxService
{
    public static int $COUNT = 10;
    /**
     * @return Builder
     */
    public static function query(): Builder
    {
        return Tax::query();
    }

    /**
     * @param $request
     * @return mixed
     */
    public static function get($request): mixed
    {
        $build = self::query();
        if($request->has('count')){
            return $build->paginate((int) $request->input('count', self::$COUNT));
        }
        return $build->latest()->get();
    }

    /**
     * @param $data
     * @return mixed
     */
    public static function create($data): mixed
    {
        DB::transaction(function () use ($data, &$tax) {
            $tax = self::query()->create($data);

            foreach ($data['tax_class'] as $taxClass){
                $tax_class = TaxClass::where('name', $taxClass['name'])->first();
                if(!is_null($tax_class)){
                    $tax->tax_class()->attach($tax_class->id, ['rate' => $taxClass['rate']]);
                }else{
                    $class = TaxClass::create([
                        'name' => $taxClass['name'],
                    ]);
                    $tax->tax_class()->attach($class->id, ['rate' => $taxClass['rate']]);
                }
            }
        });

        return $tax->refresh();
    }

    public static function update($tax, $data)
    {
        DB::transaction(function () use ($tax, $data) {
            $tax->update($data);
            $taxClasses = $data['tax_class'];
            $prev_taxclasses = $tax->tax_class;
            $prev_taxclasses_names = $prev_taxclasses->pluck('name')->toArray();

            $new_taxclasses = collect($taxClasses)->pluck('name')->toArray();
            $removed_taxclasses = array_diff($prev_taxclasses_names, $new_taxclasses);

            foreach ($removed_taxclasses as $removed_taxclass){
                $tax_class = $prev_taxclasses->where('name', $removed_taxclass)->first();
                $tax_class->inventory()->update(['tax_class_id' => null]);
                $tax_class->delete();
            }

            foreach ($taxClasses as $taxClass){
                if(in_array($taxClass['name'], $prev_taxclasses_names)){
                    $tax_class = $prev_taxclasses->where('name', $taxClass['name'])->first();
                    $tax_class->update([
                        'name' => $taxClass['name'],
                    ]);
                    $tax->tax_class()->updateExistingPivot($tax_class->id, ['rate' => $taxClass['rate']]);
                }else{
                    $class = TaxClass::create([
                        'name' => $taxClass['name'],
                    ]);
                    $tax->tax_class()->attach($class->id, ['rate' => $taxClass['rate']]);
                }
            }
        });

        return $tax->refresh();
    }
}
