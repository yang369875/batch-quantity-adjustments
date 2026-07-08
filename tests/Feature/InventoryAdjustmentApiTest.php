<?php

namespace Tests\Feature;

use App\Models\AdjustmentReason;
use App\Models\Batch;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryAdjustmentApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_renders_the_demo_page(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Batch Quantity Adjustments')
            ->assertSee('Save adjustment');
    }

    public function test_it_lists_batches_with_product_and_warehouse_context(): void
    {
        $this->seed();

        $this->getJson('/api/batches')
            ->assertOk()
            ->assertJsonCount(3, 'data')
            ->assertJsonPath('data.0.product.sku', 'SKU-KEYBOARD-001')
            ->assertJsonPath('data.0.warehouse.code', 'WH-MAIN');
    }

    public function test_it_lists_only_active_inventory_adjustment_reasons(): void
    {
        $this->seed();

        $response = $this->getJson('/api/adjustment-reasons');

        $response
            ->assertOk()
            ->assertJsonCount(4, 'data')
            ->assertJsonFragment(['code' => 'physical_count'])
            ->assertJsonMissing(['code' => 'obsolete_reason'])
            ->assertJsonMissing(['code' => 'purchase_receipt']);
    }

    public function test_it_creates_an_adjustment_and_updates_the_batch_quantity(): void
    {
        $this->seed();

        $batch = Batch::query()->where('batch_number', 'BATCH-KEY-2026-001')->firstOrFail();
        $reason = AdjustmentReason::query()->where('code', 'physical_count')->firstOrFail();

        $response = $this->postJson('/api/inventory-adjustments', [
            'batch_id' => $batch->id,
            'adjustment_reason_id' => $reason->id,
            'new_quantity' => 92,
            'note' => 'Cycle count found eight fewer units.',
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('data.old_quantity', 100)
            ->assertJsonPath('data.new_quantity', 92)
            ->assertJsonPath('data.quantity_difference', -8)
            ->assertJsonPath('data.reason.code', 'physical_count')
            ->assertJsonPath('data.batch.product.sku', 'SKU-KEYBOARD-001')
            ->assertJsonPath('data.batch.warehouse.code', 'WH-MAIN');

        $this->assertDatabaseHas('batches', [
            'id' => $batch->id,
            'quantity' => 92,
        ]);

        $this->assertDatabaseHas('inventory_adjustments', [
            'batch_id' => $batch->id,
            'adjustment_reason_id' => $reason->id,
            'old_quantity' => 100,
            'new_quantity' => 92,
            'quantity_difference' => -8,
        ]);
    }

    public function test_it_rejects_inactive_or_non_inventory_reasons(): void
    {
        $this->seed();

        $batch = Batch::query()->firstOrFail();
        $inactiveReason = AdjustmentReason::query()->where('code', 'obsolete_reason')->firstOrFail();
        $nonInventoryReason = AdjustmentReason::query()->where('code', 'purchase_receipt')->firstOrFail();

        $this->postJson('/api/inventory-adjustments', [
            'batch_id' => $batch->id,
            'adjustment_reason_id' => $inactiveReason->id,
            'new_quantity' => 91,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('adjustment_reason_id');

        $this->postJson('/api/inventory-adjustments', [
            'batch_id' => $batch->id,
            'adjustment_reason_id' => $nonInventoryReason->id,
            'new_quantity' => 91,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('adjustment_reason_id');
    }

    public function test_it_shows_an_adjustment_with_related_batch_product_warehouse_and_reason(): void
    {
        $this->seed();

        $batch = Batch::query()->where('batch_number', 'BATCH-KEY-2026-001')->firstOrFail();
        $reason = AdjustmentReason::query()->where('code', 'missing_items')->firstOrFail();

        $createResponse = $this->postJson('/api/inventory-adjustments', [
            'batch_id' => $batch->id,
            'adjustment_reason_id' => $reason->id,
            'new_quantity' => 97,
        ])->assertCreated();

        $adjustmentId = $createResponse->json('data.id');

        $this->getJson("/api/inventory-adjustments/{$adjustmentId}")
            ->assertOk()
            ->assertJsonPath('data.id', $adjustmentId)
            ->assertJsonPath('data.reason.code', 'missing_items')
            ->assertJsonPath('data.batch.batch_number', 'BATCH-KEY-2026-001')
            ->assertJsonPath('data.batch.product.name', 'Mechanical Keyboard')
            ->assertJsonPath('data.batch.warehouse.name', 'Main Warehouse');
    }
}
