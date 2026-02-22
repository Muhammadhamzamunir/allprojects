<?php

namespace App\Http\Services\Database;

use App\Enums\CostingTypesEnum;
use App\Models\Admin\BusinessSettings;
use Illuminate\Support\Facades\DB;

class BusinessSettingService
{
    /**
     * @return BusinessSettings
     */
    public static function query(): BusinessSettings
    {
        return new BusinessSettings();
    }

    /**
     * @return BusinessSettingService
     */
    public static function build(): BusinessSettingService
    {
        return new self();
    }

    public function get()
    {
        return $this->query()->get();
    }

    /**
     * @param $business
     * @return void
     * @throws \Exception
     */
    public function create(): void
    {
        $this->query()->create([
            'costing_method' => CostingTypesEnum::AVERAGE->value,
            'time_format'=> 'h:i A',
            'time_zone'=> null,
            'date_format'=> 'dd/MM/yyyy',
        ]);
    }

    /**
     * @param $data
     * @param $businessSettings
     * @return void
     */
    public function update($data, $businessSettings): void
    {
        DB::transaction(function () use ($data, $businessSettings){
            $businessSettings->update($data);
        });
    }

}
