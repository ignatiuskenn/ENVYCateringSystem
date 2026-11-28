<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreManualOrderRequest extends FormRequest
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
            'recipient_name' => ['required', 'string', 'max:255'],
            'recipient_contact' => ['required', 'string', 'max:50'],
            'delivery_type' => ['required', 'in:pickup,delivery'],
            'pickup_date' => ['required', 'date'],
            'pickup_time' => ['required', 'string', 'max:50'],
            'address' => ['required_if:delivery_type,delivery', 'nullable', 'string', 'max:500'],
            'landmark' => ['nullable', 'string', 'max:255'],
            'delivery_area_id' => ['nullable', 'integer', 'exists:delivery_areas,id'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id' => ['nullable', 'integer', 'exists:menu_items,id'],
            'items.*.name' => ['required_without:items.*.id', 'nullable', 'string', 'max:255'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:500'],
            'rush_fee' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
