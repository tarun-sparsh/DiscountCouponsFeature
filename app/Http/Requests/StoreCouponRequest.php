<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCouponRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //
            'code' => 'required|string|max:40|unique:coupons,code',
            'description' => 'nullable|string|max:255',
            'amount' => 'required|numeric',
            'is_active' => 'boolean',
            'start_at' => 'nullable|date', 
            'end_at' => 'nullable|date',
        ];
    }
}
