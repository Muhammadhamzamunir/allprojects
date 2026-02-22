<?php

namespace App\Http\Services\Database;

use App\Models\Admin\CreditAccountHistory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class CreditAccountHistoryService
{
    /**
     * @return Builder
     */
    public static function query(): Builder
    {
        return CreditAccountHistory::query();
    }

    /**
     * @return CreditAccountHistoryService
     */
    public static function build(): CreditAccountHistoryService
    {
        return new self();
    }


    /**
     * @param $data
     * @return Builder|Model
     */
    public function store($data): Model|Builder
    {
        return $this->query()->create($data->all());
    }
}
