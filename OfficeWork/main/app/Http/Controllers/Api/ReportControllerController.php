<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Report\DiscountReportRequest;
use App\Http\Requests\Api\Report\ProfitReportRequest;
use App\Http\Services\Api\ReportService;
use App\Models\Api\ReportController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReportControllerController extends Controller
{

    public function totals(ProfitReportRequest $request): JsonResponse
    {
        $response = ReportService::query()->getTotalsReport($request->validated());
        return response()->json(['data' => $response]);
    }

    /**
     * @param ProfitReportRequest $request
     * @return JsonResponse
     * @throws \Exception
     */
    public function profit(ProfitReportRequest $request): JsonResponse
    {
        $response = ReportService::query()->getProfitReport($request->validated());
        return response()->json(['data' => $response]);
    }

    /**
     * @param ProfitReportRequest $request
     * @return JsonResponse
     */
    public function lineItems(ProfitReportRequest $request): JsonResponse
    {
        $response = ReportService::query()->lineItems($request->validated());
        return response()->json(['data' => $response]);
    }

    public function discounts(DiscountReportRequest $request): JsonResponse
    {
        $response = ReportService::query()->discounts($request->validated());
        return response()->json(['data' => $response]);
    }

    public function taxes(DiscountReportRequest $request): JsonResponse
    {
        $response = ReportService::query()->taxes($request->validated());
        return response()->json(['data' => $response]);
    }

    /**
     * Display the specified resource.
     */
    public function show(ReportController $reportController)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ReportController $reportController)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ReportController $reportController)
    {
        //
    }
}
