<?php

use App\Http\Services\Database\BusinessBranchService;
use App\Http\Services\Database\BusinessService;
use App\Models\Api\Payroll;
use App\Models\Api\Registry;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
if (!function_exists('tenant')) {
    /**
     * Retrieve the current tenant instance.
     *
     * @return mixed
     */
    function tenant() {
        return app('tenant');
    }
}

if (! function_exists('branch')) {

    /**
     * @return mixed
     */
    function branch()
    {
       return \App\Models\Admin\BusinessBranch::find(request()->branch);
    }
}

if (! function_exists('business')) {

    /**
     * @return mixed
     */
    function business(): mixed
    {
        return tenant()->business;
    }
}

if (! function_exists('phase_url')) {

    /**
     * @param $ticket
     * @return string|void
     */
    function phase_url($ticket)
    {
        switch ($ticket->sub_status){
            case  'work_request':
                if ($ticket?->work_request->first()){
                    return route('requests.edit', $ticket?->work_request->first()?->id);
                }
                break;
            case 'checkin':
                return route('checkin.edit', $ticket?->checkin->first()?->id);
            case  'diagnostics':
                return route('diagnostics.edit', $ticket?->diagnostics->first()?->id);
            case  'customer_quote':
                return route('quote.edit', $ticket?->customer_quote->first()?->id);
            case  'work_order':
                return route('work-order.edit', $ticket?->work_order->first()?->id);
            case  'invoice':
                return route('invoice.edit', $ticket?->invoice->first()?->id);
            case  'checkout':
                return route('checkout.start', $ticket);
        }
    }
}

if (! function_exists('text_color')) {

    /**
     * @param $status
     * @return string
     */
    function text_color($status): string
    {
        switch(strtolower($status)){
            case "open": case "in progress": case "ordered": case "on hold": case "diagnostics in progress":  case "unscheduled":
            return 'info';
            case "cancelled": case "rejected": case "overdue": case "partially received": case "partially paid": case "pending": case 'out of stock': case 'special order': case 'Misc':case "high" : case "waiting for parts" : case "bad debt" :
            return 'danger';
            case "stop": case 'low stock': case 'requires diagnostics': case 'awaiting approval': case "ready": case "awaiting payment":  case "medium": case "received":
            return 'warning';
            case "completed": case 'in stock': case 'approved': case 'paid': case 'scheduled': case 'low': case 'finished': case 'closed':
            return 'success';
            default:
                return 'secondary';
        }
    }
}



if (! function_exists('delivery_status')) {
    /**
     * @param $ticket
     * @param $delivery_completed
     * @return string
     */
    function delivery_status($ticket, $delivery_completed=false): string
    {
        $checkout = $ticket?->checkout()->first();
        $work_order = $ticket?->work_order()->first();
        if ($checkout?->status == 'completed'){
            $delivery_completed = true;
        }
        if(isset($checkout) && $checkout->delivery){
            if($checkout?->delivery == 'none'){
                return 'none';
            }else if($checkout?->delivery == 'shipping' && $checkout?->courier_type != 'none' && !is_null($work_order)){
                return $delivery_completed ? 'Shipped' : ucwords($checkout?->delivery).' ('.ucwords($checkout?->courier_type).')';
            }else{
                return  $delivery_completed ? 'Picked Up' : ucwords($checkout?->delivery);
            }
        }else{
            return 'none';
        }
    }
}
if (! function_exists('business_setting')) {
    /**
     * @param $setting
     * @return string|null
     */
    function business_setting($setting): ?string
    {
        $business_settings = \App\Models\Admin\BusinessSettings::firstOrFail();
        $value = $business_settings->{$setting};
        if($setting === "currency"){
           return match ($value) {
                'EUR' => '€',
                'GBP' => '£',
                'AED' => 'د.إ',
                'JPY' => '¥',
                default => '$',
            };
        }
        return $value;
    }
}

if (!function_exists('formatCurrency')) {
    /**
     * @param float|string $value
     * @return string
     */
    function formatCurrency($value): string
    {
        $value = (float)$value; // Ensure float input
        $currency = business_setting('currency') ?: '$'; // Default to '$' if not set
        $formatted = formatNumber(abs($value)); // Format the absolute value
        return $value < 0 ? '-' . $currency . $formatted : $currency . $formatted;
    }
}

if (!function_exists('convertToPhpDateFormat')) {
    /**
     * Convert common date format notation to PHP date format
     * @param string $format
     * @return string
     */
    function convertToPhpDateFormat($format): string
    {
        $replacements = [
            'yyyy' => 'Y',  
            'yy' => 'Y',    
            'MM' => 'm',    
            'M' => 'n',     
            'dd' => 'd',   
            'd' => 'j',     
        ];

        foreach ($replacements as $search => $replace) {
            $format = str_replace($search, $replace, $format);
        }

        return $format;
    }
}

if (!function_exists('formatDate')) {
    /**
     * @param string $date
     * @return string
     */
    function formatDate($date): string
    {
        $dateFormat = business_setting('date_format') ?? 'd/m/Y';
        $phpFormat = convertToPhpDateFormat($dateFormat);
        return Carbon::parse($date)->format($phpFormat);
    }
}

if (!function_exists('formatNumber')) {
    /**
     * @param float|string $value
     * @return string
     */
    function formatNumber($value): string
    {
        $value = (float)$value; // Ensure float input
        $priceFormat = (int)business_setting('price_format') ?: 2; // Default to 2 decimal places
        $roundingMode = business_setting('price_rounding');

        // Apply rounding if specified
        if ($roundingMode === 'ceil' || $roundingMode === 'floor') {
            $scale = pow(10, $priceFormat);
            $value = $roundingMode === 'ceil' ? ceil($value * $scale) / $scale : floor($value * $scale) / $scale;
        }

        // Format to string with specified decimal places
        return number_format($value, $priceFormat, '.', '');
    }
}

if (! function_exists('calculateTax')) {
    /**
     * @param $price
     * @param $taxes
     * @param $taxclass
     * @return float
     */
    function calculateTax($price, $taxes, $taxclass = null): float
    {
        $calculated_tax = 0;
        foreach ($taxes as $tax){
            $tax_type = $tax->type;
            $tax_amount = (float)$tax->amount;

            if(!is_null($taxclass)){
               $tax_class =  $tax->tax_class->where('name', $taxclass->name)->first();
               $tax_amount = $tax_class?->pivot?->rate ?? 0.0;
            }

            if($tax_type === '%'){
                $calculated_tax +=  ((float)$price * ($tax_amount/100));
            }

            if($tax_type === '$'){
                $calculated_tax +=  $tax_amount;
            }
        }

        return (float)$calculated_tax;
    }
}

if (! function_exists('timeToSeconds')) {
    /**
     * @param $time
     * @return float|int
     */
    function timeToSeconds($time): float|int
    {
        sscanf($time, "%d:%d:%d", $hours, $minutes, $seconds);
        return $hours * 3600 + $minutes * 60 + $seconds;
    }
}

if (! function_exists('secondsToTime')) {
    /**
     * @param $seconds
     * @return string
     */
    function secondsToTime($seconds): string
    {
        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $seconds = $seconds % 60;
        return sprintf("%02d:%02d:%02d", $hours, $minutes, $seconds);
    }
}

if (! function_exists('calculateCommission')) {

    /**
     * @param $total
     * @param $allowedCommission
     * @param array $context
     * @return float|int|mixed
     */
    function calculateCommission($total, $allowedCommission, array $context = []): mixed
    {
        if (is_null($allowedCommission)) {
            return 0;
        }

        $metadata = $allowedCommission->metadata ?? [];
        if ($metadata instanceof \Illuminate\Contracts\Support\Arrayable) {
            $metadata = $metadata->toArray();
        }

        if (!is_array($metadata)) {
            $metadata = (array) $metadata;
        }

        $conditionType = $metadata['condition_type'] ?? 'amount';
        $isProfitBased = $conditionType === 'profit';

        $conditions = [];
        if (isset($metadata['conditions']) && is_array($metadata['conditions'])) {
            foreach ($metadata['conditions'] as $condition) {
                if (!is_array($condition)) {
                    continue;
                }

                $value = $condition['value'] ?? null;
                if ($value === null || $value === '') {
                    continue;
                }

                $operator = $condition['operator'] ?? '>=';

                $conditions[] = [
                    'operator' => $operator,
                    'value' => (float) $value,
                ];
            }
        }

        $totalValue = is_numeric($total) ? (float) $total : 0.0;

        $profitValue = null;
        if (array_key_exists('profit', $context) && is_numeric($context['profit'])) {
            $profitValue = (float) $context['profit'];
        }

        $comparisonValue = $isProfitBased ? $profitValue : $totalValue;

        if (!empty($conditions)) {
            if (!is_numeric($comparisonValue)) {
                return 0;
            }

            foreach ($conditions as $condition) {
                $conditionValue = (float) $condition['value'];
                $operator = $condition['operator'];
                $matches = match ($operator) {
                    '>=' => $comparisonValue >= $conditionValue,
                    '<=' => $comparisonValue <= $conditionValue,
                    '>' => $comparisonValue > $conditionValue,
                    '<' => $comparisonValue < $conditionValue,
                    '=' => abs($comparisonValue - $conditionValue) < 0.00001,
                    default => false,
                };

                if (!$matches) {
                    return 0;
                }
            }
        }

        $amount = (float) ($allowedCommission->amount ?? 0);

        return match ($allowedCommission->type) {
            '$' => $amount,
            '%' => (function () use ($isProfitBased, $profitValue, $totalValue, $amount) {
                if ($isProfitBased) {
                    if (!is_numeric($profitValue)) {
                        return 0;
                    }

                    return $profitValue * ($amount / 100);
                }

                return $totalValue * ($amount / 100);
            })(),
            default => 0,
        };
    }
}

if (! function_exists('getDynamicVariableValue')) {
    function getDynamicVariableValue($key, $dynamic_attributes, $fault_item): string
    {
        if (empty($dynamic_attributes) || !is_array($dynamic_attributes)) {
            return '';
        }

        // Define section mapping - maps the prefix in the key to the dynamic_attributes section
        $sectionMapping = [
            'Order Details' => 'order_details',
            'Assets' => 'assets',
            'Customer' => 'customer',
            'Assets Other Information' => 'assets_other_information',
        ];

        // Try to find matching section prefix in the key
        foreach ($sectionMapping as $prefix => $section) {
            // Check if key starts with the prefix
            if (str_starts_with($key, $prefix)) {
                // Extract the field name by removing the prefix and trimming spaces
                $fieldName = trim(substr($key, strlen($prefix)));
                
                // Check if the section exists in dynamic_attributes
                if (isset($dynamic_attributes[$section]) && is_array($dynamic_attributes[$section])) {
                    // Look for the field in the section
                    if (isset($dynamic_attributes[$section][$fieldName])) {
                        $fieldValue = $dynamic_attributes[$section][$fieldName];
                        if (is_array($fieldValue)) {
                            // Handle array values (like multi-select fields)
                            return implode(', ', array_filter($fieldValue));
                        }
                        return (string) $fieldValue;
                    }
                }
                
                // If we found a matching prefix but no value, return empty string
                return '';
            }
        }

        // Fallback: Search through all sections in dynamic_attributes without prefix matching
        foreach ($dynamic_attributes as $section => $fields) {
            if (!is_array($fields)) {
                continue;
            }

            foreach ($fields as $fieldKey => $fieldValue) {
                // Check if this field matches our key
                if ($fieldKey === $key) {
                    if (is_array($fieldValue)) {
                        // Handle array values (like multi-select fields)
                        return implode(', ', array_filter($fieldValue));
                    }
                    return (string) $fieldValue;
                }
            }
        }

        // If not found in dynamic_attributes, try to get from fault_item properties
        if ($fault_item && property_exists($fault_item, $key)) {
            return (string) $fault_item->$key;
        }

        return '';
    }
}

if (! function_exists('replaceVariables')) {
    function replaceVariables($html, $tenant, $workorder, $customer, $fault_item, $quote, $customerQuote = null, $invoice = null): string
    {
        $business = $tenant->business;
        $dynamic_attributes = $fault_item?->dynamic_attributes ?? null;
        
        // Get dynamic variable keys from TemplateService
        $templateVariables = \App\Http\Services\Api\TemplateService::getVariables();
        $allVariableKeys = [];
        
        // Extract all placeholder keys from template variables
        foreach ($templateVariables as $group) {
            foreach ($group['placeholders'] as $placeholder) {
                // Remove curly braces to get the key
                $key = trim($placeholder, '{}');
                $allVariableKeys[] = $key;
            }
        }
        
        // Find only the variables that are actually used in the HTML template
        $variableKeys = [];
        foreach ($allVariableKeys as $key) {
            if (str_contains($html, '{' . $key . '}')) {
                $variableKeys[] = $key;
            }
        }
        
        // Create base variables array with only the keys found in HTML
        $variables = [];
        
        // Check if any item-related keys exist and build Items array once
        $itemKeys = ['Item Name', 'Item Qty', 'Item Unit Price', 'Item Amount', 'Warranty'];
        $hasItemKeys = !empty(array_intersect($itemKeys, $allVariableKeys));
        
        if ($hasItemKeys && $quote && $quote->quoteItems) {
            $variables['Items'] = collect($quote->quoteItems)->map(function ($item) {
                return [
                    'Item Name' => $item->name,
                    'Item Qty' => $item->quantity,
                    'Item Unit Price' => formatCurrency($item->subtotal / $item->quantity ?? 0),
                    'Item Amount' => formatCurrency($item->subtotal ?? 0),
                    'Warranty' => calculateWarranty($item),
                    'children' => $item->children->map(function ($child) {
                        return [
                            'Item Name' => $child->name,
                            'Item Qty' => $child->quantity,
                            'Item Unit Price' => formatCurrency($child->subtotal / $child->quantity ?? 0),
                            'Item Amount' => formatCurrency($child->subtotal ?? 0),
                            'Warranty' => calculateWarranty($child),
                        ];
                    })->toArray(),
                ];
            })->toArray();
        }
       
        // Map each key to its corresponding value
        foreach ($allVariableKeys as $key) {
            switch ($key) {
                case 'Quote Number':
                    $variables[$key] = $quote?->uid ?? '';
                    break;
                case 'Issue Date':
                    $variables[$key] = $quote?->created_at ? $quote->created_at->format('M d Y, H:i') : '';
                    break;
                case 'Due Date':
                    $variables[$key] = $quote?->due_date ? $quote->due_date->format('Y-m-d') : '';
                    break;
                case 'Customer Type':
                    $variables[$key] = ucfirst($customer->type ?? '');
                    break;
                case 'Customer Business Name':
                    $variables[$key] = $customer->business_name ?? '';
                    break;
                case 'Customer Name':
                    $variables[$key] = $customer->full_name ?? '';
                    break;
                case 'Customer Email':
                    $variables[$key] = $customer->email ?? '';
                    break;
                case 'Customer Phone':
                    $variables[$key] = $customer->phone ?? '';
                    break;
                case 'Customer Address':
                    $variables[$key] = ($customer?->address ? $customer?->address . ' ' . ($customer->city ?? '') . ' ' . ($customer->state ?? '') . ' ' . ($customer->country ?? '') . ' ' . ($customer->post_code ?? '') : '');
                    break;
                case 'Business Name':
                    $variables[$key] = $business->name ?? '';
                    break;
                case 'Business Email':
                    $variables[$key] = $business->email ?? '';
                    break;
                case 'Business Phone':
                    $variables[$key] = $business->phone ?? '';
                    break;
                case 'Business Address':
                    $variables[$key] = ($business?->address ? $business?->address . ' ' . ($business?->city ?? '') . ' ' . ($business->state ?? '') . ' ' . ($business->country ?? '') . ' ' . ($business->post_code ?? '') : '');
                    break;
                case 'Workorder Number':
                    $variables[$key] = $workorder->uid ?? '';
                    break;
                case 'Barcode':
                case 'Barcode Number':
                    $variables[$key] = $workorder->barcode_number ?? '';
                    break;
                case 'QR Code':
                    $variables[$key] = $quote ? url($business->application_key . '/tracker/' . $quote->id) : '';
                    break;
                case 'Asset Name':
                    $breadcrumbs = $fault_item?->registry_breadcrumbs;
                    if ($breadcrumbs) {
                        // Handle ResourceCollection by accessing the collection property
                        $collection = $breadcrumbs->collection ?? $breadcrumbs;
                        $names = $collection->map(function($item) {
                            // Handle RegistryResource or plain model
                            return $item->resource->name ?? $item->name ?? '';
                        })->filter()->implode(' ');
                        $variables[$key] = $names;
                    } else {
                        $variables[$key] = '';
                    }
                    break;                    
                case 'Asset Serial Number':
                    $variables[$key] = $fault_item?->serial_number ?? '';
                    break;
                case 'Assets Location':
                    $variables[$key] = (!empty($dynamic_attributes['assets']['Location']) ? implode(', ', array_filter(array_map(fn($location) => findCatalog('Location', 'assets', $location), $dynamic_attributes['assets']['Location']))) : '');
                    break;
                case 'Assets Issues':
                    $variables[$key] = (!empty($dynamic_attributes['assets']['Issues']) ? implode(', ', array_filter(array_map(fn($issue) => findCatalog('Issues', 'assets', $issue), $dynamic_attributes['assets']['Issues']))) : '');
                    break;
                case 'Assets Service Detail':
                    $variables[$key] = (!empty($dynamic_attributes['assets']['Service Detail']) ? implode(', ', array_filter(array_map(fn($issue) => findCatalog('Service Detail', 'services', $issue), $dynamic_attributes['assets']['Service Detail']))) : '');
                    break;
                // Item-related keys are handled by the Items array built before the loop
                case 'Item Name':
                case 'Item Qty':
                case 'Item Unit Price':
                case 'Item Amount':
                case 'Warranty':
                    // These are handled as part of the Items array, skip individual processing
                    break;
                case 'Tax Name':
                    // Tax name from the first item's tax (if exists)
                    $firstItem = $quote?->quoteItems?->first();
                    $taxData = $firstItem ? json_decode($firstItem->tax) : null;
                    $variables[$key] = $taxData->tax_name ?? '';
                    break;
                case 'Tax Amount':
                    // Tax amount from the first item (if exists)
                    $firstItem = $quote?->quoteItems?->first();
                    $taxData = $firstItem ? json_decode($firstItem->tax) : null;
                    $variables[$key] = formatCurrency($taxData->tax_amount ?? 0);
                    break;
                case 'Total Tax':
                    $variables[$key] = formatCurrency($quote->tax ?? 0);
                    break;
                case 'Discount Amount':
                    // Discount amount from the first item (if exists)
                    $firstItem = $quote?->quoteItems?->first();
                    $discountData = $firstItem ? json_decode($firstItem->discount) : null;
                    $variables[$key] = formatCurrency($discountData->discount_amount ?? 0);
                    break;
                case 'Total Discount':
                    $variables[$key] = formatCurrency($quote->discount ?? 0);
                    break;
                case 'Subtotal':
                    $variables[$key] = formatCurrency($quote->subtotal ?? 0);
                    break;
                case 'Total':
                    $variables[$key] = formatCurrency($quote->total ?? 0);
                    break;
                case 'Amount Due':
                    $variables[$key] = calculateDueAmount($workorder, $fault_item);
                    break;
                case 'Signature':
                    $variables[$key] = $customerQuote?->signature ? json_decode($customerQuote->signature)->content : '';
                    break;
                case 'Quote Preview URL':
                    $variables[$key] = url($tenant->application_key . '/quote/' . $customerQuote?->id);
                    break;
                case 'Quote Amount':
                    $variables[$key] = formatCurrency($customerQuote->amount ?? 0);
                    break;
                case 'Invoice Number':
                    $variables[$key] = $invoice?->uid;
                    break;
                case 'Invoice Preview URL':
                    $variables[$key] = url($tenant->application_key . '/invoice/' . $invoice?->id);
                    break;
                case 'Invoice Amount':
                    $variables[$key] = formatCurrency($invoice->invoice_amount ?? 0);
                    break;
                default:
                    // Handle dynamic variables from custom forms
                    $variables[$key] = getDynamicVariableValue($key, $dynamic_attributes, $fault_item);
                    break;
            }
        }
        
        return replacePlaceholders($html, $variables);
    }
}

if (!function_exists('replacePlaceholders')) {
    function replacePlaceholders($templateHtml, $data): array|string|null
    {
        $output = $templateHtml;

        // 1. Replace {Barcode} with <svg>
        if (isset($data['Barcode'])) {
            $output = preg_replace('/\{Barcode\}/u', '<svg id="barcode"></svg>', $output);
        }
        if (isset($data['QR Code']) && !empty($data['QR Code'])) {
            $output = preg_replace('/\{QR Code\}/u', '<div id="qr-code"></div>', $output);
        }

        // 2. Replace {Signature} with an <img> tag if signature exists
        if (isset($data['Signature']) && !empty($data['Signature'])) {
            $signatureImgTag = '<img src="' . $data['Signature'] . '" alt="Signature" style="height: 80px; width: auto;">';
            $output = preg_replace('/\{Signature\}/u', $signatureImgTag, $output);
        }


        // 3. Handle item rows inside <tbody> only
        if (preg_match('/<tbody[^>]*>([\s\S]*?)<\/tbody>/', $output, $tbodyMatch)) {
            $tbodyContent = $tbodyMatch[1];

            if (isset($data['Items']) && is_array($data['Items']) && count($data['Items']) > 0) {
                // Find the first row containing {Item Name} (or any item field)
                if (preg_match('/<tr[^>]*>[\s\S]*?\{Item Name\}[\s\S]*?<\/tr>/', $tbodyContent, $rowMatch)) {
                    $itemRow = $rowMatch[0];

                    // Recursive function to generate rows for items and their children
                    function generateRows($items, $rowTemplate, $indentLevel = 0) {
                        $repeatedRows = '';
                        $indentStyle = $indentLevel > 0 ? 'padding-left: ' . (20 * $indentLevel) . 'px;' : '';

                        foreach ($items as $item) {
                            $rowHtml = $rowTemplate;

                            // Apply indentation to the first <td> for child rows
                            if ($indentLevel > 0) {
                                // Find the first <td> tag in the row
                                if (preg_match('/<td[^>]*>/', $rowHtml, $tdMatch, 0, 0)) {
                                    $firstTd = $tdMatch[0];
                                    if (preg_match('/<td([^>]*?)style="([^"]*)"/i', $firstTd, $tdStyleMatch)) {
                                        // Existing style attribute in first <td>, append padding-left
                                        $existingStyles = $tdStyleMatch[2];
                                        $newStyle = rtrim($existingStyles, ';') . ';' . $indentStyle;
                                        $rowHtml = preg_replace(
                                            '/<td([^>]*?)style="[^"]*"/i',
                                            '<td$1style="' . $newStyle . '"',
                                            $rowHtml,
                                            1 // Limit to first occurrence
                                        );
                                    } else {
                                        // No style attribute in first <td>, add new one
                                        $rowHtml = preg_replace(
                                            '/<td([^>]*)>/',
                                            '<td$1 style="' . $indentStyle . '">',
                                            $rowHtml,
                                            1 // Limit to first occurrence
                                        );
                                    }
                                }
                            }

                            // Replace placeholders for the current item
                            foreach ($item as $key => $value) {
                                if ($key === 'children') continue; // Skip children, handled below
                                if ($key === 'Item Unit Price' || $key === 'Item Amount') {
                                    $formattedValue = preg_replace('/[^\d.]/', '', (string)$value);
                                    // dd($formattedValue, $value);
                                    $rowHtml = str_replace('{' . $key . '}', $value, $rowHtml);
                                }  else {
                                    $rowHtml = preg_replace('/\{' . preg_quote($key, '/') . '\}(?!\w)/u', (string)$value, $rowHtml);
                                }
                            }
                            $repeatedRows .= $rowHtml;

                            // Process children recursively if they exist
                            if (isset($item['children']) && is_array($item['children'])) {
                                $repeatedRows .= generateRows($item['children'], $rowTemplate, $indentLevel + 1);
                            }
                        }

                        return $repeatedRows;
                    }

                    // Generate rows starting with the top-level items
                    $repeatedRows = generateRows($data['Items'], $itemRow);

                    // Replace the original single row with the repeated rows inside tbody
                    $newTbodyContent = str_replace($itemRow, $repeatedRows, $tbodyContent);
                    $output = str_replace($tbodyContent, $newTbodyContent, $output);
                }
            } else {
                // No items, empty the tbody
                $output = preg_replace('/<tbody[^>]*>[\s\S]*?<\/tbody>/', '<tbody></tbody>', $output);
            }
        }

        // 4. Replace normal placeholders
        foreach ($data as $key => $value) {
            if (is_array($value)) continue; // already handled
            if (in_array($key, ['Subtotal', 'Total', 'Quote Amount', 'Invoice Amount'])) {
                $output = str_replace('{' . $key . '}', $value, $output);
            } else {
                $output = preg_replace('/\{' . preg_quote($key, '/') . '\}/u', $value, $output);
            }
        }

        return $output;
    }
}

if (! function_exists('calculateWarranty')) {
    function calculateWarranty($item) {
        $warranty = json_decode($item?->inventory_item?->inventory?->warranty) ?? null;

        if (!$warranty || !isset($warranty->value) || !isset($warranty->type)) {
            return '';
        }

        $typeTitleCase = ucfirst($warranty->type);

        if (isset($item->warranty_expiry) && is_string($item->id)) {
            $expiryDate = new DateTime($item->warranty_expiry);
            $today = new DateTime();
            $formattedDate = $expiryDate->format('Y-m-d');

            return $expiryDate < $today
                ? "Warranty expired on $formattedDate"
                : "Warranty valid until $formattedDate";
        }

        return "{$warranty->value} {$typeTitleCase}";
    }
}

if (! function_exists('findCatalog')) {
    /**
     * @param $name
     * @param $type
     * @param $value
     * @return string|null
     */
    function findCatalog($name, $type, $value): ?string
    {
        $catalog = Registry::where('id', $value)->first();

        return $catalog ? $catalog->name : null;
    }
}

if(! function_exists('calculateDueAmount')) {
    function calculateDueAmount($workorder, $fault_item)
    {
        $payments = $workorder?->payments?->sum('payment_amount') ?? 0;
        $quote_total = $fault_item?->quote?->total ?? 0;
        return $quote_total - $payments;
    }
}

if (! function_exists('generateSerialNumber')) {
    /**
     * Generate unique serial number(s) based on a template from business settings
     * 
     * Supported placeholders:
     * {C:X} - Daily counter with X digits padding (e.g., {C:4} → 0001, resets daily)
     * {YYMMDD} - Date in YYMMDD format (251030)
     * {DDMMYY} - Date in DDMMYY format (302510)
     * {MMDDYY} - Date in MMDDYY format (103025)
     * 
     * Example templates:
     * - "P-{C:4}-{YYMMDD}" → P-0001-251030, P-0002-251030
     * - "ASSET-{C:3}-{DDMMYY}" → ASSET-001-302510
     * - "A-{C:4}{MMDDYY}" → A-0001103025
     *
     * @param array $data Array containing:
     *   - 'type' (string): 'product' or 'asset'
     *   - 'quantity' (int): Number of serial numbers to generate (default: 1)
     * @return string|array Single serial number (string) if quantity=1, array if quantity>1
     */
    function generateSerialNumber( array $data = [])
    {
        $quantity = (int) data_get($data, 'quantity', 1);
        
        // If quantity is 0, return empty array
        if ($quantity <= 0) {
            return [];
        }
        
        try {
            // Check if template is provided in the request (for preview)
            $template = data_get($data, 'template');
            
            // If no template provided, get from business settings
            if (empty($template)) {
                $business_settings = \App\Models\Admin\BusinessSettings::firstOrFail();
                // Get the template based on type
                $template = match(data_get($data, 'type')) {
                    'product' => $business_settings->product_serial_number_template,
                    'asset' => $business_settings->asset_serial_number_template,
                    default => null,
                };
            }

            // If no template is set, use default format
            if (empty($template)) {
                $serialNumbers = [];
                $type = data_get($data, 'type', 'item');
                $prefix = strtoupper(substr($type, 0, 3));
                $maxAttempts = 1000;
                
                for ($i = 0; $i < $quantity; $i++) {
                    $attempts = 0;
                    
                    do {
                        $timestamp = time();
                        $random = rand(1000, 9999);
                        $serialNumber = "{$prefix}-{$timestamp}-{$random}";
                        
                        // Check if exists in database or already in our generated array
                        if ($type === 'asset') {
                            // For assets, check against fault_items table
                            $exists = \App\Models\Admin\FaultItem::where('serial_number', $serialNumber)->exists()
                                || in_array($serialNumber, $serialNumbers);
                        } else {
                            // For products, check against inventory_serial_numbers table
                            $exists = \App\Models\Admin\InventorySerialNumber::where('serial_number', $serialNumber)->exists()
                                || in_array($serialNumber, $serialNumbers);
                        }
                        
                        $attempts++;
                        usleep(1000); // Ensure unique timestamps
                    } while ($exists && $attempts < $maxAttempts);
                    
                    if ($attempts >= $maxAttempts) {
                        throw new \Exception('Unable to generate unique serial number after ' . $maxAttempts . ' attempts');
                    }
                    
                    $serialNumbers[] = $serialNumber;
                }
                
                return $quantity === 1 ? $serialNumbers[0] : $serialNumbers;
            }

            // Get current date/time values
            $yy = date('y');
            $month = date('m');
            $day = date('d');
            
            // Check if template has counter
            $hasCounter = preg_match('/\{C:(\d+)\}/', $template, $counterMatch);
            
            if ($hasCounter) {
                $padding = (int)$counterMatch[1];
                
                // Get the date pattern from the template
                $datePattern = '';
                if (strpos($template, '{YYMMDD}') !== false) {
                    $datePattern = $yy . $month . $day;
                } elseif (strpos($template, '{DDMMYY}') !== false) {
                    $datePattern = $day . $month . $yy;
                } elseif (strpos($template, '{MMDDYY}') !== false) {
                    $datePattern = $month . $day . $yy;
                }
                
                // Build a search pattern using regex
                $searchPattern = preg_quote($template, '/');
                $searchPattern = str_replace('\{C:' . $padding . '\}', '(\d{' . $padding . '})', $searchPattern);
                $searchPattern = str_replace(['\{YYMMDD\}', '\{DDMMYY\}', '\{MMDDYY\}'], preg_quote($datePattern, '/'), $searchPattern);
                $searchPattern = '/^' . $searchPattern . '$/';
                
                // Get all serial numbers for today that match our pattern
                $todaySerials = \App\Models\Admin\InventorySerialNumber::whereDate('created_at', today())
                    ->get()
                    ->filter(function($serial) use ($searchPattern) {
                        return preg_match($searchPattern, $serial->serial_number);
                    });
                
                $counter = 0;
                
                if ($todaySerials->isNotEmpty()) {
                    // Extract all counters and find the maximum
                    foreach ($todaySerials as $serial) {
                        if (preg_match($searchPattern, $serial->serial_number, $counterMatches)) {
                            $extractedCounter = (int)$counterMatches[1];
                            if ($extractedCounter > $counter) {
                                $counter = $extractedCounter;
                            }
                        }
                    }
                }
                
                // Generate multiple serial numbers
                $serialNumbers = [];
                $maxAttempts = 1000;
                
                for ($i = 0; $i < $quantity; $i++) {
                    $counter++;
                    $attempts = 0;
                    
                    // Ensure uniqueness
                    do {
                        // Process the template for this serial
                        $serialNumber = $template;
                        
                        // Replace date placeholders (only the three supported formats)
                        $serialNumber = str_replace('{YYMMDD}', $yy . $month . $day, $serialNumber);
                        $serialNumber = str_replace('{DDMMYY}', $day . $month . $yy, $serialNumber);
                        $serialNumber = str_replace('{MMDDYY}', $month . $day . $yy, $serialNumber);
                        
                        // Replace counter
                        $paddedCounter = str_pad($counter, $padding, '0', STR_PAD_LEFT);
                        $serialNumber = str_replace('{C:' . $padding . '}', $paddedCounter, $serialNumber);
                        
                        // Check if exists in database or already in our generated array
                        $type = data_get($data, 'type');
                        if ($type === 'asset') {
                            // For assets, check against fault_items table
                            $exists = \App\Models\Admin\FaultItem::where('serial_number', $serialNumber)->exists()
                                || in_array($serialNumber, $serialNumbers);
                        } else {
                            // For products, check against inventory_serial_numbers table
                            $exists = \App\Models\Admin\InventorySerialNumber::where('serial_number', $serialNumber)->exists()
                                || in_array($serialNumber, $serialNumbers);
                        }
                        
                        if ($exists) {
                            $counter++;
                        }
                        
                        $attempts++;
                    } while ($exists && $attempts < $maxAttempts);
                    
                    if ($attempts >= $maxAttempts) {
                        throw new \Exception('Unable to generate unique serial number after ' . $maxAttempts . ' attempts');
                    }
                    
                    $serialNumbers[] = $serialNumber;
                }
                
                return $quantity === 1 ? $serialNumbers[0] : $serialNumbers;
            }
            
            // Template without counter - just replace date placeholders
            $serialNumbers = [];
            
            for ($i = 0; $i < $quantity; $i++) {
                $serialNumber = $template;
                
                // Replace date placeholders (only the three supported formats)
                $serialNumber = str_replace('{YYMMDD}', $yy . $month . $day, $serialNumber);
                $serialNumber = str_replace('{DDMMYY}', $day . $month . $yy, $serialNumber);
                $serialNumber = str_replace('{MMDDYY}', $month . $day . $yy, $serialNumber);
                
                $serialNumbers[] = $serialNumber;
            }
            
            return $quantity === 1 ? $serialNumbers[0] : $serialNumbers;
            
        } catch (\Exception $e) {
            // Fallback to simple serial number generation
            $serialNumbers = [];
            $type = data_get($data, 'type', 'item');
            $prefix = strtoupper(substr($type, 0, 3));
            $maxAttempts = 1000;
            
            for ($i = 0; $i < $quantity; $i++) {
                $attempts = 0;
                
                do {
                    $timestamp = time();
                    $random = rand(1000, 9999);
                    $serialNumber = "{$prefix}-{$timestamp}-{$random}";
                    
                    // Check if exists in database or already in our generated array
                    if ($type === 'asset') {
                        // For assets, check against fault_items table
                        $exists = \App\Models\Admin\FaultItem::where('serial_number', $serialNumber)->exists()
                            || in_array($serialNumber, $serialNumbers);
                    } else {
                        // For products, check against inventory_serial_numbers table
                        $exists = \App\Models\Admin\InventorySerialNumber::where('serial_number', $serialNumber)->exists()
                            || in_array($serialNumber, $serialNumbers);
                    }
                    
                    $attempts++;
                    usleep(1000);
                } while ($exists && $attempts < $maxAttempts);
                
                if ($attempts >= $maxAttempts) {
                    // If we still can't generate unique, just add current attempt to make it different
                    $serialNumber = "{$prefix}-{$timestamp}-{$random}-{$attempts}";
                }
                
                $serialNumbers[] = $serialNumber;
            }
            
            return $quantity === 1 ? $serialNumbers[0] : $serialNumbers;
        }
    }
}

if (!function_exists('validateSerialNumberTemplate')) {
    /**
     * Validate a serial number template
     * 
     * @param string $template The serial number template to validate
     * @return array Returns ['valid' => bool, 'message' => string, 'example' => string]
     */
    function validateSerialNumberTemplate($template)
    {
        if (empty($template)) {
            return [
                'valid' => false,
                'message' => 'Template cannot be empty',
                'example' => ''
            ];
        }

        // Allowed characters: A-Z, 0-9, dashes, underscores, slashes, commas, dots, and placeholders
        if (!preg_match('/^[A-Z0-9\-_\/,.\{\}:]+$/i', $template)) {
            return [
                'valid' => false,
                'message' => 'Template contains invalid characters. Only A-Z, 0-9, dashes, underscores, slashes, commas, dots, and placeholders are allowed.',
                'example' => ''
            ];
        }

        // Generate example
        $example = $template;
        $yy = date('y');
        $month = date('m');
        $day = date('d');
        
        // Replace date patterns (only the three supported formats)
        $example = str_replace('{YYMMDD}', $yy . $month . $day, $example);
        $example = str_replace('{DDMMYY}', $day . $month . $yy, $example);
        $example = str_replace('{MMDDYY}', $month . $day . $yy, $example);
        
        // Replace counter pattern
        if (preg_match('/\{C:(\d+)\}/', $example, $matches)) {
            $padding = (int)$matches[1];
            $example = str_replace('{C:' . $padding . '}', str_pad('1', $padding, '0', STR_PAD_LEFT), $example);
        }

        // Check if result is too long (should be under 16 characters for barcode printing)
        if (strlen($example) > 16) {
            return [
                'valid' => true,
                'message' => 'Warning: Generated serial number exceeds 16 characters (' . strlen($example) . ' chars). This may not fit on standard barcode stickers.',
                'example' => $example
            ];
        }

        return [
            'valid' => true,
            'message' => 'Template is valid',
            'example' => $example
        ];
    }
}
