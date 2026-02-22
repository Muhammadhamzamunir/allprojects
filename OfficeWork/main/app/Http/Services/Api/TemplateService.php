<?php

namespace App\Http\Services\Api;

use App\Http\Services\Vendor\S3Service;
use App\Models\Api\Template;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HigherOrderWhenProxy;
use App\Models\Api\CustomForm;

class TemplateService
{
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return Template::query();
    }

    /**
     * @return TemplateService
     */
    public static function query(): TemplateService
    {
        return new self();
    }


    /**
     * @param $data
     * @return array|Builder[]|Collection|HigherOrderWhenProxy[]
     */
    public static function get($data): Collection|array
    {
        return self::build()->when(isset($data['type']), function ($query) use ($data) {
                $query->where('type', $data['type']);
            })->when(!empty($data['metadata']), function ($query) use ($data) {
                foreach ($data['metadata'] as $key => $value) {
                    $query->whereJsonContains("metadata->$key", $value);
                }
            })->get();
    }

    /**
     * @param $data
     * @return mixed
     */
    public static function create($data): mixed
    {
        DB::transaction(function () use ($data, &$template) {
            $template = self::build()->create($data);
        });

        return $template->refresh();
    }

    /**
     * @param $data
     * @param $template
     * @return mixed
     */
    public static function update($data, $template): mixed
    {
        DB::transaction(function () use ($data, $template) {
            $html = $data['html'] ?? '';
            $type = $data['type'];
            $tenantId = tenant()->id;
            $env = app()->environment();
            $oldImageUrls = self::extractImageUrls($type, $template->html ?? '');
            $processedHtml = self::processBase64Images($type, $html, $tenantId, $env);
            $newImageUrls = self::extractImageUrls($type, $processedHtml);
            self::deleteUnusedImages($oldImageUrls, $newImageUrls);
            $data['html'] = $processedHtml;
            $template->update($data);

            foreach ($template->messageNotifications as $messageNotification){
                MessageNotificationService::syncEntityEventMapping($messageNotification);
            }
        });

        return $template->refresh();
    }

    /**
     * @param Template $template
     * @return void
     */
    public static function delete(Template $template): void
    {
        DB::transaction(function () use ($template) {
            $type = $template->type;
            $html = $template->html;
            $imageUrls = self::extractImageUrls($type, $html ?? '');
            foreach ($imageUrls as $url) {
                $path = ltrim(parse_url($url, PHP_URL_PATH), '/');
                if (Storage::disk('s3')->exists($path)) {
                    Storage::disk('s3')->delete($path);
                }
            }
            $template->delete();
        });
    }

    /**
     * @param $html
     * @return array
     */
    private static function extractImageUrls(string $type, string $html): array
    {
        $urls = [];
        if ($type === 'notification') {
            preg_match_all('/!\[[^\]]*]\(\s*([^)\s]+)\s*\)/i', $html, $matches);
        } else {
            preg_match_all('/<img[^>]+src=["\']([^"\']+)["\']/i', $html, $matches);
        }

        if (!empty($matches[1])) {
            $urls = $matches[1];
        }
        return array_filter($urls, function ($url) {
            return !str_starts_with($url, 'data:image/');
        });
    }

    /**
     * @param string $html
     * @param string $tenantId
     * @param string $env
     * @return string
     */
    private static function processBase64Images(string $type, string $html, string $tenantId, string $env): string
    {
        $regex = $type === 'notification'
            ? '/!\[[^\]]*]\(\s*(data:image\/([^;]+);base64,([^)\s]+))\s*\)/i'
            : '/<img[^>]+src=["\'](data:image\/([^;]+);base64,([^"\'>\s]+))["\']/i';

        return preg_replace_callback($regex, function ($match) use ($tenantId, $env, $type) {
            $base64Data = $match[3];
            $extension = $match[2];
            $imageData = base64_decode($base64Data);
            $filename = 'template_' . uniqid() . '.' . $extension;

            $url = S3Service::uploadFile($imageData, "{$env}/tenant_{$tenantId}/templates/{$filename}");

            if ($type === 'notification') {
                return str_replace($match[1], $url, $match[0]);
            } else {
                return str_replace($match[1], $url, $match[0]);
            }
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

    /**
     * @param $data
     * @return string
     * @throws \Exception
     */
    public static function replaceVariables($data): string
    {
        $html = $data['html'] ?? '';
        $tenant = tenant();
        $workorder = null;
        $customer = null;
        $fault_item = null;
        $quote = null;
        $customerQuote = null;
        $invoice = null;

        switch ($data['entity']) {
            case 'workorder':
                $workorder = WorkOrderService::build()->find($data['entity_id']);
                abort_if(!$workorder, 404, 'Workorder not found');

                $client = $workorder->lead->client->clientable;
                $fault_item = $workorder->faultItems->first();
                $quote = $fault_item->quote;
                return replaceVariables($html, $tenant, $workorder, $client, $fault_item, $quote, $customerQuote, $invoice);
            default:
                throw new \Exception('Invalid entity type');

        }

    }
    
    /**
     * @return array
     */
    public static function getVariables(): array
    {
        $templateVariables = config('template_variables');

        $formFields = CustomForm::all();

        $dynamicGroups = [];

        foreach ($formFields as $formField) {
            $attributes = json_decode($formField->dynamic_attributes ?? '{}');

            if (!is_object($attributes)) {
                continue;
            }

            foreach ($attributes as $section => $fields) {
                if (!is_array($fields)) {
                    continue;
                }

                foreach ($fields as $field) {
                    if (!empty($field->print_label)) {
                        $dynamicGroups[$section][] = $field->print_label;
                    }
                }
            }
        }

       
        $sectionToGroupMap = [
            'assets' => 'Asset / Service',
            'order_details' => 'Work Order',
            'customer' => 'Customer',
            'assets_other_information' => 'Asset / Service',
        ];

        foreach ($templateVariables as &$group) {
            $groupKey = strtolower($group['group_name']);

            foreach ($sectionToGroupMap as $section => $mappedGroupName) {
                if (strtolower($mappedGroupName) === $groupKey && !empty($dynamicGroups[$section])) {
                    $group['placeholders'] = array_values(array_unique(array_merge(
                        $group['placeholders'],
                        $dynamicGroups[$section]
                    )));
                }
            }
        }

        return $templateVariables;
    }
}
