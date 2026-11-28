<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;

class PlaceOrderRequest extends FormRequest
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
            'pickup_date' => ['required', 'date'],
            'pickup_time' => ['required', 'string', 'max:50'],
            'order_type' => ['required', 'in:pickup,delivery'],
            'recipient_name' => ['required', 'string', 'max:255'],
            'recipient_contact' => ['required', 'string', 'max:50'],
            'address' => ['required_if:order_type,delivery', 'nullable', 'string', 'max:500'],
            'landmark' => ['required_if:order_type,delivery', 'nullable', 'string', 'max:255'],
            'delivery_area_id' => ['required_if:order_type,delivery', 'nullable', 'integer', 'exists:delivery_areas,id'],
            'reference_number' => ['required', 'string', 'max:100'],
            'receipt_image' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
