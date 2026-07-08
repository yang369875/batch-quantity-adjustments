<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInventoryAdjustmentRequest;
use App\Http\Resources\InventoryAdjustmentResource;
use App\Models\AdjustmentReason;
use App\Models\Batch;
use App\Models\InventoryAdjustment;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class InventoryAdjustmentController extends Controller
{
    public function store(StoreInventoryAdjustmentRequest $request): JsonResponse
    {
        $adjustment = DB::transaction(function () use ($request): InventoryAdjustment {
            $data = $request->validated();

            $batch = Batch::query()
                ->lockForUpdate()
                ->findOrFail($data['batch_id']);

            $reason = AdjustmentReason::query()
                ->activeInventory()
                ->findOrFail($data['adjustment_reason_id']);

            $oldQuantity = $batch->quantity;
            $newQuantity = (int) $data['new_quantity'];

            $adjustment = InventoryAdjustment::query()->create([
                'batch_id' => $batch->id,
                'adjustment_reason_id' => $reason->id,
                'old_quantity' => $oldQuantity,
                'new_quantity' => $newQuantity,
                'quantity_difference' => $newQuantity - $oldQuantity,
                'note' => $data['note'] ?? null,
            ]);

            $batch->update([
                'quantity' => $newQuantity,
            ]);

            return $adjustment;
        });

        $adjustment->load(['batch.product', 'batch.warehouse', 'reason']);

        return (new InventoryAdjustmentResource($adjustment))
            ->response()
            ->setStatusCode(201);
    }

    public function show(InventoryAdjustment $inventoryAdjustment): InventoryAdjustmentResource
    {
        $inventoryAdjustment->load(['batch.product', 'batch.warehouse', 'reason']);

        return new InventoryAdjustmentResource($inventoryAdjustment);
    }
}
