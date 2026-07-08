<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BatchResource;
use App\Models\Batch;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BatchController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $batches = Batch::query()
            ->with(['product', 'warehouse'])
            ->orderBy('batch_number')
            ->get();

        return BatchResource::collection($batches);
    }
}
