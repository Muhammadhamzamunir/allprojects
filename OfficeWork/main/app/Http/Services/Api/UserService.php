<?php

namespace App\Http\Services\Api;

use App\Http\Services\Vendor\S3Service;
use App\Models\Admin\User;
use App\Models\Api\Client;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

class UserService
{
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return User::query();
    }

    /**
     * @return Collection|array
     */
    public static function get($request): Collection|array
    {
        $with = json_decode($request->input('with'));
        return self::build()->whereHas('business_branch_users', function ($query){
            $query->where('business_branch_id', request()->branch);
        })->with($with)->get();
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public static function create(Request $request): mixed
    {
        DB::transaction(function () use ($request, &$user) {
            $userData = $request->except('role');
            if (!isset($userData['joining_date'])) {
                $userData['joining_date'] = now()->toDateString();
            }
            $userData['password'] = 'Pa$$w0rd!';
            $userData['pin'] = 2213;
            $user = self::build()->create($userData);

            if ($request->has('role')) {
                $role = $request->input('role');
                $existing_role = Role::where('name', $role)->first();
                $user->assignRole( $existing_role);
            }
            $branches = collect($request->business_branches)->pluck('id')->toArray();
            $user->business_branch_users()->attach($branches);

            ClientService::build()->create([
                'type'             => 'employee',
                'clientable_id'    => $user->id,
                'clientable_type'  => $user->getMorphClass(),
                'client_business_id' => null,
            ]);
        });

        return $user->refresh();
    }


    /**
     * @param Request $request
     * @param $user
     * @return mixed
     */
    public static function update(Request $request, $user): mixed
    {
       DB::transaction(function () use ($request, $user) {
            if ($request->input('image')) {
              $request->merge(['image' => self::handleImage($request->input('image'), $user)]);
            }elseif ($user->image) {
              self::removeFile($user->image);
            }

            $userData = $request->except(['role', 'id', 'userPassword', 'userPin']);
            $user->update($userData);
            if ($request->has('role')) {
                $role = $request->input('role');
                if (!$user->hasRole($role)) {
                    $user->roles()->detach();
                    $existing_role = Role::where('name', $role)->first();
                    $user->assignRole( $existing_role);
                }
            }

            if($request->input('business_branches')){
                $branches = collect($request->business_branches)->pluck('id')->toArray();
                $user->business_branch_users()->sync($branches);
            }
        });

        $user->load(['roles', 'business_branch_users']);

        return $user->refresh();
    }

    /**
     * @param $id
     * @return JsonResponse|void
     */
    public static function destroy($id)
    {
        $user = self::build()->find($id);
        if($user) {
            $user->roles()->detach();
            $user->delete();
            return response()->json(['success' => true, 'message' => 'User deleted successfully.'], 200);
        }
    }

    protected static function handleImage($file, $user = null)
    {
        if (is_null($file)) {
            if (!is_null($user) && !is_null($user->image)) {
                self::removeFile($user->image);
            }
            return null;
        }

        if (!self::isBase64($file['content'])) {
            return $file;
        }

        if (!is_null($user) && !is_null($user->image)) {
            self::removeFile($user->image);
        }

        $fileData = $file['content'];
        $fileData = substr($fileData, strpos($fileData, ",") + 1);
        $decodedData = base64_decode($fileData);

        $tenantId = tenant()->id;
        $filename = uniqid() . '_' . $file['name'];
        $env = app()->environment();
        $url = S3Service::uploadFile($decodedData, "{$env}/tenant_{$tenantId}/attachments/{$filename}");

        return [
            'name' => $file['name'],
            'type' => $file['type'],
            'size' => $file['size'],
            'content' => $url,
        ];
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
     * @param $imageData
     * @return void
     */
    private static function removeFile($imageData): void
    {

        if (!empty($imageData->content)) {
            $urlPath = parse_url($imageData->content, PHP_URL_PATH);
            $relativePath = ltrim($urlPath, '/');

            // Delete the file from the S3 disk if it exists
            if (Storage::disk('s3')->exists($relativePath)) {
                Storage::disk('s3')->delete($relativePath);
            }
//            $filePath = public_path($urlPath);
//            if (File::exists($filePath)) {
//                File::delete($filePath);
//            }
        }
    }
}
