<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function __invoke(Request $request): JsonResponse
    {
        $request->validate([
            'price_id' => 'required|string',
            'product_id' => 'required|string',
        ]);

        $checkoutSession = tenant()
            ->newSubscription($request->product_id, $request->price_id)
            ->checkout([
                'success_url' => url('pricing'),
                'cancel_url' => url('pricing'),
            ]);

        return response()->json([
            'checkoutUrl' => $checkoutSession->url
        ]);
    }
}
