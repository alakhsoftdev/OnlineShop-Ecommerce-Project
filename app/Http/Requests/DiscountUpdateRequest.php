<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class DiscountUpdateRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "code"=>"required|string|max:255",
            "name"=>"required|string|max:255",
            "max_uses"=>"nullable|integer",
            "max_uses_users"=>"nullable|integer",
            "type_of_discount"=>"required|in:fixed,percentage",
            "discount"=>"required|numeric|min:0",
            "min_amount"=>"required|numeric|min:0",
            "status"=>"required|in:0,1",
            "description"=>"nullable",
            "start_at"=>"required|date|after_or_equal:today",
            "expire_at"=>"required|date|after_or_equal:start_at"
        ];
    }
}
