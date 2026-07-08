# Batch Quantity Adjustments API

Small standalone Laravel API demo for correcting warehouse batch quantities with predefined adjustment reasons.

中文说明文档: [README.zh-CN.md](README.zh-CN.md)

## What It Does

- Seeds demo warehouses, products, batches, and adjustment reasons.
- Lists active predefined reasons that are valid for inventory adjustments.
- Creates an inventory adjustment for a batch.
- Records old quantity, new quantity, quantity difference, reason, and optional note.
- Updates the batch quantity inside a database transaction.
- Shows an adjustment with its batch, product, warehouse, and reason.

## Requirements

- PHP 8.3+
- Composer
- SQLite PHP extension

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

The API will be available at `http://127.0.0.1:8000/api`.

The browser demo page is available at `http://127.0.0.1:8000`.

## Run Tests

```bash
php artisan test
```

## Seeded Demo Data

The seeder creates:

- Warehouses: `WH-MAIN`, `WH-OVERFLOW`
- Products: `SKU-KEYBOARD-001`, `SKU-MOUSE-001`
- Batches, including `BATCH-KEY-2026-001` with quantity `100`
- Active inventory adjustment reasons:
  - Physical count correction
  - Damaged items
  - Missing items
  - Data entry correction

It also seeds one inactive reason and one non-inventory reason so validation can be tested.

## API Endpoints

### Browser Demo

```http
GET /
```

The demo page lists seeded batches, lists active reasons, creates an adjustment through the API, and shows the saved audit values.

### List Batches

```http
GET /api/batches
```

### List Adjustment Reasons

```http
GET /api/adjustment-reasons
```

Example:

```bash
curl http://127.0.0.1:8000/api/adjustment-reasons
```

### Create Inventory Adjustment

```http
POST /api/inventory-adjustments
```

Example scenario: the system quantity is `100`, but the physical count finds `92`.

```bash
curl -X POST http://127.0.0.1:8000/api/inventory-adjustments \
  -H "Content-Type: application/json" \
  -d '{
    "batch_id": 1,
    "adjustment_reason_id": 1,
    "new_quantity": 92,
    "note": "Cycle count found eight fewer units."
  }'
```

Example response:

```json
{
  "data": {
    "id": 1,
    "old_quantity": 100,
    "new_quantity": 92,
    "quantity_difference": -8,
    "note": "Cycle count found eight fewer units.",
    "created_at": "2026-07-08T00:00:00.000000Z",
    "batch": {
      "id": 1,
      "batch_number": "BATCH-KEY-2026-001",
      "quantity": 92,
      "product": {
        "id": 1,
        "sku": "SKU-KEYBOARD-001",
        "name": "Mechanical Keyboard"
      },
      "warehouse": {
        "id": 1,
        "code": "WH-MAIN",
        "name": "Main Warehouse"
      }
    },
    "reason": {
      "id": 1,
      "code": "physical_count",
      "name": "Physical count correction",
      "is_active": true,
      "applies_to_inventory_adjustments": true
    }
  }
}
```

### View Inventory Adjustment

```http
GET /api/inventory-adjustments/{id}
```

Example:

```bash
curl http://127.0.0.1:8000/api/inventory-adjustments/1
```

## Validation Rules

Creating an adjustment requires:

- `batch_id`: existing batch ID
- `adjustment_reason_id`: existing reason ID
- reason must be active
- reason must be valid for inventory adjustments
- `new_quantity`: integer, zero or greater
- `note`: optional string up to 1000 characters

## Design Decisions

- `adjustment_reasons` has `is_active` and `applies_to_inventory_adjustments` flags so the API can reject inactive reasons and reasons meant for other business flows.
- `inventory_adjustments` stores `old_quantity`, `new_quantity`, and `quantity_difference` as an audit trail of exactly what changed.
- Batch quantity updates happen in `DB::transaction()` and the selected batch is loaded with `lockForUpdate()` to avoid concurrent writes using a stale quantity.
- API responses use Laravel resources to keep response shape consistent and separate from Eloquent models.
- The demo has no authentication so reviewers can run and test it quickly.
