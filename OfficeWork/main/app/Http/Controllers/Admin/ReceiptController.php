<?php

namespace App\Http\Controllers\Admin;

use App\Facades\Helper;
use App\Http\Controllers\Controller;
use App\Http\Services\Core\PrinterService;
use App\Http\Services\Database\PaymentService;
use App\Http\Services\Database\SaleService;
use App\Http\Services\Database\TicketService;
use App\Models\Admin\Cash;
use App\Models\Admin\Ticket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class ReceiptController extends Controller
{
    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function print(Request $request): JsonResponse
    {
        global $invoice;
        if ('sale' == $request->transaction_type)   {
            $model = SaleService::query()->getSale($request->id);
            $quote = isset($model) ? $model->quote : null;
            $UID = $model->uid;
        }

        if ('ticket' == $request->transaction_type){
            $model = TicketService::query()->find($request->id);
            $quote = $model?->quote()->first();
            $UID = $model->uid;
        }

        $date = now()->format('M d Y, g:i A');
        $items = [];
        if(isset($quote)){
            foreach ($quote->quoteItems as $item) {
                $name = ucwords($item->name);
                if (isset($item?->inventory)){
                    $name = ucwords( $item?->inventory?->inventory?->name);
                }
                $items[] = [
                    'name' => $name . ' - ' . $item->category . ' x ' . $item->quantity,
                    'price' => $item->subtotal,
                ];
            }
        }

        return response()->json([
            "data" => [
                'business' => html_entity_decode(app('branch')->business?->name, ENT_QUOTES, 'UTF-8'),
                'business_image' => asset('assets/img/amazon.png'),
                'branch_name' => app('branch')->branch_name,
                'store_manager' => \App\Http\Services\Database\BusinessBranchService::build()->getUserByRole('store manager')?->full_name,
                'phone' => app('branch')->branch_phone,
                'date' => $date,
                'items' => $items,
                'quote' => $quote,
                'code' => strtoupper($UID),
                'invoice_type' => $request->transaction_type,
                ] + Helper::getTicketPaymentsInfo($model, $quote) + Helper::getTicketDiscountTaxInfo($model, $quote)
        ]);
    }
}
