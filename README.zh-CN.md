# 批次库存数量调整 API

一个独立的 Laravel API 演示项目，用于通过预设调整原因修正仓库批次库存数量。

English documentation: [README.md](README.md)

## 功能概览

- 初始化演示仓库、商品、批次和库存调整原因。
- 查询可用于库存调整的启用状态预设原因。
- 为指定批次创建库存数量调整记录。
- 记录调整前数量、调整后数量、数量差异、调整原因和可选备注。
- 在数据库事务中更新批次数量。
- 查询调整记录时返回关联的批次、商品、仓库和调整原因。

## 环境要求

- PHP 8.3+
- Composer
- SQLite PHP 扩展

## 安装与启动

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

API 地址为 `http://127.0.0.1:8000/api`。

浏览器演示页面地址为 `http://127.0.0.1:8000`。

## 运行测试

```bash
php artisan test
```

## 演示数据

Seeder 会创建以下数据：

- 仓库：`WH-MAIN`、`WH-OVERFLOW`
- 商品：`SKU-KEYBOARD-001`、`SKU-MOUSE-001`
- 批次，包括数量为 `100` 的 `BATCH-KEY-2026-001`
- 已启用的库存调整原因：
  - Physical count correction
  - Damaged items
  - Missing items
  - Data entry correction

Seeder 还会创建一个未启用原因和一个非库存调整原因，用于验证接口校验逻辑。

## API 接口

### 浏览器演示页

```http
GET /
```

演示页会列出演示批次、列出已启用原因、通过 API 创建调整记录，并展示保存后的审计字段。

### 查询批次列表

```http
GET /api/batches
```

### 查询调整原因列表

```http
GET /api/adjustment-reasons
```

示例：

```bash
curl http://127.0.0.1:8000/api/adjustment-reasons
```

### 创建库存调整

```http
POST /api/inventory-adjustments
```

示例场景：系统数量为 `100`，但实际盘点数量为 `92`。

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

示例响应：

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

### 查询库存调整详情

```http
GET /api/inventory-adjustments/{id}
```

示例：

```bash
curl http://127.0.0.1:8000/api/inventory-adjustments/1
```

## 校验规则

创建库存调整时需要满足：

- `batch_id`：必须是已存在的批次 ID
- `adjustment_reason_id`：必须是已存在的原因 ID
- 原因必须处于启用状态
- 原因必须适用于库存调整
- `new_quantity`：必须是整数，且大于或等于 0
- `note`：可选字符串，最多 1000 个字符

## 设计说明

- `adjustment_reasons` 表包含 `is_active` 和 `applies_to_inventory_adjustments` 标记，因此 API 可以拒绝未启用原因，以及用于其他业务流程的原因。
- `inventory_adjustments` 表保存 `old_quantity`、`new_quantity` 和 `quantity_difference`，作为准确记录变更内容的审计轨迹。
- 批次数量更新在 `DB::transaction()` 中执行，并通过 `lockForUpdate()` 锁定选中的批次，避免并发写入使用过期数量。
- API 响应使用 Laravel Resource，保持响应结构稳定，并与 Eloquent 模型解耦。
- 演示项目没有加入认证，方便快速运行和评审。
