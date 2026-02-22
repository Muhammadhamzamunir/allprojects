<?php

namespace App\Http\Services\Database;

use App\Models\Admin\Sale;
use App\Models\Admin\Service;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RepairService
{
    /**
     * @return Service
     */
    public static function query(): Service
    {
        return new Service();
    }

    /**
     * @return RepairService
     */
    public static function build(): RepairService
    {
        return new self();
    }

    public function getServices(){
        return $this->query()->get();
    }

    /**
     * @param $name
     * @return mixed
     */
    public function create($request): mixed
    {
        $service = Service::create($request->merge([
            'taxable' => $request->has('taxable'),
            'tax_class_id' => $request->tax_class_id,
            'discounts_allowed' => $request->has('discounts_allowed'),
            ])->all()
        );
        return $service->refresh();
    }

    public function update($request, $service): mixed
    {
        $service->update($request->merge([
            'taxable' => $request->has('taxable'),
            'discounts_allowed' => $request->has('discounts_allowed')
            ])->all()
        );
        return $service->refresh();
    }
}
