<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SaveDeliveryAreaRequest extends FormRequest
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
            'area_name' => ['required', 'string', 'max:255'],
            'delivery_fee' => ['required', 'numeric', 'min:0', 'max:99999.99'],
        ];
    }
}
