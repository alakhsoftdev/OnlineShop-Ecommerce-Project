<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProductUpdateRequest extends FormRequest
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
            "product_title"=>"required|max:255|unique:products,product_title,".$this->product,
            "slug"=>"nullable|unique:products,slug," . $this->product,
            "sort_description"=>"nullable",
            "description"=>"nullable",
            "shipping_return"=>"nullable",
            "price"=>"required|numeric|min:0",
            "compare_price"=>"nullable|numeric|min:0",
            "sku"=>"required|unique:products,sku," . $this->product,
            "barcode"=>'nullable',
            "qty"=>'required|integer|min:0',
            "product_status"=>'required|in:0,1',
            "category_id"=>"required|exists:categories,id",
            "sub_category_id"=>'nullable|exists:sub_categories,id',
            "brand_id"=>'required|exists:brands,id',
            "is_featured"=>'required|in:0,1',
            "image"=>'nullable|array|max:10',
            "image.*"=>'image|mimes:jpg,jpeg,png,webp',
        ];
    }
}
