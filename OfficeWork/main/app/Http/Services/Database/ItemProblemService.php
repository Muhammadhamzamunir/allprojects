<?php

namespace App\Http\Services\Database;

use App\Models\Admin\ItemProblem;
use Illuminate\Support\Facades\DB;

class ItemProblemService
{
    /**
     * @return ItemProblem
     */
    public static function query(): ItemProblem
    {
        return new ItemProblem();
    }

    /**
     * @return ItemProblemService
     */
    public static function build(): ItemProblemService
    {
        return new self();
    }

    /**
     * @param $keyword
     * @return mixed
     */
    public function get($keyword): mixed
    {
        return $this->query()->where('title', 'LIKE', '%'. $keyword .'%')->get();
    }

    /**
     * @param $keyword
     * @return mixed
     */
    public function find($keyword): mixed
    {
        if (isset($keyword)){
            return  $this->query()->where('title', 'LIKE', '%'. $keyword .'%')->first();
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
            $item = new ItemProblem();
            $item->title = $data['title'];
            $item->save();
        });
        return $item;
    }
}
