<?php

namespace App\Http\Services\Api;

use App\Enums\InvoiceStatusEnum;
use App\Enums\PaymentStatusEnum;
use App\Facades\Helper;
use App\Models\Admin\Invoice;
use App\Models\Admin\Sale;
use App\Models\Admin\WorkOrder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InvoiceService
{
    public static int $COUNT = 10;
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return Invoice::query();
    }

    /**
     * @return InvoiceService
     */
    public static function query(): InvoiceService
    {
        return new self();
    }

    public static function get($data): Collection|array
    {
        return self::build()->when(!is_null(data_get($data, 'work_order_id')), function ($query) use ($data) {
            return $query->where('work_order_id', data_get($data, 'work_order_id'));
        })->get();
    }

    public function getFromRange($request)
    {
        return self::build()->currentBranch()
            ->when(!empty(json_decode($request->input('date_range'))), function ($query) use ($request) {
                $dateRange = json_decode($request->get('date_range'), true);
                if (count($dateRange) == 2) {
                    $query->whereBetween('created_at', $dateRange);
                }
            })->get();
    }

    /**
     * @param $request
     * @return mixed
     */
    public static function getInvoices($request): mixed
    {
        $queryValue = $request->input('query');

        return self::build()
            ->when($request->filled('query'), function($query) use ($request, $queryValue) {
                $query->where('uid', 'like', '%' . $queryValue . '%')
                    ->orWhereHas('work_order', function ($query) use ($queryValue) {
                        $query->where('uid', 'like', '%' . $queryValue . '%');
                    });
            })
            ->when(!empty(json_decode($request->input('date_range'))), function ($query) use ($request) {
                $dateRange = json_decode($request->get('date_range'), true);
                if (count($dateRange) == 2) {
                    $query->whereBetween('created_at', $dateRange);
                }
            })
            ->when($request->filled('filters'), function ($query) use ($request) {
                $filters = json_decode($request->get('filters'), true);
                if (is_array($filters)) {
                    foreach ($filters as $filter) {
                        if (!empty($filter['selected'])) {
                            if ($filter['id'] === 'branches') {
                                $query->whereIn('business_branch_id', $filter['selected']);
                            }else if($filter['id'] === 'status'){
                                $query->whereHas('status', function ($q) use ($filter) {
                                    $q->whereIn('name', $filter['selected']);
                                });
                            } else {
                                $query->whereIn($filter['id'], $filter['selected']);
                            }
                        }
                    }
                }
            })
            ->latest()
            ->paginate((int) $request->input('count', self::$COUNT));
    }

    /**
     * @param $request
     * @return mixed
     */
    public static function create($data): mixed
    {
        DB::transaction(function () use ($data, &$invoice) {
            $status = StatusService::find('invoice');
            $invoice = self::build()->create([
                'status_id' => $status?->id,
                'invoice_amount' =>  data_get($data, 'invoice_amount'),
                'work_order_id' => data_get($data, 'work_order_id'),
            ]);

            foreach (data_get($data, 'fault_items') as $fault_item){
                $quote = data_get($fault_item, 'quote', []);
                $invoice->quote_items()->create([
                    'fault_item_id' => data_get($fault_item, 'id'),
                    'quote_data' => $quote
                ]);
            }

            $workOrder = $invoice->work_order;
            Helper::Log($workOrder, 'log', [
                "action" => "status",
                "label" => ucwords($invoice->status->name),
                "color" => ucwords($invoice->status->status_group->color),
                "created_by" => Auth::user(),
                "description" => 'created invoice '.$invoice->uid
            ]);
        });
        return $invoice->refresh();
    }

    /**
     * @param $request
     * @param $invoice
     * @return mixed
     */
    public static function update($request, $invoice): mixed
    {
        DB::transaction(function () use ($request, $invoice) {
            $invoice->update($request->all());
            if ($invoice->wasChanged(['status_id'])) {
                $status = $invoice->status;
                $workOrder = $invoice->work_order;
                Helper::Log($workOrder, 'log', [
                    "action" => "status",
                    "label" => ucwords($status->name),
                    "color" => ucwords($status->status_group->color),
                    "created_by" => Auth::user(),
                    "description" => 'changed invoice '.$invoice->uid.' status to'
                ]);
            }
        });
        return $invoice->refresh();
    }

    /**
     * @param $request
     * @param $workOrder
     * @return Builder|Model
     */
    public static function store($request, $model): Model|Builder
    {
        $data = [
            'status' => 'paid',
            'invoice_amount' => $request->payment,
        ];
        if($model instanceof Sale)
        {
            $data = array_merge($data, ['sale_id' => $model->id]);
        }
        if($model instanceof WorkOrder)
        {
            $data = array_merge($data, ['work_order_id' => $model->id]);
        }
        $invoice = self::build()->create($data);
        return $invoice->refresh();
    }

    /**
     * @param $request
     * @param $invoice
     * @return mixed
     */
    public function createPayment($request, $invoice): mixed
    {
        $workOrder = $invoice->work_order;
        $payment = \App\Http\Services\Database\PaymentService::build()->createPayment(
            $request->merge([
                'payment_status' => PaymentStatusEnum::PAID->value,
                'payment_type' => 'regular',
                'billing_type' => 'charge',
                'payment_method' => 'invoice',
                'action' => 'charge',
                'work_order_id' => $workOrder->id,
                'invoice_id' => $invoice->id,
                'quote' => $workOrder->quote,
                'transaction_register_id' => Auth::user()->selectedRegister->id,
                'inputValues' => [
                    "invoice" => $invoice->invoice_amount,
                ],
                "payment" => $invoice->invoice_amount,
            ]),
            $customer->credit_account ?? null
        );

        Helper::Log($workOrder,  'log',[
            "created_by" => Auth::user(),
            "description" => 'paid invoice '.$invoice->uid.' of amount $'. $invoice->invoice_amount
        ]);

        Helper::Transaction($payment, $invoice->invoice_amount, 0, 0, [
            'type' => 'adjustment' ,
            'payment_method' => 'invoice',
            'action' =>  $workOrder->uid,
            'description' => 'Invoice Paid'
        ]);

        return $payment->refresh();
    }
}
