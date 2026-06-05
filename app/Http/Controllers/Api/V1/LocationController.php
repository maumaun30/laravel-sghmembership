<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Province;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function provinces(Request $request): JsonResponse
    {
        $request->validate(['country_id' => 'required|integer']);

        $provinces = Province::where('country_id', $request->country_id)
            ->orderBy('name', 'asc')
            ->get(['id', 'name']);

        return response()->json(['data' => $provinces]);
    }

    public function cities(Request $request): JsonResponse
    {
        $request->validate(['province_id' => 'required|integer']);

        $cities = City::where('state_id', $request->province_id)
            ->orderBy('name', 'asc')
            ->get(['id', 'name']);

        return response()->json(['data' => $cities]);
    }
}
