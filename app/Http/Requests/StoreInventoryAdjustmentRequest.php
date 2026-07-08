<?php

namespace App\Http\Requests;

use App\Models\AdjustmentReason;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreInventoryAdjustmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'batch_id' => ['required', 'integer', Rule::exists('batches', 'id')],
            'adjustment_reason_id' => ['required', 'integer', Rule::exists('adjustment_reasons', 'id')],
            'new_quantity' => ['required', 'integer', 'min:0'],
            'note' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->has('adjustment_reason_id')) {
                    return;
                }

                $reason = AdjustmentReason::query()->find($this->input('adjustment_reason_id'));

                if (! $reason) {
                    return;
                }

                if (! $reason->is_active) {
                    $validator->errors()->add('adjustment_reason_id', 'The selected adjustment reason is not active.');
                }

                if (! $reason->applies_to_inventory_adjustments) {
                    $validator->errors()->add('adjustment_reason_id', 'The selected reason cannot be used for inventory adjustments.');
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'batch_id.exists' => 'The selected batch does not exist.',
            'adjustment_reason_id.exists' => 'The selected adjustment reason does not exist.',
            'new_quantity.min' => 'The new quantity must be zero or greater.',
        ];
    }
}
