<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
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
            "user_id"=>"exists:users,id",
            "coupon_code"=>"nullable",
            "payment_method"=>"required|in:cod,online",
            "status"=>"in:pending,shipped,delivered,cancelled",
            "first_name"=>"required|string",
            "last_name"=>"required|string",
            "email"=>"required|email",
            "phone"=>"required|numeric|digits_between:10,12",
            "house_no"=>"required|max:255",
            "apartment"=>"required|max:255",
            "country"=>"required",
            "state"=>"required",
            "city"=>"required",
            "zip_code"=>"required|numeric",
        ];
    }
}
