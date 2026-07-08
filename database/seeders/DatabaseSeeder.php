<?php

namespace Database\Seeders;

use App\Models\AdjustmentReason;
use App\Models\Batch;
use App\Models\Product;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $mainWarehouse = Warehouse::query()->updateOrCreate(
            ['code' => 'WH-MAIN'],
            ['name' => 'Main Warehouse']
        );

        $overflowWarehouse = Warehouse::query()->updateOrCreate(
            ['code' => 'WH-OVERFLOW'],
            ['name' => 'Overflow Warehouse']
        );

        $keyboard = Product::query()->updateOrCreate(
            ['sku' => 'SKU-KEYBOARD-001'],
            ['name' => 'Mechanical Keyboard']
        );

        $mouse = Product::query()->updateOrCreate(
            ['sku' => 'SKU-MOUSE-001'],
            ['name' => 'Wireless Mouse']
        );

        Batch::query()->updateOrCreate(
            [
                'warehouse_id' => $mainWarehouse->id,
                'product_id' => $keyboard->id,
                'batch_number' => 'BATCH-KEY-2026-001',
            ],
            ['quantity' => 100]
        );

        Batch::query()->updateOrCreate(
            [
                'warehouse_id' => $mainWarehouse->id,
                'product_id' => $mouse->id,
                'batch_number' => 'BATCH-MOU-2026-001',
            ],
            ['quantity' => 250]
        );

        Batch::query()->updateOrCreate(
            [
                'warehouse_id' => $overflowWarehouse->id,
                'product_id' => $keyboard->id,
                'batch_number' => 'BATCH-KEY-2026-002',
            ],
            ['quantity' => 40]
        );

        $reasons = [
            ['code' => 'physical_count', 'name' => 'Physical count correction', 'is_active' => true, 'applies_to_inventory_adjustments' => true, 'sort_order' => 10],
            ['code' => 'damaged_items', 'name' => 'Damaged items', 'is_active' => true, 'applies_to_inventory_adjustments' => true, 'sort_order' => 20],
            ['code' => 'missing_items', 'name' => 'Missing items', 'is_active' => true, 'applies_to_inventory_adjustments' => true, 'sort_order' => 30],
            ['code' => 'data_entry_correction', 'name' => 'Data entry correction', 'is_active' => true, 'applies_to_inventory_adjustments' => true, 'sort_order' => 40],
            ['code' => 'obsolete_reason', 'name' => 'Obsolete reason', 'is_active' => false, 'applies_to_inventory_adjustments' => true, 'sort_order' => 90],
            ['code' => 'purchase_receipt', 'name' => 'Purchase receipt', 'is_active' => true, 'applies_to_inventory_adjustments' => false, 'sort_order' => 100],
        ];

        foreach ($reasons as $reason) {
            AdjustmentReason::query()->updateOrCreate(
                ['code' => $reason['code']],
                $reason
            );
        }
    }
}
