<?php

namespace App\Http\Controllers\b2b;

use App\Http\Controllers\Controller;
use App\Models\EndUser;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EndUserController extends Controller
{
    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $endUser = EndUser::create($request->all());

        return response()->json(['data' => $endUser]);
    }
}
