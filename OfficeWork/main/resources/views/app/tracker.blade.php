<!-- resources/views/invoice.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
@php
    use Illuminate\Support\Str;

    $client =  $workorder->lead->client;
    $customer = $client->clientable;
    $quote =  $faultItem?->quote;
    $quotes =  $quote?->quoteItems;
    $formFields = \App\Models\Api\CustomForm::query()->where('order_type_id', $workorder->order_type_id)->first();
    $assets_dynamic_attribute = $formFields ? json_decode($formFields->dynamic_attributes)->assets : [];
    $dynamicAttributes =  $faultItem?->dynamic_attributes['assets'] ?? [];
@endphp

<main class="mx-auto max-w-2xl pb-24 pt-8 sm:px-6 sm:pt-12 lg:max-w-7xl lg:px-8">
{{--    {{dd($statuses)}}--}}
   @if($workorder)
    <div class="mb-7 px-4">
        <h1 class="text-2xl font-semibold tracking-tight text-indigo-600 sm:text-2xl"> Hello!</h1>
        <p class="text-gray-700">Here is everything you need to know about your order.</p>
    </div>
    <div class="bg-gray-50 mx-4  md:mx-0 px-4 py-6 rounded-lg sm:px-6  lg:py-8">
        <h1 class="text-3xl font-bold tracking-tight text-gray-900">Order Details</h1>
        <div class="mt-2  pb-5 text-sm sm:flex sm:justify-between">
            <dl class="flex">
                <dt class="text-gray-500">Order Number&nbsp;</dt>
                <dd class="font-medium text-gray-900">#{{$workorder->barcode_number}}</dd>
                <dt>
                    <span class="sr-only">Date</span>
                    <span class="mx-2 text-gray-400 h-4 border border-gray-200" aria-hidden="true"></span>
                </dt>
                <dt class="text-gray-500">Order Date&nbsp;</dt>
                <dd class="font-medium text-gray-900"><time datetime="{{ $workorder->created_at->toIso8601String() }}">{{ $workorder->created_at->format('F j, Y') }}</time></dd>
            </dl>
            <div class="mt-4 sm:mt-0 flex">
                <dt class="text-gray-500">Last Updated &nbsp;</dt>
                <dd class="font-medium text-gray-900"><time datetime="{{ $workorder->updated_at->toIso8601String() }}">{{ $workorder->updated_at->format('F j, Y') }}</time></dd>
            </div>
        </div>
        <section aria-labelledby="products-heading" class="mt-3">
            <div class="space-y-8">
                <div class="border-b border-t border-gray-200 bg-white shadow-sm rounded-lg sm:border">
                    <div class="border-b border-gray-200 px-4 py-6 sm:px-6 lg:p-8">
                        <h4 class="sr-only">Status</h4>
                        <div class="mt-6 grid grid-cols-2 sm:block" aria-hidden="true">
                            <div class="overflow-hidden hidden sm:block rounded-full bg-gray-200">
                                <div class="h-2 rounded-full bg-indigo-600" style="width: calc(({{ ($step + 1) === 1 ? 0.2 : $step + 1 }} / {{ count($statuses)}}) * 100%)"></div>
                            </div>

                            <div class="overflow-hidden sm:hidden ml-24 w-3 rounded-full bg-gray-200">
                                <div class="h-2 rounded-full bg-indigo-600 " style="height: calc(({{ ($step + 1) === 1 ? 0.2 : $step + 1 }} / {{ count($statuses)}}) * 100%)"></div>
                            </div>

                            <div class="sm:mt-6 grid-cols-1 gap-y-7  sm:grid-cols-{{count($statuses)}} text-sm font-medium text-gray-600 grid">
                                @foreach($statuses as $key => $status)
                                    <div class="{{ $step >= ($key) ? 'text-indigo-600' : '' }} {{$key === 0 ? 'sm:text-left text-left' : ($key === count($statuses) - 1 ? 'sm:text-right text-left' : ' sm:text-right sm:-mr-6 text-left') }}">
                                        {{ ucwords($status->name) }}
                                    </div>
                                @endforeach

                            </div>
                        </div>


                    </div>
                    <div class="px-4 py-6 sm:px-6 lg:grid lg:grid-cols-12 lg:gap-x-8 lg:p-6">
                        <div class=" lg:col-span-6 lg:mt-0">
                            <div class="font-medium text-gray-900 mb-1 ">Customer Info</div>
                           <div>
                               <p class="text-sm font-medium text-gray-900 leading-6">{{ $customer->full_name ?? 'Not available' }}</p>
                           </div>
                           <div class="text-sm">
                            <div class="grid grid-cols-12">
                                <p class="col-span-2 text-sm text-gray-900">Address</p>
                                <p class="col-span-8 text-sm text-gray-500">{{ $customer->address}} {{ $customer->city ?? '' }} {{ $customer->state ?? '' }} {{ $customer->country ?? '' }} {{ $customer->post_code ?? '' }}</p>
                            </div>
                            <div class="grid grid-cols-12">
                                <p class="col-span-2 text-sm text-gray-900">Email</p>
                                <p class="col-span-10 text-sm text-gray-500">{{ $customer->email}}</p>
                            </div>
                            <div class="grid grid-cols-12">
                                <p class="col-span-2 text-sm text-gray-900">Phone</p>
                                <p class="col-span-10 text-sm text-gray-500">{{ $customer->phone}}</p>
                            </div>

                           </div>
                        </div>
                        <div class="col-span-6 mt-6 lg:mt-0">
                            <div class="font-medium text-gray-900 mb-1">Item / Service</div>

                            @if($faultItem)
                                @php
                                    $showDeviceAssetInfo = !$workorder->order_type_id;

                                    if (!$showDeviceAssetInfo && $formFields && isset($formFields->dynamic_attributes)) {
                                        $otherInfo = json_decode($formFields->dynamic_attributes)->assets_other_information ?? [];
                                        foreach ($otherInfo as $item) {
                                            if (($item->value ?? null) === 'device_asset_information' && ($item->visible ?? false)) {
                                                $showDeviceAssetInfo = true;
                                                break;
                                            }
                                        }
                                    }
                                @endphp
                            @if($showDeviceAssetInfo)

                                    @isset($faultItem->registry)
                                        <p class="text-sm font-medium text-gray-900 leading-6 inline-flex gap-1">
                                            <span class="mr-1">{{ ucwords($faultItem->registry_breadcrumbs->map(function($item) { return $item->name; })->implode(' ')) }}</span>
                                        </p>
                                        <br>
                                    @endisset

                                    <div class="grid grid-cols-12 mt-1">
                                        <p class="col-span-2 text-sm text-gray-900">Serial No</p>
                                        <p class="col-span-10 text-sm text-gray-500">{{ $faultItem->serial_number ?? 'Not Provided' }}</p>
                                    </div>

                                    @if(isset($dynamicAttributes['Service Detail']) && is_array($dynamicAttributes['Service Detail']))
                                        <div class="grid grid-cols-12 mt-1">
                                            <p class="col-span-2 text-sm text-gray-900">Service Detail</p>
                                            <p class="col-span-10 text-sm text-gray-500">
                                                @php
                                                    $serviceDetails = collect($dynamicAttributes['Service Detail'])
                                                        ->map(fn($id) => findCatalog('Service Detail', 'services', $id))
                                                        ->filter()
                                                        ->implode(', ');
                                                @endphp
                                                {{ $serviceDetails ?: 'Not Provided' }}
                                            </p>
                                        </div>
                                    @endif
                                @else

                                    @if(isset($dynamicAttributes['Service Detail']) && is_array($dynamicAttributes['Service Detail']))
                                        <div class="grid grid-cols-12 mt-1">
                                            <p class="col-span-10 text-sm font-medium text-gray-900 leading-6 inline-flex gap-1">
                                                @php
                                                    $serviceDetails = collect($dynamicAttributes['Service Detail'])
                                                        ->map(fn($id) => findCatalog('Service Detail', 'services', $id))
                                                        ->filter()
                                                        ->implode(', ');
                                                @endphp
                                                {{ $serviceDetails ?: 'Not Provided' }}
                                            </p>
                                        </div>
                                    @endif
                                @endif





                                @if(isset($dynamicAttributes['Issues']) && is_array($dynamicAttributes['Issues']))
                                    <div class="grid grid-cols-12 mt-1">
                                        <p class="col-span-2 text-sm text-gray-900">Issue(s)</p>
                                        <p class="col-span-10 text-sm text-gray-500">
                                            @foreach($dynamicAttributes['Issues'] as $issueId)
                                                @php
                                                    $issueName = findCatalog('Issues', 'assets', $issueId);
                                                @endphp
                                                @if($issueName)
                                                    <span class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-100 mr-1">
                                                        {{ Str::title($issueName) }}
                                                    </span>
                                                @endif
                                            @endforeach
                                        </p>
                                    </div>
                                @endif
                                @foreach($assets_dynamic_attribute as $attr)
                                    @if(($attr->visible ?? false) && !in_array($attr->label, ['Issues',  'Service Detail']))
                                        @php
                                            $label = $attr->label;
                                            $value = $dynamicAttributes[$label] ?? null;
                                        @endphp
                                        <div class="grid grid-cols-12 mt-1">
                                            <p class="col-span-2 text-sm text-gray-900">{{ $label }}</p>
                                            <p class="col-span-10 text-sm text-gray-500">
                                                @if(is_array($value))
                                                    @php
                                                        $mapped = collect($value)->map(fn($id) => findCatalog($label, 'assets', $id))->filter()->implode(', ');
                                                    @endphp
                                                    {{ $mapped ?: 'Not Provided' }}
                                                @else
                                                    {{ $value ?? 'Not Provided' }}
                                                @endif
                                            </p>
                                        </div>
                                    @endif
                                @endforeach

                            @else
                                <p class="text-sm text-gray-500">No asset information available.</p>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <section aria-labelledby="summary-heading" class="mt-8">
            <h2 id="summary-heading" class="sr-only">Billing Summary</h2>

            <div class="bg-gray-100 px-4 py-6 rounded-lg sm:px-6 lg:grid lg:grid-cols-12 lg:gap-x-8 lg:px-8 lg:py-8">
                <dl class="grid grid-cols-2 gap-6 text-sm sm:grid-cols-2 md:gap-x-8 lg:col-span-6">
                    <div>
                        <dt class="font-medium text-gray-900">Payment information</dt>
                        <dd class="mt-3 text-gray-500">
                            <span class="block">No information available yet.</span>
                        </dd>
                    </div>
                </dl>
                <dl class="mt-8 divide-y divide-gray-200 text-sm lg:col-span-6 lg:mt-0">
                    <div class="flex items-center justify-between pb-4">
                        <dt class="text-gray-600">Subtotal</dt>
                        <dd class="font-medium text-gray-900">{{ number_format($quote->subtotal, 2) }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-4">
                        <dt class="text-gray-600">Discount</dt>
                        <dd class="font-medium text-gray-900">{{ number_format($quote->discount, 2) }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-4">
                        <dt class="text-gray-600">Tax</dt>
                        <dd class="font-medium text-gray-900">{{ number_format($quote->tax, 2) }}</dd>
                    </div>
                    <div class="flex items-center justify-between pt-4">
                        <dt class="font-medium text-gray-900">Order total</dt>
                        <dd class="font-medium text-indigo-600">{{ number_format($quote->total, 2) }}</dd>
                    </div>
                </dl>
            </div>
        </section>
    </div>

    @else
    <div class="space-y-2 px-4 sm:flex sm:items-baseline sm:justify-between sm:space-y-0 sm:px-0">
        <h2 class="text-lg font-medium text-gray-900">No orders</h2>
    </div>
    @endif
</main>
</body>
</html>
