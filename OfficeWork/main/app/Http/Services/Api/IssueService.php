<?php

namespace App\Http\Services\Api;

use App\Models\Api\Issue;
use App\Models\Api\Registry;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\HigherOrderBuilderProxy;

class IssueService
{
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return Issue::query();
    }

    /**
     * @return IssueService
     */
    public static function query(): IssueService
    {
        return new self();
    }


    /**
     * @param $request
     * @return mixed
     */
    public static function get($request): mixed
    {
        $issues = Registry::find($request->input('catalog_id'));
        return $issues->children;
    }

    /**
     * @return array|HigherOrderBuilderProxy|mixed
     */
    public static function getAll(): mixed
    {
        $issue = RegistryService::build()->where('name', '=', 'Issues')->with('children')->first();
        return $issue?->children->select(['id', 'name']) ?? [];
    }

    /**
     * @param $issues
     * @return void
     */
    public static function create($issues): void
    {
        foreach ($issues as $issue) {
            self::build()->create([
                'name' => $issue['name']
            ]);
        }
    }
}
