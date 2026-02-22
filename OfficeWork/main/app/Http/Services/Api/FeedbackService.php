<?php

namespace App\Http\Services\Api;

use App\Http\Services\Vendor\S3Service;
use App\Models\Admin\Feedback;
use App\Models\Admin\Vote;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class FeedbackService
{
    public static int $COUNT = 10;
    /**
     * @return Builder
     */
    public static function query(): Builder
    {
        return Feedback::query();
    }



    public static function get($request): array
    {
        $base = self::query()
            ->whereNull('parent_id')
            ->when($request->filled('type'),   fn($q) => $q->where('type', $request->input('type')))
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->input('status')));

        $filteredSub = (clone $base)->select('id', 'type', 'status');

        $typeCounts = DB::query()
            ->fromSub($filteredSub, 'f')
            ->selectRaw('type, COUNT(*) as count')
            ->groupBy('type')
            ->pluck('count', 'type')
            ->toArray();

        $statusCounts = DB::query()
            ->fromSub($filteredSub, 'f')
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $data = (clone $base)
            ->with('replies')
            ->latest()
            ->cursorPaginate(10);

        $totalFiltered = (clone $base)->count();

        return [
            'data'     => $data,
            'types'    => $typeCounts,
            'statuses' => $statusCounts,
            'total'    => $totalFiltered,
        ];
    }

    /**
     * @return array{types: \Illuminate\Support\Collection, statuses: \Illuminate\Support\Collection}
     */
    public static function getStats($feedbacks): array
    {
        $typeKeys = ['bug', 'suggestion', 'feedback'];
        $statusKeys = ['submitted', 'planned', 'under review', 'in development', 'delivered'];

        $types = Feedback::query()
            ->whereNull('parent_id')
            ->selectRaw('type, COUNT(*) as count')
            ->groupBy('type')
            ->pluck('count', 'type')
            ->toArray();

        $statuses = Feedback::query()
            ->whereNull('parent_id')
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        return [
            'types' => collect($typeKeys)->mapWithKeys(fn($key) => [$key => $types[$key] ?? 0]),
            'statuses' => collect($statusKeys)->mapWithKeys(fn($key) => [$key => $statuses[$key] ?? 0]),
        ];
    }

    /**
     * @param $data
     * @return mixed
     */
    public static function create($data): mixed
    {
        DB::transaction(function () use ( $data, &$feedback) {
            $tenantId = tenant()->id;
            $env = app()->environment();
            if (isset($data['comment']) && is_array($data['comment'])) {
                $data['comment'] = json_encode($data['comment']);
            }
            if (isset($data['comment']) && is_string($data['comment'])) {
                $data['comment'] = self::processBase64Images($data['comment'], $tenantId, $env);
            }
            $data['tenant_id'] = tenant()->id;
            $feedback = self::query()->create($data);
        });

        return $feedback;
    }

    /**
     * @param $request
     * @param $feedback
     * @return mixed
     */
    public static function vote($request , $feedback): mixed
    {
        DB::transaction(function () use ($request) {
            $existingVote = Vote::where('votable_id', $request['votable_id'])
                ->where('user_id', $request['user_id'])
                ->first();

            if ($existingVote) {
                if ($existingVote->is_upvote && !$request['is_upvote']) {
                    $existingVote->update(['is_upvote' => false]);
                }
                elseif (!$existingVote->is_upvote && $request['is_upvote']) {
                    $existingVote->update(['is_upvote' => true]);
                }

            } else {
                Vote::create([
                    'votable_type' => 'App\Models\Admin\Feedback',
                    'votable_id' => $request['votable_id'],
                    'user_id' => $request['user_id'],
                    'is_upvote' => $request['is_upvote'],
                    'user_type' => $request['user_type'],
                    'tenant_id' => tenant()->id
                ]);
            }
        });

        return $feedback->fresh()->load('replies');
    }

    public static function update($data , $feedback): mixed
    {
        DB::transaction(function () use ($data,$feedback) {
            $tenantId = tenant()->id;
            $env = app()->environment();
            $oldImageUrls = self::extractImageUrls($feedback->comment);
            $data['comment'] = self::processBase64Images($data['comment'], $tenantId, $env);
            $newImageUrls = self::extractImageUrls($data['comment']);
            self::deleteUnusedImages($oldImageUrls, $newImageUrls);

            $feedback->update($data);
        });

        return $feedback->refresh();
    }

    /**
     * @param Feedback $feedback
     * @return void
     */
    public static function delete(Feedback $feedback): void
    {
        DB::transaction(function () use ($feedback) {
            $html = $feedback->comment ?? '';
            $imageUrls = self::extractImageUrls($html);

            foreach ($imageUrls as $url) {
                $path = ltrim(parse_url($url, PHP_URL_PATH), '/');
                if (Storage::disk('s3')->exists($path)) {
                    Storage::disk('s3')->delete($path);
                }
            }
            $feedback->delete();
        });
    }

    /**
     * @param $html
     * @return array
     */
    private static function extractImageUrls($html): array
    {
        preg_match_all('/<img[^>]+src="([^">]+)"/i', $html, $matches);
        return $matches[1] ?? [];
    }

    /**
     * @param string $html
     * @param string $tenantId
     * @param string $env
     * @return string
     */
    private static function processBase64Images(string $html, string $tenantId, string $env): string
    {
        return preg_replace_callback('/<img[^>]+src="data:image\/([^;]+);base64,([^">]+)"/i', function ($match) use ($tenantId, $env) {
            $extension = $match[1];
            $base64Data = $match[2];

            $imageData = base64_decode($base64Data);
            $filename = 'template_' . uniqid() . '.' . $extension;

            $url = S3Service::uploadFile($imageData, "{$env}/tenant_{$tenantId}/feedbacks/{$filename}");
            return str_replace($match[0], '<img src="' . $url . '"', $match[0]);
        }, $html);
    }

    /**
     * @param array $oldUrls
     * @param array $newUrls
     * @return void
     */
    private static function deleteUnusedImages(array $oldUrls, array $newUrls): void
    {
        $unused = array_diff($oldUrls, $newUrls);

        foreach ($unused as $url) {
            $path = ltrim(parse_url($url, PHP_URL_PATH), '/');
            if (Storage::disk('s3')->exists($path)) {
                Storage::disk('s3')->delete($path);
            }
        }
    }
}
