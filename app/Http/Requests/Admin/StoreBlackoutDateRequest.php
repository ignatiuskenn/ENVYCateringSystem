<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreBlackoutDateRequest extends FormRequest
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
            'blockout_date' => ['required', 'date', 'unique:blackout_dates,blockout_date'],
            'transparency_reason' => ['required', 'string', 'max:255'],
        ];
    }
}
