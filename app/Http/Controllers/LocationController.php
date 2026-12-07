<?php

namespace App\Http\Controllers;

use App\Models\County;
use App\Models\SubCounty;
use App\Models\Ward;
use App\Models\Area;
use Illuminate\Http\JsonResponse;

class LocationController extends Controller
{
    public function counties(): JsonResponse
    {
        return response()->json(
            County::where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name'])
        );
    }

    public function subCounties(County $county): JsonResponse
    {
        return response()->json(
            $county->subCounties()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name'])
        );
    }

    public function wards(SubCounty $subCounty): JsonResponse
    {
        return response()->json(
            $subCounty->wards()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name'])
        );
    }

    public function areas(Ward $ward): JsonResponse
    {
        return response()->json(
            $ward->areas()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name'])
        );
    }
}