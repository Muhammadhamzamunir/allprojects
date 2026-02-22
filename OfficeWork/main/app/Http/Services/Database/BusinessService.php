<?php

namespace App\Http\Services\Database;

use App\Http\Services\Vendor\S3Service;
use App\Models\Admin\Business;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class BusinessService
{
    /**
     * @return Business
     */
    public static function query(): Business
    {
        return new Business();
    }


    /**
     * @return BusinessService
     */
    public static function build(): BusinessService
    {
        return new self();
    }

    /**
     * @return mixed
     */
    public function getBusinesses(): mixed
    {
       return $this->query()->get();
    }

    /**
     * @param $data
     * @return mixed
     */
    public function createBusiness($data): mixed
    {
        DB::transaction(function() use ($data, &$business)  {
            $business = self::query()->create(['name' => $data['business_name']]);
        });
        return $business->refresh();
    }

    /**
     * @param $request
     * @param $business
     * @return mixed
     */
    public function updateBusiness($request, $business): mixed
    {
        $business = BusinessService::query()->where('id', $business)->first();
        return DB::transaction(function() use ($request, $business) {
            if ($request->input('logo')) {
                $request->merge(['logo' => self::handleImage($request->input('logo'), $business)]);
            }elseif ($business->logo) {
                self::removeFile(json_decode($business->logo));
            }
            $business->update($request->all());

            if ($business->wasChanged(['name'])) {
                tenant()->update(['business_name' => $business->name]);
            }

            if ($business->wasChanged(['email'])) {
                tenant()->update(['email' => $business->email]);
            }
            return $business->refresh();
        });
    }

    /**
     * @param $id
     * @return void
     */
    public function deleteBusiness($id): void
    {
        DB::transaction( function () use ($id){
            $this->query()->find($id)->delete();
        });
    }


    /**
     * @param $file
     * @param $business
     * @return bool|string|null
     */
    protected static function handleImage($file, $business = null): bool|string|null
    {
        if(is_null($file)){
            if(!is_null($business) && !is_null($business->logo)){
                self::removeFile(json_decode($business->logo));
            }
            return null;
        }

        if(!self::isBase64($file['content'])){
            return json_encode($file);
        }

        if(!is_null($business) &&!is_null($business->logo)){
            self::removeFile(json_decode($business->logo));
        }

        $fileData = $file['content'];
        $fileData = substr($fileData, strpos($fileData, ",") + 1);
        $decodedData = base64_decode($fileData);

        $tenantId = tenant()->id;
        $filename = uniqid() . '_' . $file['name'];

//        $relativePath = "tenant_{$tenantId}/business/{$filename}";
        $env = app()->environment();
        $url = S3Service::uploadFile($decodedData, "{$env}/tenant_{$tenantId}/attachments/{$filename}");
//        Storage::disk('tenant')->put($relativePath, $decodedData);
//
//        $url = request()->getSchemeAndHttpHost() . "/storage/tenants/".$relativePath;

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
     * @param $imageData
     * @return void
     */
    private static function removeFile($imageData): void
    {
        if (!empty($imageData->content)) {
            $urlPath = parse_url($imageData->content, PHP_URL_PATH);

            $filePath = public_path($urlPath);
            $relativePath = ltrim($urlPath, '/');

            // Delete the file from the S3 disk if it exists
            if (Storage::disk('s3')->exists($relativePath)) {
                Storage::disk('s3')->delete($relativePath);
            }
//            if (File::exists($filePath)) {
//                File::delete($filePath);
//            }
        }
    }
}
