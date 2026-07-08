<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AdjustmentReasonResource;
use App\Models\AdjustmentReason;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AdjustmentReasonController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $reasons = AdjustmentReason::query()
            ->activeInventory()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return AdjustmentReasonResource::collection($reasons);
    }
}
