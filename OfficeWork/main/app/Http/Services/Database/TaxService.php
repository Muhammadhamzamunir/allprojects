<?php

namespace App\Http\Services\Database;

use App\Models\Admin\Tax;
use App\Models\Admin\TaxClass;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Monolog\Handler\IFTTTHandler;

class TaxService
{
    /**
     * @return Tax
     */
    public static function build(): Tax
    {
        return new Tax();
    }

    /**
     * @return TaxService
     */
    public static function query(): TaxService
    {
        return new self();
    }

    public function first($name)
    {
       return $this->build()->currentBranch()->where('name', $name)->first();
    }

    public function get($active=false, $default=false)
    {
       return $this->build()->currentBranch()->when($active, function ($query){
           $query->where('active', '=',true);
       })->when($active, function ($query){
           $query->where('default', '=',true);
       })->with('tax_class')->get();
    }

    /**
     * @return mixed
     */
    public function getTaxClasses(): mixed
    {
        return TaxClass::query()->whereHas('tax', function ($query){
            $query->where('business_branch_id', '=',  app('branch')->id)->where('active', '=',true)->where('default', '=',true);
        })->with('tax')->get()->unique('name');

    }

    /**
     * @param $request
     * @return mixed
     */
    public function create($request): mixed
    {
        DB::transaction(function() use ($request, &$tax)  {
            $taxClasses = json_decode($request->taxClasses);
            $tax = $this->build()->create([
                'name' => $request->name,
                'active' => $request->has('active'),
                'default' => $request->has('default'),
                'type' => $request->type,
                'amount' => $request->amount,
                'business_branch_id' => app('branch')->id
            ]);

            foreach ($taxClasses as $taxClass => $rate){
                $tax_class = TaxClass::where('name', $taxClass)->first();
                if(!is_null($tax_class)){
                    $tax->tax_class()->attach($tax_class->id, ['rate' => $rate]);
                }else{
                    $class = TaxClass::create([
                        'name' => $taxClass,
                    ]);
                    $tax->tax_class()->attach($class->id, ['rate' => $rate]);
                }
            }
        });
        return $tax->refresh();
    }

    public function update($request, $tax)
    {
        $tax->update([
            'name' => $request->name,
            'active' => $request->has('active'),
            'default' => $request->has('default'),
            'type' => $request->type,
            'amount' => $request->amount,
        ]);

        $taxClasses = json_decode($request->taxClasses);
        $prev_taxclasses = $tax->tax_class;
        $prev_taxclasses_names = $prev_taxclasses->pluck('name')->toArray();

        $new_taxclasses = array_keys(get_object_vars($taxClasses));
        $removed_taxclasses = array_diff($prev_taxclasses_names, $new_taxclasses);

        foreach ($removed_taxclasses as $removed_taxclass){
            $tax_class = $prev_taxclasses->where('name', $removed_taxclass)->first();
            $tax_class->inventory()->update(['tax_class_id' => null]);
            $tax_class->delete();
        }

        foreach ($taxClasses as $taxClass => $rate){
            if(in_array($taxClass, $prev_taxclasses_names)){
                $tax_class = $prev_taxclasses->where('name', $taxClass)->first();
                $tax_class->update([
                    'name' => $taxClass,
                ]);
                $tax->tax_class()->updateExistingPivot($tax_class->id, ['rate' => $rate]);
            }else{

                $class = TaxClass::create([
                    'name' => $taxClass,
                ]);
                $tax->tax_class()->attach($class->id, ['rate' => $rate]);
            }
        }
    }
}
