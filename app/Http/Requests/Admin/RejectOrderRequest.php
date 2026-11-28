<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class RejectOrderRequest extends FormRequest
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
            'rejection_type' => ['required', 'in:fake,full'],
            'refund_reference_number' => ['required_if:rejection_type,full', 'nullable', 'string', 'max:100'],
            'refund_receipt_image' => ['required_if:rejection_type,full', 'nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ];
    }
}
