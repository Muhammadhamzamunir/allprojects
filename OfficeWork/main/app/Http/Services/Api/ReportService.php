<?php

namespace App\Http\Services\Api;

use App\Http\Services\Database\SaleService;
use App\Http\Services\Database\WorkOrderService;
use App\Http\Services\Database\DiscountService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Pagination\CursorPaginator;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;

class ReportService
{
    private const DEFAULT_PER_PAGE = 20;
    private const VALID_TYPES = ['work order', 'sale', 'discount', 'tax'];
    private const DEFAULT_DATE_RANGE = ['2024-07-23', '2025-07-23'];

    /**
     * @var array[]
     */
    private array $reportConfigs = [
        'work order' => [
            'fetch' => 'fetchWorkOrders',
            'process' => 'processTotals',
            'hasFaultItem' => true,
        ],
        'sale' => [
            'fetch' => 'fetchSales',
            'process' => 'processSale',
            'hasFaultItem' => false,
        ],
        'discount' => [
            'fetch' => 'fetchDiscounts',
            'process' => 'processDiscounts',
            'hasFaultItem' => false,
        ],
        'tax' => [
            'fetch' => 'fetchTaxes',
            'process' => 'processTaxes',
            'hasFaultItem' => false,
        ],
    ];

    /**
     * @return self
     */
    public static function query(): self
    {
        return new self();
    }

    /**
     * @param array $input
     * @return SupportCollection
     */
    public function getTotalsReport(array $input): SupportCollection
    {
        $parameters = $this->validateAndParseInput($input);
        return $this->generateReport($parameters, ['work order', 'sale'], function ($records, $hasFaultItem) {
            return $this->processTotals($records, $hasFaultItem);
        });
    }

    /**
     * @param array $input
     * @return SupportCollection
     */
    public function getProfitReport(array $input): SupportCollection
    {
        $parameters = $this->validateAndParseInput($input);
        return $this->generateReport($parameters, ['work order', 'sale'], function ($records, $hasFaultItem) {
            return $this->processProfitRecords($records, $hasFaultItem);
        });
    }

    /**
     * @param array $input
     * @return SupportCollection
     */
    public function lineItems(array $input): SupportCollection
    {
        $parameters = $this->validateAndParseInput($input);
        return $this->generateReport($parameters, ['work order', 'sale'], function ($records, $hasFaultItem) {
            return $this->processLineItems($records, $hasFaultItem);
        });
    }

    /**
     * @param array $input
     * @return SupportCollection
     */
    public function discounts(array $input): SupportCollection
    {
        $parameters = $this->validateAndParseInput($input);
        $report = $this->generateReport($parameters, ['discount'], function ($records, $hasFaultItem) {
            return $this->processDiscounts($records, $hasFaultItem);
        });
        return collect([
            'data' => $report['data']['data'],
            'pagination' => $report['pagination'],
        ]);
    }

    /**
     * @param array $input
     * @return SupportCollection
     */
    public function taxes(array $input): SupportCollection
    {
        $parameters = $this->validateAndParseInput($input);
        return $this->generateReport($parameters, ['tax'], function ($records, $hasFaultItem) {
            return $this->processTaxes($records, $hasFaultItem);
        });
    }

    /**
     * @param array $input
     * @return array
     */
    private function validateAndParseInput(array $input): array
    {
        return [
            'types' => isset($input['type']) ? $this->parseJsonInput($input['type'], 'type') : [],
            'branches' => isset($input['branches']) ? $this->parseJsonInput($input['branches'], 'branches') : [],
            'dateRange' => isset($input['date_range']) ? $this->parseJsonInput($input['date_range'], 'date_range') : self::DEFAULT_DATE_RANGE,
            'cursor' => $input['cursor'] ?? null,
            'perPage' => $input['per_page'] ?? self::DEFAULT_PER_PAGE,
        ];
    }

    /**
     * @param string $input
     * @param string $field
     * @return array
     */
    private function parseJsonInput(string $input, string $field): array
    {
        $decoded = json_decode($input, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new InvalidArgumentException("Invalid JSON in $field");
        }
        return $decoded ?? [];
    }

    /**
     * @param array $parameters
     * @param array $reportTypes
     * @param callable $processCallback
     * @return SupportCollection
     */
    private function generateReport(array $parameters, array $reportTypes, callable $processCallback): SupportCollection
    {
            $results = collect();
            $totalCount = 0;
            $paginationData = ['nextCursor' => null, 'prevCursor' => null];

            $typesToProcess = empty($parameters['types']) ? $reportTypes : array_intersect($parameters['types'], $reportTypes);

            foreach ($typesToProcess as $type) {
                if (!isset($this->reportConfigs[$type])) {
                    throw new InvalidArgumentException("Invalid report type: $type");
                }

                $config = $this->reportConfigs[$type];
                $fetchMethod = $config['fetch'];
                $hasFaultItem = $config['hasFaultItem'] ?? false;

                if (in_array($type, ['discount', 'tax'])) {
                    [$records, $count] = $this->$fetchMethod($parameters);
                    $results = $processCallback($records, $hasFaultItem);
                    $totalCount += $count;
                    $paginationData = [
                        'nextCursor' => null,
                        'prevCursor' => null,
                    ];
                } else {
                    $sourceTypes = $config['sourceTypes'] ?? [$type];

                    foreach ($sourceTypes as $sourceType) {
                        if (!isset($this->reportConfigs[$sourceType])) {
                            throw new InvalidArgumentException("Invalid source type: $sourceType for report type: $type");
                        }

                        $sourceConfig = $this->reportConfigs[$sourceType];
                        $sourceFetchMethod = $sourceConfig['fetch'];
                        $sourceHasFaultItem = $type === $sourceType ? $hasFaultItem : ($sourceConfig['hasFaultItem'] ?? false);

                        [$paginator, $count] = $this->$sourceFetchMethod($parameters);
                        $processed = $processCallback($paginator->getCollection(), $sourceHasFaultItem);
                        $results = $results->merge($processed);
                        $totalCount += $count;

                        if (empty($paginationData['nextCursor']) && $paginator->hasMorePages()) {
                            $paginationData['nextCursor'] = $paginator->nextCursor()?->encode();
                            $paginationData['prevCursor'] = $paginator->previousCursor()?->encode();
                        }
                    }
                }
            }

            return collect([
                'data' => $results,
                'pagination' => [
                    'total' => $totalCount,
                    'next_cursor' => $paginationData['nextCursor'],
                    'prev_cursor' => $paginationData['prevCursor'],
                ],
            ]);

    }

    /**
     * @param array $types
     * @param string $type
     * @return bool
     */
    private function shouldProcessType(array $types, string $type): bool
    {
        return empty($types) || in_array($type, $types);
    }

    /**
     * @param array $parameters
     * @return array
     */
    private function fetchWorkOrders(array $parameters): array
    {
        $query = FaultItemService::build()
            ->whereBetween('created_at', $parameters['dateRange'])
            ->when(!empty($parameters['branches']), function (Builder $query) use ($parameters) {
                return $query->whereIn('business_branch_id', $parameters['branches']);
            })
            ->whereHas('quote.quoteItems')
            ->select(['id', 'work_order_id', 'registry_id', 'created_at'])
            ->with(['workOrder', 'quote.quoteItems', 'registry'])
            ->orderBy('created_at', 'desc');

        return [
            $query->cursorPaginate($parameters['perPage'], ['*'], 'cursor', $parameters['cursor']),
            $query->count()
        ];
    }

    /**
     * @param array $parameters
     * @return array
     */
    private function fetchSales(array $parameters): array
    {
        $query = SaleService::build()
            ->whereBetween('created_at', $parameters['dateRange'])
            ->when(!empty($parameters['branches']), function (Builder $query) use ($parameters) {
                return $query->whereIn('business_branch_id', $parameters['branches']);
            })
            ->select(['id', 'uid', 'created_at'])
            ->with('quote.quoteItems')
            ->orderBy('created_at', 'desc');

        return [
            $query->cursorPaginate($parameters['perPage'], ['*'], 'cursor', $parameters['cursor']),
            $query->count()
        ];
    }

    /**
     * @param array $parameters
     * @return array
     */
    private function fetchDiscounts(array $parameters): array
    {
        $records = new EloquentCollection();
        $count = 0;

        if ($this->shouldProcessType($parameters['types'], 'work order')) {
            $workOrderQuery = FaultItemService::build()
                ->whereBetween('created_at', $parameters['dateRange'])
                ->when(!empty($parameters['branches']), function (Builder $query) use ($parameters) {
                    return $query->whereIn('business_branch_id', $parameters['branches']);
                })
                ->select(['id', 'work_order_id', 'registry_id', 'created_at'])
                ->with(['workOrder', 'quote.quoteItems', 'registry'])
                ->orderBy('created_at', 'desc');
            $records = $records->merge($workOrderQuery->get());
            $count += $workOrderQuery->count();
        }

//        if ($this->shouldProcessType($parameters['types'], 'sale')) {
//            $saleQuery = SaleService::build()
//                ->whereBetween('created_at', $parameters['dateRange'])
//                ->when(!empty($parameters['branches']), function (Builder $query) use ($parameters) {
//                    return $query->whereIn('business_branch_id', $parameters['branches']);
//                })
//                ->select(['id', 'uid', 'created_at'])
//                ->with('quote.quoteItems')
//                ->orderBy('created_at', 'desc');
//            $records = $records->merge($saleQuery->get());
//            $count += $saleQuery->count();
//        }

        return [$records->sortByDesc('created_at'), $count];
    }

    /**
     * Fetch taxes based on parameters
     * @param array $parameters
     * @return array
     */
    private function fetchTaxes(array $parameters): array
    {
        $records = new EloquentCollection();
        $count = 0;

        if ($this->shouldProcessType($parameters['types'], 'work order')) {
            $workOrderQuery = FaultItemService::build()
                ->whereBetween('created_at', $parameters['dateRange'])
                ->when(!empty($parameters['branches']), function (Builder $query) use ($parameters) {
                    return $query->whereIn('business_branch_id', $parameters['branches']);
                })
                ->select(['id', 'work_order_id', 'registry_id', 'created_at'])
                ->with(['workOrder', 'quote.quoteItems', 'registry'])
                ->orderBy('created_at', 'desc');
            $records = $records->merge($workOrderQuery->get());
            $count += $workOrderQuery->count();
        }

//        if ($this->shouldProcessType($parameters['types'], 'sale')) {
//            $saleQuery = SaleService::build()
//                ->whereBetween('created_at', $parameters['dateRange'])
//                ->when(!empty($parameters['branches']), function (Builder $query) use ($parameters) {
//                    return $query->whereIn('business_branch_id', $parameters['branches']);
//                })
//                ->select(['id', 'uid', 'created_at'])
//                ->with('quote.quoteItems')
//                ->orderBy('created_at', 'desc');
//            $records = $records->merge($saleQuery->get());
//            $count += $saleQuery->count();
//        }

        return [$records->sortByDesc('created_at'), $count];
    }

    /**
     * @param EloquentCollection $records
     * @param bool $hasFaultItem
     * @return SupportCollection
     */
    private function processTotals(EloquentCollection $records, bool $hasFaultItem): SupportCollection
    {
        return $records->map(function ($record) use ($hasFaultItem) {
            $quote = $record->quote;
            $quoteItems = $quote?->quoteItems?->filter(function ($item) {
                return in_array($item->category, ['product', 'service']);
            }) ?? collect();

            $grossSale = $quote?->subtotal ?? 0;
            $netSale = $grossSale - ($quote?->discount ?? 0);
            $totalSale = $netSale + ($quote?->tax ?? 0);
            $commission = $quoteItems->sum('commission');

            return [
                'uid' => $record->workOrder?->uid,
                'created_at' => $record->created_at,
                'asset' => $hasFaultItem ? ($record ? $record->registry_breadcrumbs : null) : null,
                'gross_sale' => $grossSale,
                'discount' => $quote?->discount ?? 0,
                'net_sale' => $netSale,
                'tax' => $quote?->tax ?? 0,
                'commission' => $commission ?? 0,
                'total_sale' => $totalSale,
            ];
        });
    }

    /**
     * @param EloquentCollection $records
     * @param bool $hasFaultItem
     * @return SupportCollection
     */
    private function processProfitRecords(EloquentCollection $records, bool $hasFaultItem): SupportCollection
    {
        return $records->map(function ($record) use ($hasFaultItem) {
            $quote = $record->quote;
            $quoteItems = $quote?->quoteItems?->filter(function ($item) {
                return in_array($item->category, ['product', 'service']);
            }) ?? collect();

            $grossSale = $quote?->subtotal ?? 0;
            $netSale = $grossSale - ($quote?->discount ?? 0);
            $totalSale = $netSale + ($quote?->tax ?? 0);
            $cost = $quoteItems->sum(function ($item) {
                return $item->cost * $item->quantity;
            });
            $commission = $quoteItems->sum('commission');
            $grossProfit = $netSale - $cost - $commission;

            return [
                'uid' => $record->workOrder?->uid,
                'created_at' => $record->created_at,
                'asset' => $hasFaultItem ? ($record ? $record->registry_breadcrumbs : null) : null,
                'total_sale' => $totalSale,
                'cost' => $cost,
                'commission' => $commission,
                'gross_profit' => $grossProfit,
                'margin' => $totalSale > 0 ? ($grossProfit / $totalSale) * 100 : 0,
                'markup' => $cost > 0 ? ($grossProfit / $cost) * 100 : 0,
            ];
        });
    }

    /**
     * @param EloquentCollection $records
     * @param bool $hasFaultItem
     * @return array
     */
    private function processLineItems(EloquentCollection $records, bool $hasFaultItem): array
    {
        return $records->flatMap(function ($record) {
            $quoteItems = $record->quote?->quoteItems?->filter(function ($item) {
                return in_array($item->category, ['product', 'service']);
            }) ?? collect();

            return $quoteItems->map(function ($item) use ($record) {
                $price = $item->subtotal ?? 0;
                $cost = ($item->cost ?? 0) * ($item->quantity ?? 1);
                $commission = $item->commission ?? 0;
                $discount = 0;
                $tax = 0;
                $discount_data = json_decode($item->discount, true);
                $tax_data = json_decode($item->tax, true);

                if (isset($discount_data['discounts_allowed']) && $discount_data['discounts_allowed']) {
                    $discount = $discount_data['discount_amount'] ?? 0;
                }

                if (isset($tax_data['taxable']) && $tax_data['taxable']) {
                    $tax = $tax_data['tax_amount'] ?? 0;
                }

                $profit = $price - $cost - $commission - $discount;

                return [
                    'uid' => $record->workOrder->uid,
                    'created_at' => $item->created_at,
                    'name' => $item->name ?? 'Unknown Item',
                    'cost' => $cost,
                    'price' => $price,
                    'discount' => $discount,
                    'tax' => $tax,
                    'profit' => $profit,
                    'commission' => $commission,
                ];
            });
        })->sortByDesc('created_at')->values()->toArray();
    }

    /**
     * @param EloquentCollection $records
     * @param bool $hasFaultItem
     * @return array
     */
    private function processDiscounts(EloquentCollection $records, bool $hasFaultItem): array
    {
        $items = $records->flatMap(function ($record) {
            $quoteItems = $record->quote?->quoteItems?->filter(function ($item) {
                return in_array($item->category, ['product', 'service']);
            }) ?? collect();

            return $quoteItems->map(function ($item) use ($record) {
                $discount_data = json_decode($item->discount, true);
                if (isset($discount_data['discount_id'])) {
                    $discount_amount = $discount_data['discount_amount'] ?? 0;
                    if ($discount_amount > 0) {
                        $discount = DiscountService::build()->find($discount_data['discount_id']);
                        return [
                            'name' => $discount->name ?? 'Unknown Discount',
                            'type' => $discount->type ?? 'Unknown Type',
                            'amount' => $discount->amount ?? 0,
                            'discount_amount' => $discount_amount,
                            'revenue' => $item->subtotal ?? 0,
                        ];
                    }
                }
                return null;
            })->filter();
        });

        $summary = $items->groupBy('name')->map(function ($group) {
            return [
                'name' => $group->first()['name'],
                'type' => $group->first()['type'],
                'amount' => $group->first()['amount'],
                'total_discount_amount' => $group->sum('discount_amount'),
                'total_revenue' => $group->sum('revenue'),
            ];
        })->values()->toArray();

        $all_discounts = DiscountService::build()->get();

        $existing_names = collect($summary)->pluck('name')->toArray();
        $missing_discounts = $all_discounts->filter(function ($discount) use ($existing_names) {
            return !in_array($discount->name, $existing_names);
        })->map(function ($discount) {
            return [
                'name' => $discount->name ?? 'Unknown Discount',
                'type' => $discount->type ?? 'Unknown Type',
                'amount' => $discount->amount ?? 0,
                'total_discount_amount' => 0,
                'total_revenue' => 0,
            ];
        })->values()->toArray();

        $summary = collect(array_merge($summary, $missing_discounts))->sortBy('name')->values()->toArray();

        return [
            'data' => $summary
        ];
    }

    /**
     * @param EloquentCollection $records
     * @param bool $hasFaultItem
     * @return array
     */
    private function processTaxes(EloquentCollection $records, bool $hasFaultItem): array
    {
        $items = $records->flatMap(function ($record) {
            $quoteItems = $record->quote?->quoteItems?->filter(function ($item) {
                return in_array($item->category, ['product', 'service']);
            }) ?? collect();

            return $quoteItems->map(function ($item) use ($record) {
                if($record->id == 'a05ab713-9cb7-430e-b160-a5ced3971135') return;
                $tax_data = json_decode($item->tax, true);
                if (isset($tax_data['taxable']) && $tax_data['taxable']) {
                    $tax_amount = $tax_data['tax_amount'] ?? 0;
                    if ($tax_amount > 0) {
                        $tax_string = $tax_data['taxes'][0]['name'];
                        preg_match('/^(.*?) @ ([\d.]+%)\s*-\s*\$([\d.]+)/', $tax_string, $matches);
                        return [
                            'name' => $matches[1] ?? 'Unknown Tax',
                            'amount' => $matches[2],
                            'tax_collected' => $matches[3],
                            'total_revenue_with_tax' => $item->subtotal,
                        ];
                    }
                }
                return null;
            })->filter();
        });

        $summary = $items->groupBy('name')->map(function ($group) {
            return [
                'name' => $group->first()['name'],
                'amount' => $group->first()['amount'],
                'tax_collected' => $group->sum('tax_collected'),
                'total_revenue_with_tax' => $group->sum('total_revenue_with_tax'),
            ];
        })->values()->toArray();

        $all_taxes = TaxService::query()->get();
        $existing_names = collect($summary)->pluck('name')->toArray();
        $missing_taxes = $all_taxes->filter(function ($tax) use ($existing_names) {
            return !in_array($tax->name, $existing_names);
        })->map(function ($tax) {
            return [
                'name' => $tax->name ?? 'Unknown Tax',
                'amount' => $tax->type ?? 'Unknown Type',
                'tax_collected' => 0,
                'total_revenue_with_tax' => 0,
            ];
        })->values()->toArray();

        return collect(array_merge($summary, $missing_taxes))->sortBy('name')->values()->toArray();
    }
}
