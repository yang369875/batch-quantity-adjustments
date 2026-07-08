<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InventoryAdjustmentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'old_quantity' => $this->old_quantity,
            'new_quantity' => $this->new_quantity,
            'quantity_difference' => $this->quantity_difference,
            'note' => $this->note,
            'created_at' => $this->created_at?->toISOString(),
            'batch' => new BatchResource($this->whenLoaded('batch')),
            'reason' => new AdjustmentReasonResource($this->whenLoaded('reason')),
        ];
    }
}
