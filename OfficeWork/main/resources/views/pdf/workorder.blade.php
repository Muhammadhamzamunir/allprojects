<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', 'Helvetica', 'Arial', sans-serif;
        }
    </style>
</head>
<body>

<div class="max-w-4xl mx-auto bg-white p-8">
    @php
        $customer =  $workorder->lead->customer;
        $storeFaultItem =  $workorder->fault_item;
        $quote =  $workorder->quote;
        $quotes =  $quote->quoteItems;
        $business =  tenant()->business;
        $logo = $business->logo ? json_decode($business->logo)->content : null;
        $formFields = \App\Models\Api\CustomForm::query()->where('order_type_id', $workorder->order_type_id)->first();
        $assets_dynamic_attribute = $formFields ? json_decode($formFields->dynamic_attributes)->assets : [];
    @endphp
    @php
        if (!function_exists('findCatalog')) {
            function findCatalog($field, $type)
            {
                if ($field->type === 'service_detail') {
                    return \App\Models\Admin\Inventory::query()->where('type', 'service')->get();
                }
                if (isset($field->catalog_id)) {
                    $catalog_data = \App\Models\Api\Registry::query()->where('id', $field->catalog_id)->with('children')->first();
                    return $catalog_data->children;
                }

                return [];
            }
        }

    @endphp
    <div class="flex justify-between">
        <div>
            <h1 class="text-2xl font-bold">Work Order</h1>
            <p class="mt-2 text-xs font-bold">#{{ $workorder->uid ?? 'N/A' }}</p>
            <p class="text-xs">Issue Date: {{ \Carbon\Carbon::parse($workorder->created_at)->format('M d, Y') ?? 'N/A' }}</p>
            <p class="text-xs">Due Date: {{ \Carbon\Carbon::parse($workorder->due_date)->format('M d, Y') ?? 'N/A' }}</p>
        </div>
        <div>
            @if(!app()->environment('local') && $logo)
                <img src="http://demo.localhost:8000/storage/tenants/tenant_e11d00b3-903e-43df-a251-5c098ff5a467/business/67863145a1c79_1736847681167" alt="Instantly Logo" class="h-20">
            @endif
        </div>
    </div>
    <br>
    <!-- Business / Customer -->
    <div class="flex justify-between">
        <div>
            <p class="font-semibold text-xs">Customer</p>
            <p class="mt-2 text-xs">{{ $customer->full_name ?? 'Not available' }}</p>
            <div class="flex text-xs gap-x-1">
                <span class="w-24">Contact Details:</span>
                <span class="text-gray-600">
                    <span class="block">{{ $customer->email ?? '' }}</span>
                    <span class="block">{{ $customer->phone ?? '' }}</span>
                </span>
            </div>
            <div class="flex text-xs gap-x-1">
                <span class="w-24">Address:</span>
                <span class="text-gray-600">{{ $customer->address ?? '' }} {{ $customer->city ?? '' }} {{ $customer->state ?? '' }} {{ $customer->country ?? '' }} {{ $customer->post_code ?? '' }}</span>
            </div>
        </div>
        <div>
            <p class="font-semibold text-xs">Business</p>
            <p class="mt-2 text-xs">{{ $business->name ?? '' }}</p>
            <div class="flex text-xs gap-x-1">
                <span class="w-24">Contact Details:</span>
                <span class="text-gray-600">
                    <span class="block">{{ $business->email ?? '' }}</span>
                    <span class="block">{{ $business->phone ?? '' }}</span>
                </span>
            </div>
            <div class="flex text-xs gap-x-1">
                <span class="w-24">Address:</span>
                <span class="text-gray-600">{{ $business->address ?? '' }} {{ $business->city ?? '' }} {{ $business->state ?? '' }} {{ $business->country ?? '' }} {{ $business->post_code ?? '' }}</span>
            </div>
        </div>
    </div>

    <!-- Asset / Service -->
    <p class="mt-8">
        <p class="font-semibold text-xs">Asset / Service</p>

        @if(isset($storeFaultItem) && isset($storeFaultItem->directories))
            <p class="text-xs">
                @foreach(json_decode($storeFaultItem->directories) as $key => $item)
                    @if($key > 0)
                        <span>{{ ucwords($item->name) }}</span>
                    @endif
                @endforeach
            </p>
        @endif

            <div class="flex text-xs gap-x-1">
                <span class="w-24">Serial Number:</span>
                    <span class="text-gray-600">
                        @if(isset($storeFaultItem) && isset($storeFaultItem->asset->serial_number))
                        <span class="block">{{ $storeFaultItem->asset->serial_number ?? '' }}</span>
                        @else
                        <span> N/A</span>
                        @endif
                </span>
            </div>
            @foreach ($assets_dynamic_attribute as $attr)
                @if ($attr->visible)
                    <div class="mt-1 text-xs">
                        <span class="w-24">{{ $attr->label }}: </span>
                        @php
                            $dynamicAttributes = json_decode($workorder->dynamic_attributes, true);
                            $assets = $dynamicAttributes['assets'] ?? [];
                            $fieldValue = $assets[$attr->label] ?? null;
                        @endphp

                        @if (is_array($fieldValue))
                         <span class="text-gray-600">
                           @php
                                $catalogData = collect(findCatalog($attr, 'assets'));
                                $filteredCatalogNames = collect($fieldValue)->map(function($id) use ($catalogData) {return $catalogData->firstWhere('id', $id)['name'] ?? null;})->filter()->join(', ');
                           @endphp
                             {{ $filteredCatalogNames ?: 'Not set' }}
                         </span>
                        @else
                            <span class="text-gray-600">{{ $fieldValue ?? 'Not set' }}</span>
                        @endif
                    </div>
                @endif
            @endforeach


    </div>

    <!-- Invoice Table -->
    <div class="mt-8">
        <table class="w-full border-collapse text-xs">
            <thead>
            <tr class="border-b-2">
                <th class="px-4 py-2 text-left">Description</th>
                <th class="px-4 py-2 text-left"></th>
                <th class="px-4 py-2 text-left"></th>
                <th class="px-4 py-2 text-left"></th>
                <th class="px-4 py-2 text-left"></th>
                <th class="px-4 py-2 text-left"></th>
                <th class="px-4 py-2 text-left"></th>
                <th class="px-4 py-2 text-left"></th>
                <th class="px-4 py-2 text-right">Qty</th>
                <th class="px-4 py-2 text-right">Unit price</th>
                <th class="px-4 py-2 text-right">Amount</th>
            </tr>
            </thead>
            <tbody>
            @foreach($quotes ?? [] as $key => $item)
                <tr>
                    <td class="px-4 py-2" colspan="8">{{ $item->name ?? 'Not set' }}<br><span class="text-gray-600">Oct 2 – Nov 2, 2024</span></td>
                    <td class="px-4 py-2 text-right">{{ $item->quantity ?? 0 }}</td>
                    <td class="px-4 py-2 text-right">{{ number_format($item->price, 2) }}</td>
                    <td class="px-4 py-2 text-right">{{ number_format($item->subtotal, 2) }}</td>
                </tr>
            @endforeach
            </tbody>
            <tfoot>
            <tr>
                <td colspan="10" class="px-4 py-2 text-right">Subtotal</td>
                <td class="px-4 py-2 text-right">{{ number_format($quote->subtotal, 2) }}</td>
            </tr>
            <tr>
                <td colspan="10" class="px-4 py-2 text-right">Total</td>
                <td class="px-4 py-2 text-right">{{ number_format($quote->total, 2) }}</td>
            </tr>
            <tr>
                <td colspan="10" class="px-4 py-2 text-right font-bold">Amount due</td>
                <td class="px-4 py-2 text-right font-bold">{{ number_format($quote->total, 2) }} USD</td>
            </tr>
            <tr>
                <td colspan="10" class="px-4 text-right">
                </td>
                <td class="px-4 text-right">
                    <a href="#" class="text-blue-600 underline text-xs">Pay online</a>
                </td>
            </tr>
            </tfoot>
        </table>
    </div>

    <!-- Notes Section -->
{{--    <div class="mt-8 text-xs px-4">--}}
{{--        <p class="font-semibold text-xs">Work Notes:</p>--}}
{{--        <p class="mt-2">Arrived on site to find customer needed a quote for stormwater in backyard. In order to proceed we recommend the following:</p>--}}
{{--        <ul class="list-disc list-inside mt-4">--}}
{{--            <li>Obtain dial before you dig plans</li>--}}
{{--            <li>Set out worked area for new works</li>--}}
{{--            <li>Locate drain within the vicinity of the low set lawn area</li>--}}
{{--            <li>Dig and expose existing stormwater services</li>--}}
{{--            <li>Clean and prepare existing section of stormwater</li>--}}
{{--            <li>Cut and remove section of stormwater pipework</li>--}}
{{--            <li>Supply and install PVC stormwater junction</li>--}}
{{--            <li>Supply and install stormwater surface pit x1</li>--}}
{{--            <li>Supply and install new PVC stormwater service</li>--}}
{{--            <li>Supply and install new gravel bed and support</li>--}}
{{--            <li>Concrete encase new works where required</li>--}}
{{--            <li>Backfill worked area</li>--}}
{{--            <li>Restoration of worked area</li>--}}
{{--            <li>Remove debris</li>--}}
{{--        </ul>--}}
{{--        <p class="mt-4 text-gray-600">Please note: If further works required outside of area worked will occur additional costs.</p>--}}
{{--    </div>--}}
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js" integrity="sha512-CNgIRecGo7nphbeZ04Sc13ka07paqdeTu0WR1IM4kNcpmBAUSHSQX0FslNhTDadL4O5SAGapGt4FodqL8My0mA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
    // This is the payment URL that the QR code will represent
    var paymentUrl = 'https://app.fixitize.com/hNSIhjYWQ54PT7fc81Mmzz0O99xxlV9P95jEqAlNWVfw8aAnDFnFZOMPZxA60zEF/tracker/{{ $workorder->id }}';

    var qrcode = new QRCode(document.getElementById("qrcode"), {
        text: paymentUrl,
        width: 130,
        height: 130,
        colorDark : "#000000",
        colorLight : "#ffffff",
        correctLevel : QRCode.CorrectLevel.H
    });
</script>
</body>
</html>
