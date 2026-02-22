<?php

namespace App\Http\Services\Api;

use App\Http\Services\Vendor\S3Service;
use App\Models\Api\Registry;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HigherOrderWhenProxy;

class RegistryService
{
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return Registry::query();
    }

    /**
     * @return RegistryService
     */
    public static function query(): RegistryService
    {
        return new self();
    }


    /**
     * @param $data
     * @return array|Builder[]|Collection|HigherOrderWhenProxy[]
     */
    public static function get($data): Collection|array
    {
        return self::build()
            ->when(filled($data['search'] ?? null), function ($q) use ($data) {
                $q->where('name', 'like', '%'.$data['search'].'%');
            })
            ->where('parent_id', data_get($data, 'parent_id') ?? null)
            ->when(filled($data['registry_type'] ?? null), function ($q) use ($data) {
                $q->where('registry_type', $data['registry_type']);
            })
            ->when(!empty($data['with'] ?? null), function ($q) use ($data) {
                if (is_string($data['with'])) {
                    $data['with'] = json_decode($data['with'], true);
                }

                foreach ($data['with'] as $relation) {
                    $q->with($relation);
                }
            })
            ->get();
    }

    /**
     * @return Builder[]|Collection
     */
    public static function getAll(): Collection|array
    {
        return self::build()->where([
            ['type', '=', 'group'],
            ['registry_type', '=', 'asset'],
        ])->with('children.children.children')->get(['id', 'name', 'type', 'image']);
    }

    /**
     * @param $registries
     * @param $parent_id
     * @return void
     */
    public static function create($registries, $parent_id = null): void
    {
        foreach ($registries as $registry) {
            $register = self::build()->create([
                'name' => $registry['name'],
                'image' => $registry['image'],
                'type' => $registry['type'],
                'parent_id' => $parent_id
            ]);

            if (isset($registry['children']) && count($registry['children']) > 0) {
                static::create($registry['children'],  $register->id);
            }
        }
    }

    /**
     * @param $data
     * @return mixed
     */
    public static function store($data): mixed
    {
        DB::transaction(function () use ($data, &$registry) {

            $data['image'] = self::handleImage($data['image']);
            $registry = self::build()->create($data);
        });
        return $registry->refresh();
    }

    /**
     * @param $data
     * @param $registry
     * @return mixed
     */
    public static function update($request, $registry): mixed
    {
        DB::transaction(function () use ($request, $registry) {
            if ($request->has('image')) {

                $request['image'] = self::handleImage($request->image, $registry);
            }

            $registry->update($request->all());
        });
        return $registry->refresh();
    }


    /**
     * @param $file
     * @param $inventory
     * @return bool|string|null
     */
    protected static function handleImage($file, $inventory = null): bool|string|null
    {
        if(is_null($file)){
            if(!is_null($inventory) && !is_null($inventory->image)){
                S3Service::removeFile(json_decode($inventory->image));
            }
            return null;
        }

        if(!self::isBase64($file['content'])){
            return json_encode($file);
        }

        if(!is_null($inventory) &&!is_null($inventory->image)){
            S3Service::removeFile(json_decode($inventory->image));
        }

        $fileData = $file['content'];
        $fileData = substr($fileData, strpos($fileData, ",") + 1);
        $decodedData = base64_decode($fileData);

        $tenantId = tenant()->id;
        $filename = uniqid() . '_' . $file['name'];
        $env = app()->environment();
        $url = S3Service::uploadFile($decodedData, "{$env}/tenant_{$tenantId}/attachments/{$filename}");
        return json_encode([
            'name' => $file['name'],
            'type' => $file['type'],
            'size' => $file['size'],
            'content' => $url,
        ]);
    }

    /**
     * @param $string
     * @return bool
     */
    public static function isBase64($string): bool
    {
        // Strip out data URI schema if present (common with base64 encoded images)
        if (strpos($string, ';base64,') !== false) {
            $string = explode(';base64,', $string)[1];
        }

        // Remove all whitespace from the string to ensure accurate regex checking
        $string = preg_replace('/\s+/', '', $string);

        // Check if the string could be base64 encoded
        if (preg_match('/^[a-zA-Z0-9\/\+\=]+$/', $string)) {
            $decoded = base64_decode($string, true);
            // Check if decoding was successful
            if ($decoded !== false) {
                // Encoding and then decoding should match the original cleaned string
                return base64_encode($decoded) === $string;
            }
        }
        return false;
    }

    /**
     * @param $node
     * @return void
     */
    public static function deleteRecursively($node): void
    {
        $node->children()->get()->each(function ($child) {
            self::deleteRecursively($child);
        });

        S3Service::removeFile(json_decode($node->image));
        $node->delete();
    }
}
